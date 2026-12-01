<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// The newspaper
Route::get('/', [NewsController::class, 'home'])->name('home');
Route::get('/news/{slug}', [NewsController::class, 'article'])->name('article');
Route::get('/section/{slug}', [NewsController::class, 'section'])->name('section');
Route::get('/topic/{slug}', [NewsController::class, 'tag'])->name('tag');
Route::get('/search', [NewsController::class, 'search'])->name('search');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', fn () => response(implode("\n", [
    'User-agent: *',
    config('dispatch.noindex') ? 'Disallow: /' : 'Disallow: /dashboard',
    '',
    'Sitemap: '.route('sitemap'),
    '',
]))->header('Content-Type', 'text/plain'))->name('robots');

// Fixed pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'send'])->middleware('throttle:5,10')->name('contact.send');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// The newsroom (admin)
Route::middleware(['auth', 'verified', 'throttle:newsroom-writes'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::post('posts/{post}/toggle-trending', [PostController::class, 'toggleTrending'])->name('posts.toggleTrending');
    Route::post('posts/{post}/toggle-featured', [PostController::class, 'toggleFeatured'])->name('posts.toggleFeatured');
    Route::post('posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::post('posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');
    Route::get('posts/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');

    Route::resource('posts', PostController::class)->except('show');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
