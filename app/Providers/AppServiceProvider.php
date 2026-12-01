<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // The section menu in the newspaper's header and footer (cleared when a section changes).
        View::composer('news.layout', fn ($view) => $view->with(
            'navSections',
            cache()->remember(Category::MENU_CACHE, 600, fn () => Category::ordered()->get(['id', 'name', 'slug'])),
        ));

        // Saving, publishing and deleting articles. The shared demo account is limited per visitor,
        // so one person can't flood the demo paper; real accounts aren't limited.
        RateLimiter::for('newsroom-writes', fn (Request $request) => $request->user()?->isDemo() && ! $request->isMethodSafe()
            ? Limit::perHour(60)->by('demo|'.$request->ip())->response(fn () => back()->with('error', 'That’s a lot of saving for a demo. Please try again in a while.'))
            : Limit::none());
    }
}
