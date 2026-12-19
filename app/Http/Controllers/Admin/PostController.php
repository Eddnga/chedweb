<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class PostController extends CrudController
{
    protected function model(): string { return Post::class; }
    protected function key(): string { return 'posts'; }
    protected function names(): array { return ['article', 'blog']; }
    protected function slugFrom(): ?string { return 'title'; }
    protected function searchable(): array { return ['title', 'tag', 'excerpt']; }
    protected function defaults(): array { return ['published_at' => now()]; }

    protected function query(Request $request): Builder
    {
        return Post::query()->orderByRaw('published_at is null desc')->latest('published_at')->latest('id');
    }

    protected function icon(): string { return 'file'; }

    protected function fields(): array
    {
        return [
            'title' => ['Title', 'text', ['required', 'string', 'max:200']],
            'tag' => ['Tag', 'text', ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9 &+-]*$/'], 'One word, e.g. SEO, AEO, Google, NFC, Branding'],
            'excerpt' => ['Short intro', 'textarea', ['nullable', 'string', 'max:500'], 'Shown under the title, and on Google when the Google description is empty.', 'limit' => 160],
            'image' => ['Cover photo', 'image', []],
            'icon' => ['Icon when there is no photo', 'select', ['nullable', 'in:' . implode(',', array_keys(Icons::PATHS))], 'options' => array_combine(array_keys(Icons::PATHS), array_keys(Icons::PATHS))],
            'body' => ['Article', 'richtext', ['nullable', 'string', 'max:100000']],
            'published_at' => ['Publish on', 'datetime', ['nullable', 'date'], 'Empty = draft (not on the site). A future date publishes it then.'],
            'seo_title' => ['Google title', 'text', ['nullable', 'string', 'max:160'], 'Shown as the blue link on Google. Leave empty to use the name.', 'limit' => 60],
            'seo_description' => ['Google description', 'textarea', ['nullable', 'string', 'max:300'], 'The grey text under the link on Google. Say what it is, who it is for and why click.', 'limit' => 160],
        ];
    }

    protected function columns(): array
    {
        return [
            'Title' => fn (Post $p) => $p->title,
            'Tag' => fn (Post $p) => $p->tag ? '#' . $p->tag : '—',
            'Status' => fn (Post $p) => new HtmlString(match (true) {
                $p->published_at === null => '<span class="pill">Draft</span>',
                $p->published_at->isFuture() => '<span class="pill contacted">Publishes ' . e($p->published_at->format('j M, H:i')) . '</span>',
                default => '<span class="pill won">Live · ' . e($p->published_at->format('j M Y')) . '</span>',
            }),
        ];
    }

    protected function beforeSave(Model $item, array &$data, Request $request): void
    {
        $item->author_id ??= $request->user()->id;
    }
}
