<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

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
        //   URL::forceScheme('https');

        // Rate limiter login: 5 percobaan per menit per kombinasi IP + username.
        // Dipasang di route POST login lewat middleware `throttle:login`
        // sebagai perlindungan brute-force, baik dari satu IP maupun
        // terhadap satu akun tertentu (brute force / credential stuffing).
        RateLimiter::for('login', function (Request $request) {
            $key = sha1(
                $request->ip() . '|' . strtolower((string) $request->input('username')),
            );

            return Limit::perMinute(5)->by($key);
        });
    }
}
