<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ---------- The website ----------
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/products/{product:slug}', [SiteController::class, 'product'])->name('products.show');
Route::get('/work', [SiteController::class, 'work'])->name('work.index');
Route::get('/work/{project:slug}', [SiteController::class, 'project'])->name('work.show');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog.index');
Route::get('/blog/feed', [SiteController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{post:slug}', [SiteController::class, 'post'])->name('blog.show');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::get('/llms.txt', [SiteController::class, 'llms'])->name('llms');
Route::get('/indexnow-key.txt', fn () => response(\App\Support\IndexNow::key())->header('Content-Type', 'text/plain'))->name('indexnow.key');

Route::middleware('throttle:forms')->group(function () {
    Route::post('/request', [FormController::class, 'enquiry'])->name('enquiry');
    Route::post('/subscribe', [FormController::class, 'subscribe'])->name('subscribe');
});
Route::get('/unsubscribe/{token}', [FormController::class, 'unsubscribe'])->name('unsubscribe');

// ---------- The admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:admin-login');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::post('/upload', [Admin\MediaController::class, 'upload'])->name('upload');
        Route::post('/preview', [Admin\MediaController::class, 'preview'])->name('preview');

        Route::get('/insights', [Admin\InsightsController::class, 'index'])->name('insights');
        Route::post('/insights/locate', [Admin\InsightsController::class, 'locate'])->name('insights.locate');
        Route::get('/analytics', [Admin\AnalyticsController::class, 'edit'])->name('analytics');
        Route::post('/analytics', [Admin\AnalyticsController::class, 'update'])->name('analytics.update');

        Route::get('/content', [Admin\ContentController::class, 'edit'])->name('content');
        Route::post('/content', [Admin\ContentController::class, 'update'])->name('content.update');
        Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings');
        Route::post('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');

        Route::get('/services', [Admin\ServiceController::class, 'index'])->name('services');
        Route::post('/services/groups', [Admin\ServiceController::class, 'storeGroup'])->name('services.groups.store');
        Route::put('/services/groups/{group}', [Admin\ServiceController::class, 'updateGroup'])->name('services.groups.update');
        Route::delete('/services/groups/{group}', [Admin\ServiceController::class, 'destroyGroup'])->name('services.groups.destroy');
        Route::post('/services/groups/{group}/services', [Admin\ServiceController::class, 'storeService'])->name('services.store');
        Route::put('/services/{service}', [Admin\ServiceController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{service}', [Admin\ServiceController::class, 'destroyService'])->name('services.destroy');

        foreach (['products' => Admin\ProductController::class, 'projects' => Admin\ProjectController::class,
            'posts' => Admin\PostController::class, 'testimonials' => Admin\TestimonialController::class] as $name => $controller) {
            Route::resource($name, $controller)->except('show')->parameters([$name => 'id']);
        }

        Route::get('/enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::get('/subscribers/export', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
        Route::resource('subscribers', Admin\SubscriberController::class)->only(['index', 'store', 'destroy']);

        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::put('/account/password', [Admin\UserController::class, 'password'])->name('password');
    });
});
