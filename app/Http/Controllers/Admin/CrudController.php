<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Add / edit / delete screens for one kind of content (products, work, posts, testimonials).
 *
 * Each screen lists its fields once, in fields(): label, type, validation and a help line.
 * The same list draws the form, checks what was typed, saves it and handles photos.
 *
 * Types: text, textarea, richtext (Summernote), image, checkbox, number, url, datetime, select (options in 'options')
 */
abstract class CrudController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** "products": the route names (admin.products.*) and the photo folder */
    abstract protected function key(): string;

    /** [singular, plural] */
    abstract protected function names(): array;

    /** @return array<string, array{0:string,1:string,2:array,3?:string,options?:array}> */
    abstract protected function fields(): array;

    /** Columns on the list: [label => fn (model) => string|HtmlString] */
    abstract protected function columns(): array;

    /** The field that becomes the address part (slug), if this content has its own page */
    protected function slugFrom(): ?string
    {
        return null;
    }

    protected function query(Request $request): Builder
    {
        return $this->model()::query()->latest('id');
    }

    /** Fields searched by the search box */
    protected function searchable(): array
    {
        return [];
    }

    /** A link to see it on the site, if it has a page */
    protected function viewUrl(Model $item): ?string
    {
        return method_exists($item, 'url') ? $item->url() : null;
    }

    /** Values a new item starts with */
    protected function defaults(): array
    {
        return [];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $items = $this->query($request)
            ->when($q !== '' && $this->searchable(), fn ($query) => $query->where(function ($w) use ($q) {
                foreach ($this->searchable() as $field) {
                    $w->orWhere($field, 'like', "%{$q}%");
                }
            }))
            ->paginate(25)->withQueryString();

        return view('admin.crud.index', $this->shared() + [
            'items' => $items, 'q' => $q, 'columns' => $this->columns(),
            // The "Add" pop-up: a blank item, opened straight away from ?new=1 or after a mistake in it
            'blank' => new ($this->model())($this->defaults()),
            'fields' => $this->fields(),
            'openAdd' => $request->boolean('new') || (session('errors') && old('_modal') === 'create'),
            'total' => $this->model()::count(),
        ]);
    }

    /** Adding happens in a pop-up on the list */
    public function create()
    {
        return redirect()->route("admin.{$this->key()}.index", ['new' => 1]);
    }

    public function store(Request $request)
    {
        $item = new ($this->model())();
        $this->save($request, $item);

        return redirect()->route("admin.{$this->key()}.edit", $item)->with('ok', ucfirst($this->names()[0]) . ' added.');
    }

    public function edit(string $id)
    {
        $item = $this->find($id);

        return view('admin.crud.form', $this->shared() + ['item' => $item, 'fields' => $this->fields(), 'viewUrl' => $this->viewUrl($item)]);
    }

    public function update(Request $request, string $id)
    {
        $item = $this->find($id);
        $this->save($request, $item);

        return redirect()->route("admin.{$this->key()}.edit", $item)->with('ok', 'Saved.');
    }

    public function destroy(string $id)
    {
        $item = $this->find($id);
        foreach ($this->fields() as $name => $f) {
            if ($f[1] === 'image') {
                Media::delete($item->{$name});
            }
        }
        $item->delete();

        return redirect()->route("admin.{$this->key()}.index")->with('ok', ucfirst($this->names()[0]) . ' deleted.');
    }

    protected function find(string $id): Model
    {
        $model = $this->model();

        return $model::where((new $model)->getRouteKeyName(), $id)->firstOrFail();
    }

    protected function shared(): array
    {
        return ['key' => $this->key(), 'names' => $this->names(), 'hasSlug' => $this->slugFrom() !== null,
            'thumb' => collect($this->fields())->filter(fn ($f) => $f[1] === 'image')->keys()->first(),
            'icon' => $this->icon(), 'wideForm' => collect($this->fields())->contains(fn ($f) => $f[1] === 'richtext')];
    }

    /** The icon for this content in pop-ups and empty lists */
    protected function icon(): string
    {
        return 'file';
    }

    protected function save(Request $request, Model $item): void
    {
        $rules = [];
        $labels = [];
        foreach ($this->fields() as $name => $f) {
            $labels[$name] = Str::lower($f[0]);
            $rules[$name] = $f[1] === 'image' ? \App\Support\Media::RULE : $f[2];
        }
        if ($this->slugFrom()) {
            $rules['slug'] = ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]*$/'];
            $labels['slug'] = 'address';
        }
        $data = $request->validate($rules, ['slug.regex' => 'The address can only have small letters, numbers and dashes.', 'uploaded' => 'That photo is too big for the server to accept. Try a smaller one (under 2 MB).'], $labels);

        foreach ($this->fields() as $name => $f) {
            if ($f[1] === 'image') {
                $data[$name] = Media::replace($request->file($name), $item->{$name}, $this->key(), $request->boolean("remove_{$name}"));
            } elseif ($f[1] === 'richtext') {
                $data[$name] = \App\Support\Html::forSaving($data[$name] ?? null);
            } elseif ($f[1] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($f[1] === 'number') {
                $data[$name] = (int) ($data[$name] ?? 0);
            }
        }

        if ($from = $this->slugFrom()) {
            $wanted = trim((string) ($data['slug'] ?? '')) ?: (string) $data[$from];
            $data['slug'] = $this->model()::uniqueSlug($wanted, $item->exists ? $item->getKey() : null);
        }

        $this->beforeSave($item, $data, $request);
        $item->fill($data)->save();

        // Tell Bing straight away when something public was added or changed
        if (($url = $this->viewUrl($item)) && $this->isPublic($item)) {
            \App\Support\IndexNow::pingSoon(array_filter([$url, route('sitemap'), route('llms')]));
        }
    }

    /** Is this item on the website (not a draft or hidden)? */
    protected function isPublic(Model $item): bool
    {
        return match (true) {
            $item instanceof \App\Models\Post => $item->isLive(),
            isset($item->is_published) => (bool) $item->is_published,
            isset($item->is_active) => (bool) $item->is_active,
            default => true,
        };
    }

    /** Last changes before saving (e.g. who wrote a post) */
    protected function beforeSave(Model $item, array &$data, Request $request): void
    {
    }
}
