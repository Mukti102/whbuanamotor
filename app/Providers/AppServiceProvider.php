<?php

namespace App\Providers;

use App\Models\Setting;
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

        // Ambil semua setting dari database
        $settings = Setting::pluck('value', 'key')->toArray();

        // Share ke semua view
        view()->share('settings', $settings);
    }
}
