<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
<<<<<<< HEAD
        if (str_contains(request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
=======
        if (str_contains(request()->getHost(), 'ngrok')) { 
            URL::forceScheme('https'); 
>>>>>>> 8ee5911e8e12af2f91ba3e8b8993c09f41cd9ddb
        }
    }
}
