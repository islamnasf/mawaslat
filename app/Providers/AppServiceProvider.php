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
        // Behind Render's HTTPS proxy the request arrives as http, which would
        // make asset() emit http:// URLs and the browser blocks them as mixed
        // content (no CSS at all). Force https for every generated URL.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
