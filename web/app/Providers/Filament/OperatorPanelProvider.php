<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\PerKelas;
use App\Filament\Widgets\RingkasanHariIni;
use App\Http\Middleware\PanelAuthenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class OperatorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('operator')
            ->darkMode(false)   // tampilan hanya dirancang untuk tema terang
            ->path('operator')
            ->brandName('PLITA')
            ->brandLogo(fn () => view('filament.merek'))
            ->brandLogoHeight('2.25rem')
            ->favicon(file_exists(public_path('logo.png')) ? asset('logo.png') : asset('favicon.ico'))
            ->topbar(false)
            ->colors([
                'primary' => [
                    50 => '#fef2f2', 100 => '#fee2e2', 200 => '#fdc9ca', 300 => '#f99fa1',
                    400 => '#ee5a5d', 500 => '#d51f22', 600 => '#bb080b', 700 => '#9a0709',
                    800 => '#7f0a0c', 900 => '#690d0f', 950 => '#3a0304',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Operator/Resources'), for: 'App\Filament\Operator\Resources')
            ->discoverPages(in: app_path('Filament/Operator/Pages'), for: 'App\Filament\Operator\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                RingkasanHariIni::class,
                PerKelas::class,
            ])
            ->maxContentWidth(Width::Full)
            ->renderHook(PanelsRenderHook::PAGE_START, fn () => view('filament.pengguna'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.gaya'))
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                PanelAuthenticate::class,
            ]);
    }
}
