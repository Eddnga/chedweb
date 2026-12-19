<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * IndexNow: tells Bing (and Yandex, Seznam, Naver) the moment a page is added or changed, instead
 * of waiting for them to come back. Bing's results also feed ChatGPT search and Copilot.
 * Only runs on the live site, after the page has been saved and answered.
 */
class IndexNow
{
    /** The site's IndexNow key, made once and kept in the settings */
    public static function key(): string
    {
        $key = Content::all()['indexnow_key'] ?? null;
        if (! $key) {
            $key = Str::lower(Str::random(32));
            Content::set(['indexnow_key' => $key]);
        }

        return $key;
    }

    /** Send these addresses after the current page has been answered (live site only) */
    public static function pingSoon(array $urls): void
    {
        if (! app()->isProduction() || ! $urls) {
            return;
        }
        \Illuminate\Support\defer(fn () => self::ping($urls));
    }

    public static function ping(array $urls): bool
    {
        $host = parse_url(url('/'), PHP_URL_HOST);
        $urls = array_values(array_unique(array_filter($urls, fn ($u) => parse_url($u, PHP_URL_HOST) === $host)));
        if (! $urls || in_array($host, ['localhost', '127.0.0.1'], true)) {
            return false;
        }

        try {
            return Http::timeout(8)->asJson()->post('https://api.indexnow.org/indexnow', [
                'host' => $host,
                'key' => self::key(),
                'keyLocation' => route('indexnow.key'),
                'urlList' => array_slice($urls, 0, 100),
            ])->successful();
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
