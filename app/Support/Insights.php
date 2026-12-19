<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

/**
 * Visitor insights: a light, private page-view log kept on our own server.
 * No cookies and no outside trackers. Bots and people signed in to the admin are not counted.
 * Visitor locations (city level) come from free IP lookup services and are cached.
 */
class Insights
{
    public const KEEP_DAYS = 180;

    public static function isBot(string $ua): bool
    {
        return $ua === '' || (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegram|preview|monitor|curl|wget|python|httpclient|headless|lighthouse|pingdom|uptime|scan/i', $ua);
    }

    public static function device(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/iPad|Tablet|(Android(?!.*Mobile))/i', $ua) => 'Tablet',
            (bool) preg_match('/Mobi|iPhone|Android/i', $ua) => 'Mobile',
            default => 'Desktop',
        };
    }

    public static function browser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Other',
        };
    }

    /** Called after every public page has been sent */
    public static function track(Request $request, Response $response): void
    {
        $code = $response->getStatusCode();
        if (! $request->isMethod('GET') || ! in_array($code, [200, 404], true)
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return;
        }
        $ua = (string) $request->userAgent();
        if (self::isBot($ua) || auth()->check()) {
            return;
        }

        try {
            $title = null;
            if ($code === 404) {
                $title = '404 Not found';
            } elseif (preg_match('#<title>(.*?)</title>#s', (string) $response->getContent(), $m)) {
                $title = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5);
            }
            $ref = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
            if ($ref === $request->getHost()) {
                $ref = '';
            }
            $ip = (string) $request->ip();

            DB::table('page_views')->insert([
                'path' => mb_substr('/' . ltrim($request->path(), '/'), 0, 255),
                'title' => $title ? mb_substr($title, 0, 160) : null,
                'ip' => $ip,
                'visitor' => substr(hash('sha256', $ip . '|' . $ua . '|' . now()->format('Y-m-d') . '|' . config('app.key')), 0, 16),
                'referrer' => mb_substr((string) preg_replace('/^www\./', '', $ref), 0, 120) ?: null,
                'device' => self::device($ua),
                'browser' => self::browser($ua),
                'ms' => defined('LARAVEL_START') ? (int) round((microtime(true) - LARAVEL_START) * 1000) : null,
                'created_at' => now(),
            ]);

            // Tidy up now and then
            if (random_int(1, 500) === 1) {
                DB::table('page_views')->where('created_at', '<', now()->subDays(self::KEEP_DAYS))->delete();
            }
        } catch (\Throwable $e) {
            report($e);   // insights must never break the website
        }
    }

    public static function isPrivateIp(?string $ip): bool
    {
        return ! $ip || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    /** Look up a few IP addresses we haven't located yet (kept for good after) */
    public static function resolve(array $ips, int $max = 25): void
    {
        $ips = array_values(array_unique(array_filter($ips, fn ($ip) => ! self::isPrivateIp($ip))));
        if (! $ips) {
            return;
        }
        $known = DB::table('ip_geo')->whereIn('ip', $ips)->pluck('ip')->flip();
        $todo = array_slice(array_values(array_filter($ips, fn ($ip) => ! isset($known[$ip]))), 0, $max);
        $started = microtime(true);
        foreach ($todo as $ip) {
            if (microtime(true) - $started > 8) {
                break;   // never keep the page waiting long
            }
            if ($geo = self::lookup($ip)) {
                DB::table('ip_geo')->insertOrIgnore($geo + ['ip' => $ip, 'looked_up_at' => now()]);
            }
        }
    }

    /** Free lookup services (no key needed): ipwho.is first, ip-api.com as a fallback */
    public static function lookup(string $ip): ?array
    {
        $get = function (string $url): ?array {
            try {
                $r = Http::timeout(4)->connectTimeout(3)->withUserAgent('CHEDCODES-insights')->get($url);

                return $r->successful() ? $r->json() : null;
            } catch (\Throwable) {
                return null;
            }
        };
        $cut = fn ($v, $n) => ($v = mb_substr((string) $v, 0, $n)) !== '' ? $v : null;

        $j = $get('https://ipwho.is/' . rawurlencode($ip) . '?fields=success,country,country_code,region,city,connection');
        if ($j && ! empty($j['success'])) {
            return ['country' => $cut($j['country'] ?? '', 80), 'country_code' => $cut($j['country_code'] ?? '', 2), 'region' => $cut($j['region'] ?? '', 80),
                'city' => $cut($j['city'] ?? '', 80), 'org' => $cut($j['connection']['org'] ?? $j['connection']['isp'] ?? '', 120)];
        }
        $j = $get('http://ip-api.com/json/' . rawurlencode($ip) . '?fields=status,country,countryCode,regionName,city,isp');
        if ($j && ($j['status'] ?? '') === 'success') {
            return ['country' => $cut($j['country'], 80), 'country_code' => $cut($j['countryCode'], 2), 'region' => $cut($j['regionName'], 80),
                'city' => $cut($j['city'], 80), 'org' => $cut($j['isp'], 120)];
        }

        return null;
    }

    /** ip → ['place' => 'Nairobi, Kenya', 'flag' => '🇰🇪', 'org' => 'Safaricom'] */
    public static function places(array $ips): array
    {
        $out = [];
        foreach (array_unique(array_filter($ips)) as $ip) {
            if (self::isPrivateIp($ip)) {
                $out[$ip] = ['place' => in_array($ip, ['127.0.0.1', '::1'], true) ? 'This computer' : 'Local network', 'flag' => '', 'org' => ''];
            }
        }
        foreach (DB::table('ip_geo')->whereIn('ip', array_keys(array_diff_key(array_flip(array_filter($ips)), $out)))->get() as $g) {
            $out[$g->ip] = ['place' => implode(', ', array_filter([$g->city, $g->country])) ?: 'Unknown', 'flag' => self::flag($g->country_code), 'org' => (string) $g->org];
        }

        return $out;
    }

    public static function flag(?string $cc): string
    {
        $cc = strtoupper((string) $cc);
        if (! preg_match('/^[A-Z]{2}$/', $cc)) {
            return '';
        }

        return mb_chr(0x1F1E6 + ord($cc[0]) - 65) . mb_chr(0x1F1E6 + ord($cc[1]) - 65);
    }
}
