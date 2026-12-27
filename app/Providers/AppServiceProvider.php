<?php

namespace App\Providers;

use App\Models\IndustryCategory;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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
        Paginator::useBootstrapFive();
        Schema::defaultStringLength(191);

        // Shared data for the public layout (navigation footer industries, site settings)
        View::composer('layouts.public', function ($view) {
            $view->with('footerIndustries', Cache::remember('footer_industries', 3600, fn () => IndustryCategory::active()->topLevel()->orderBy('sort_order')->get(['id', 'name', 'slug'])));
            $view->with('site', fn (string $key, ?string $default = null) => Setting::get($key, $default));
        });
    }
}
