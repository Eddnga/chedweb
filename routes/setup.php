<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
 * The setup page, for hosting without a terminal: https://chedcodes.com/setup/<SETUP_TOKEN>
 * It only exists while SETUP_TOKEN is set in .env (at least 20 characters). Empty it when you are done.
 */

$guard = function (string $token): void {
    $expected = (string) config('app.setup_token', '');
    abort_unless(strlen($expected) >= 20 && hash_equals($expected, $token), 404);
};

$status = function (): array {
    $db = config('database.connections.sqlite.database');
    $tables = false;
    try {
        $tables = Schema::hasTable('users');
    } catch (\Throwable) {
    }

    return [
        'checks' => [
            ['PHP ' . PHP_VERSION, version_compare(PHP_VERSION, '8.3.0', '>=')],
            ['APP_KEY is set', (string) config('app.key') !== ''],
            ['storage and bootstrap/cache can be written', is_writable(storage_path()) && is_writable(base_path('bootstrap/cache'))],
            ['public/uploads can be written', is_writable(public_path('uploads'))],
            ['Database file exists: database/database.sqlite', config('database.default') !== 'sqlite' || File::exists($db)],
            ['Database tables are made', $tables],
        ],
        'hasAdmin' => $tables && User::exists(),
    ];
};

Route::get('setup/{token}', function (string $token) use ($guard, $status) {
    $guard($token);

    return view('setup', $status() + ['token' => $token, 'message' => null, 'log' => null]);
})->name('setup');

Route::post('setup/{token}/database', function (string $token) use ($guard, $status) {
    $guard($token);
    @set_time_limit(300);
    try {
        if (config('database.default') === 'sqlite') {
            $db = config('database.connections.sqlite.database');
            if (! File::exists($db)) {
                File::ensureDirectoryExists(dirname($db));
                File::put($db, '');
            }
        }
        Artisan::call('migrate', ['--force' => true]);
        $log = Artisan::output();
        Artisan::call('db:seed', ['--force' => true]);   // the starting content, only when the site is empty
        Artisan::call('optimize:clear');
        $message = 'The database is up to date.';
    } catch (\Throwable $e) {
        report($e);
        $log = null;
        $message = 'Something went wrong: ' . $e->getMessage();
    }

    return view('setup', $status() + ['token' => $token, 'message' => $message, 'log' => $log]);
})->name('setup.database');

Route::post('setup/{token}/admin', function (Request $request, string $token) use ($guard, $status) {
    $guard($token);
    abort_if($status()['hasAdmin'], 403, 'There is already an admin. Add more people from the admin itself.');

    // No sessions here, so problems are shown on the page itself
    $v = \Illuminate\Support\Facades\Validator::make($request->only('name', 'email', 'password'), [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'password' => ['required', 'string', 'min:10'],
    ]);
    if ($v->fails()) {
        return view('setup', $status() + ['token' => $token, 'message' => $v->errors()->first(), 'log' => null]);
    }
    $data = $v->validated();
    User::create($data);

    return view('setup', $status() + ['token' => $token, 'message' => "{$data['name']} can now sign in at /admin.", 'log' => null]);
})->name('setup.admin');

Route::post('setup/{token}/clear', function (string $token) use ($guard, $status) {
    $guard($token);
    Artisan::call('optimize:clear');

    return view('setup', $status() + ['token' => $token, 'message' => 'Saved settings and pages were cleared; .env is read fresh.', 'log' => null]);
})->name('setup.clear');
