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

        RateLimiter::for('login', function (Request $request) {
            $key = sha1(
                $request->ip() . '|' . strtolower((string) $request->input('username')),
            );
            return Limit::perMinute(5)->by($key);
        });

        // Permintaan tautan reset — batasi per email + IP.
        RateLimiter::for('forgot-password', function (Request $request) {
            $key = sha1($request->ip().'|'.strtolower((string) $request->input('email')));

            return Limit::perMinute(3)->by($key);
        });

        // Simpan kata sandi baru dari tautan email — batasi per IP.
        RateLimiter::for('reset-password', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Unggah berkas (gambar/dokumen) — batasi per pengguna.
        RateLimiter::for('uploads', function (Request $request) {
            return Limit::perMinute(20)->by($request->user()?->id ?: $request->ip());
        });

        // Impor Excel/CSV — lebih ketat karena memproses banyak baris.
        RateLimiter::for('imports', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
        });
    }
}
