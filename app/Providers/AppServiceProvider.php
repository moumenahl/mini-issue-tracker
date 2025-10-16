<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)->by($request->ip());
        });
        RateLimiter::for('register', function ($request) {
            return Limit::perMinute(3)->by($request->ip());
        });
        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(30)->by(optional($request->user())->id ?: $request->ip());
        });
        RateLimiter::for('file_upload', function ($request) {
            return Limit::perMinute(10)->by(optional($request->user())->id ?: $request->ip());
        });
      
    }
}
