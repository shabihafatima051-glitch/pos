<?php

namespace App\Providers;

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
        // Share store settings with every view as $store.
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with('store', \App\Models\Setting::current());
        });
    }
}
