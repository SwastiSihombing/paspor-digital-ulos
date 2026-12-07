<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Di produksi semua URL (QR code, aset, tautan) memakai https, termasuk
        // saat hosting meneruskan permintaan ke aplikasi lewat http di belakang proxy.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Dibaca dari config, bukan env(), supaya tetap berlaku setelah config:cache.
        $proxy = config('app.trusted_proxies');
        if (filled($proxy)) {
            TrustProxies::at($proxy === '*' ? '*' : array_map('trim', explode(',', $proxy)));
        }

        // Form booking publik: paling banyak 5 kiriman per jam dari satu IP.
        RateLimiter::for('booking', fn (Request $request) => Limit::perHour(5)->by($request->ip()));
    }
}
