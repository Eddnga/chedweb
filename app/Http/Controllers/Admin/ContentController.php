<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Content;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** "Page text & photos": every editable line of the home page, contact details, SEO */
class ContentController extends Controller
{
    public function edit(Request $request)
    {
        $sections = array_keys(Content::FIELDS);
        $section = in_array($request->query('section'), $sections, true) ? $request->query('section') : $sections[0];

        return view('admin.content', ['sections' => $sections, 'section' => $section, 'fields' => Content::FIELDS[$section], 'saved' => Content::all()]);
    }

    public function update(Request $request)
    {
        $section = $request->input('section');
        abort_unless(isset(Content::FIELDS[$section]), 404);
        $fields = Content::FIELDS[$section];

        $rules = [];
        foreach ($fields as $key => [$label, $type]) {
            $rules[$key] = match ($type) {
                'image' => Media::RULE,
                'email' => ['nullable', 'email', 'max:160'],
                'url' => ['nullable', 'url', 'max:300'],
                'textarea', 'list' => ['nullable', 'string', 'max:3000'],
                default => ['nullable', 'string', 'max:300'],
            };
        }
        $data = $request->validate($rules, [], collect($fields)->map(fn ($f) => Str::lower($f[0]))->all());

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
            $values[$key] = isset($data[$key]) ? trim((string) $data[$key]) : null;
        }
        Content::set($values);

        return redirect()->route('admin.content', ['section' => $section])->with('ok', "{$section} saved.");
    }
}
