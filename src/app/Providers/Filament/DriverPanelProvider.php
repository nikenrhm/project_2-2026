<?php

namespace App\Providers\Filament;

use App\Filament\Driver\Pages\Dashboard;
use App\Filament\Driver\Pages\TowingTasks;
use App\Filament\Driver\Pages\TowingHistory;

use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class DriverPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('driver')
            ->path('driver')
            ->login()
            ->passwordReset()

            ->brandName('Dream Culture | Driver')

            ->defaultThemeMode(ThemeMode::Light)
            ->font('Montserrat')

            ->colors([
                'primary' => Color::Green,
            ])

            ->maxContentWidth(MaxWidth::SevenExtraLarge)
            ->sidebarCollapsibleOnDesktop()

            ->pages([
                Dashboard::class,
                TowingTasks::class,
                TowingHistory::class,
            ])

            ->discoverResources(
                in: app_path('Filament/Driver/Resources'),
                for: 'App\\Filament\\Driver\\Resources'
            )

            ->discoverWidgets(
                in: app_path('Filament/Driver/Widgets'),
                for: 'App\\Filament\\Driver\\Widgets'
            )

            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Driver Management'),
            ])

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
