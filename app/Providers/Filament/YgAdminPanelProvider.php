<?php

namespace App\Providers\Filament;

use App\Filament\Pages\ExportTickets;
use App\Filament\Pages\LocationGroupingPage;
use App\Filament\Pages\MainDashboard;
use App\Filament\Pages\SearchAnalytics;
use App\Filament\Pages\TicketExport;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TicketsChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Vite;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class YgAdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('yg-admin')
            ->path('yg-admin')
            ->brandLogo(Vite::asset('resources/img/logo.svg'))
            ->brandLogoHeight("50px")
            ->brandName('Билет ЮГ')
            ->login()
            ->colors([
                'primary' => Color::Sky,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            // ->styles([
            //     Vite::asset('resources/css/filament.css'),
            // ])
            // ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                MainDashboard::class,
                // Pages\Dashboard::class,
                \App\Filament\Pages\EditSettings::class,
                // ExportTickets::class,
                TicketExport::class,
                LocationGroupingPage::class,
                SearchAnalytics::class,
            ])
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widgets\AccountWidget::class,
                StatsOverview::class,
                TicketsChart::class,
                // Widgets\FilamentInfoWidget::class,
            ])
            ->plugins([
                \Statikbe\FilamentTranslationManager\FilamentChainedTranslationManagerPlugin::make(),
                // \TomatoPHP\FilamentUsers\FilamentUsersPlugin::make(),
                // \Visualbuilder\EmailTemplates\EmailTemplatesPlugin::make(),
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
