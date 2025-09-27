<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Passport::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(255);
        if (env('REDIRECT_HTTPS')) {
            URL::forceScheme('https');
        }

        $timeout = (int) env('TOKEN_VALIDITY_IN_MINUTES', 60);

        Passport::enablePasswordGrant();
        Passport::tokensExpireIn(now()->addMinutes($timeout));
        Passport::refreshTokensExpireIn(now()->addMinutes($timeout));
    }
}
