<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        // Saat dibuka lewat tunnel HTTPS, APP_URL diisi alamat https.
        // Semua tautan, form, dan file CSS/JS lalu memakai alamat itu, bukan http:// atau 127.0.0.1.
        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme('https');
        }

        // Batas percobaan login: 5 kali per menit untuk setiap email.
        // Dihitung per email karena di balik tunnel semua pengunjung terlihat dari IP yang sama.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by(Str::lower((string) $request->input('email')).'|'.$request->ip())
                ->response(fn () => back()
                    ->withErrors(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam 1 menit.'])
                    ->onlyInput('email'));
        });
    }
}
