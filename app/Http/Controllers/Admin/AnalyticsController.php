<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Content;
use Illuminate\Http\Request;

/** Google Analytics, Search Console and Bing: the codes, and the links to give them */
class AnalyticsController extends Controller
{
    public const FIELDS = [
        'ga_id' => ['Google Analytics Measurement ID', 'Google Analytics → Admin → Data streams → your website. Looks like G-AB12CD34EF. Pasting the whole code snippet also works. Your own visits while signed in to the admin are not counted.'],
        'google_verification' => ['Google Search Console verification', 'In Search Console add the property for this site, choose “HTML tag”, and paste the whole tag or just the code.'],
        'bing_verification' => ['Bing Webmaster Tools verification', 'Optional: Bing also feeds ChatGPT and Copilot search. Easiest: in Bing Webmaster Tools choose “Import from Google Search Console”. Otherwise paste the msvalidate.01 tag or code.'],
    ];

    public function edit()
    {
        return view('admin.analytics', ['fields' => self::FIELDS, 'saved' => Content::all(),
            'ga' => self::gaId(), 'google' => self::code('google_verification'), 'bing' => self::code('bing_verification')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(collect(self::FIELDS)->map(fn () => ['nullable', 'string', 'max:500'])->all());
        Content::set(collect($data)->map(fn ($v) => $v !== null ? trim($v) : null)->all());

        return back()->with('ok', 'Saved.' . (filled($data['google_verification'] ?? null) ? ' Now click “Verify” in Search Console.' : ''));
    }

    /** "G-AB12CD34EF", from the ID or from a whole pasted snippet */
    public static function gaId(): ?string
    {
        return preg_match('/\b(G-[A-Z0-9]{4,})\b/i', Content::get('ga_id'), $m) ? strtoupper($m[1]) : null;
    }

    /** The code from a pasted <meta ... content="CODE"> tag, or the code itself */
    public static function code(string $key): ?string
    {
        $v = trim(Content::get($key));
        if ($v === '') {
            return null;
        }
        if (preg_match('/content=["\']([^"\']+)["\']/i', $v, $m)) {
            $v = $m[1];
        }

        return preg_match('/^[A-Za-z0-9_\-]{6,100}$/', $v) ? $v : null;
    }
}
