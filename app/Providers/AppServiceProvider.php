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
        \Illuminate\Support\Facades\View::share('unread_count', \App\Models\Reservation::where('is_read', false)->count());
        \Illuminate\Support\Facades\View::share('site_name', \App\Models\Setting::get('site_name', 'andros'));
    }
}
