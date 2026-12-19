<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Content;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * "Page text & photos": every editable line of the pages. SettingsController uses the same screen
 * for "Site settings" (business details, contacts, social links, Google, search & sharing).
 */
class ContentController extends Controller
{
    /** The fields this screen edits, grouped in tabs */
    protected function schema(): array
    {
        return Content::FIELDS;
    }

    /** Route name and headings for this screen */
    protected function screen(): array
    {
        return ['route' => 'admin.content', 'title' => 'Page text & photos', 'crumb' => 'Website / Page text & photos',
            'intro' => 'The words and pictures on the website. Empty boxes use the original text, shown faintly.'];
    }

    public function edit(Request $request)
    {
        $schema = $this->schema();
        $sections = array_keys($schema);
        $section = in_array($request->query('section'), $sections, true) ? $request->query('section') : $sections[0];

        return view('admin.content', $this->screen() + ['sections' => $sections, 'section' => $section, 'fields' => $schema[$section], 'saved' => Content::all()]);
    }

    public function update(Request $request)
    {
        $schema = $this->schema();
        $section = $request->input('section');
        abort_unless(isset($schema[$section]), 404);
        $fields = $schema[$section];

        $rules = [];
        foreach ($fields as $key => [$label, $type]) {
            $rules[$key] = match ($type) {
                'image' => Media::RULE,
                'email' => ['nullable', 'email', 'max:160'],
                'url' => ['nullable', 'url:https', 'max:300'],
                'textarea', 'list' => ['nullable', 'string', 'max:6000'],
                default => ['nullable', 'string', 'max:300'],
            };
        }
        $data = $request->validate($rules, ['url' => 'Links must start with https://', 'uploaded' => 'That photo is too big for the server to accept. Try a smaller one (under 2 MB).'], collect($fields)->map(fn ($f) => Str::lower($f[0]))->all());

        $values = [];
        foreach ($fields as $key => [$label, $type, $default]) {
            if ($type === 'image') {
                $current = Content::all()[$key] ?? null;
                $file = $request->file($key);
                if ($file) {
                    Media::delete($current);
                    $values[$key] = Media::store($file, 'site');
                } elseif ($request->boolean("reset_{$key}")) {
                    Media::delete($current);
                    $values[$key] = null;   // back to the built-in picture
                }

                continue;
            }
            $value = isset($data[$key]) ? trim((string) $data[$key]) : null;
            if ($key === 'whatsapp' && $value !== null) {
                $value = preg_replace('/\D+/', '', $value);   // numbers only
            }
            if ($key === 'country_code' && $value !== null) {
                $value = Str::upper(substr($value, 0, 2));
            }
            $values[$key] = $value;
        }
        Content::set($values);
        \App\Support\IndexNow::pingSoon([route('home'), route('llms')]);

        return redirect()->route($this->screen()['route'], ['section' => $section])->with('ok', "{$section} saved.");
    }
}
