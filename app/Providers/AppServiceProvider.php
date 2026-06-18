<?php

namespace App\Providers;

use App\Auth\SpringBootUserProvider;
use App\Services\SpringBootAuthService;
use Illuminate\Support\Facades\Auth;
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
        Auth::provider('springboot', function ($app, array $config) {
            return new SpringBootUserProvider($app->make(SpringBootAuthService::class));
        });
    }
}
