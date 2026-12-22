<?php

namespace App\Providers;

use App\Support\Content;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Some file managers drop empty folders when they extract a zip: make the working folders if they are missing
        foreach (['app', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
            $path = storage_path($dir);
            if (! is_dir($path)) {
                @mkdir($path, 0775, true);
            }
        }
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Email over HTTPS for hosting that blocks the mail ports (MAIL_MAILER=bridge)
        Mail::extend('bridge', fn (array $config) => new \App\Mail\Transport\BridgeTransport(
            (string) ($config['url'] ?? ''), (string) ($config['key'] ?? ''), (int) ($config['timeout'] ?? 15),
        ));

        // Public forms: a few tries a minute per visitor, so bots can't flood the inbox
        RateLimiter::for('forms', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(40)->by($request->ip()),
        ]);
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(6)->by($request->ip() . '|' . strtolower((string) $request->input('email'))));

        View::share('c', new class {
            public function __call($name, $args) { return Content::$name(...$args); }
            public function __get($key) { return Content::get($key); }
        });
    }
}
