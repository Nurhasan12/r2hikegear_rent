<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
    // public function boot(): void
    // {
    //     $this->configureDefaults();

    //     $appUrl = config('app.url');

    //     // Jalankan force URL jika di production/staging ATAU jika sedang pakai VS Code Dev Tunnels
    //     if (
    //         app()->environment('production', 'staging') || 
    //         (is_string($appUrl) && str_contains($appUrl, 'devtunnels.ms'))
    //     ) {
    //         if (is_string($appUrl) && $appUrl !== '') {
    //             URL::forceRootUrl($appUrl);

    //             if (str_starts_with($appUrl, 'https://')) {
    //                 URL::forceScheme('https');
    //             }
    //         }
    //     }
    // }

    public function boot(): void
    {
        $this->configureDefaults();

        // Deteksi jika request datang dari tunnel HTTPS Ngrok
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            URL::forceScheme('https');

            // Paksa root URL mengikuti domain ngrok yang sedang aktif secara dinamis
            if (isset($_SERVER['HTTP_X_FORWARDED_HOST'])) {
                URL::forceRootUrl('https://' . $_SERVER['HTTP_X_FORWARDED_HOST']);
            }
        }
    }

    // public function boot(): void
    // {
    //     $this->configureDefaults();

    //     // 1. Cek dari Request Header (VS Code Tunnels & Ngrok ngirim ini secara otomatis)
    //     $isForwardedHttps = isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https';
        
    //     // 2. Cek apakah Host yang ngakses mengandung domain tunnel microsoft
    //     $isDevTunnel = isset($_SERVER['HTTP_X_FORWARDED_HOST']) && str_contains($_SERVER['HTTP_X_FORWARDED_HOST'], 'devtunnels.ms');

    //     // Jika di prod/staging, ATAU diakses lewat HTTPS proxy, ATAU terdeteksi domain devtunnels
    //     if (app()->environment('production', 'staging') || $isForwardedHttps || $isDevTunnel) {
            
    //         // Paksa skema URL ke HTTPS agar asset() generate link https://
    //         URL::forceScheme('https');

    //         // Opsional: Jika pengen root URL-nya dinamis ngikutin url tunnel yang lagi aktif
    //         if (isset($_SERVER['HTTP_X_FORWARDED_HOST'])) {
    //             URL::forceRootUrl('https://' . $_SERVER['HTTP_X_FORWARDED_HOST']);
    //         }
    //     }
    // }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn(): ?Password => app()->isProduction()
                ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
                : null,
        );
    }
}
