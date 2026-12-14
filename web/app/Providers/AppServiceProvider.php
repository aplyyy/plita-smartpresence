<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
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
        // Wi-Fi sekolah dipakai bersama, jadi batas percobaan dihitung per username.
        // Batas per alamat IP dibuat longgar supaya satu kelas bisa login bersamaan.
        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(5)->by('akun|' . mb_strtolower((string) $request->input('username')) . '|' . $request->ip()),
            Limit::perMinute(120)->by('ip|' . $request->ip()),
        ]);
    }
}
