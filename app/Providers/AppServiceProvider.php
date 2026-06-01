<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Ép HTTPS ở môi trường production (mọi URL sinh ra dùng https)
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
