<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $theme = config('newlogin.view_theme', 'v22');
        $finder = View::getFinder();

        // Active theme first, then v22 as base fallback (so v38 only overrides what it needs).
        foreach (array_unique([$theme, 'v22']) as $name) {
            $path = resource_path('views/'.$name);
            if (is_dir($path)) {
                // prependLocation stacks; prepend in reverse so $theme ends up first.
            }
        }
        // Prepend in reverse order: v22 first (becomes lower priority), then theme (wins).
        foreach (array_reverse(array_values(array_unique([$theme, 'v22']))) as $name) {
            $path = resource_path('views/'.$name);
            if (is_dir($path)) {
                $finder->prependLocation($path);
            }
        }
    }
}
