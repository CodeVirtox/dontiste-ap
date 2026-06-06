<?php

namespace App\Providers\Filament;

use App\Filament\Pages\AppointmentCalendar;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\AlertsOverview;
use App\Filament\Widgets\FinanceOverviewStats;
use App\Filament\Widgets\MonthlyPatientGrowthChart;
use App\Filament\Widgets\PendingAppointmentsOverview;
use App\Filament\Widgets\RevenueVsExpenseChart;
use App\Filament\Widgets\TodaysPlanning;
use App\Filament\Widgets\TopServicesChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->brandName('Hello Sir')
            ->path('admin')
            ->login()
            ->homeUrl(function (): string {
                $user = auth()->user();

                if (! $user) {
                    return route('filament.admin.auth.login');
                }

                if ($user->can('analytics.view')) {
                    return route('filament.admin.pages.dashboard');
                }

                $permissionRouteMap = [
                    'blog.view' => 'filament.admin.resources.blog-posts.index',
                    'appointments.view' => 'filament.admin.resources.appointments.index',
                    'patients.view' => 'filament.admin.resources.patients.index',
                    'messages.view' => 'filament.admin.resources.messages.index',
                    'services.view' => 'filament.admin.resources.services.index',
                    'reviews.view' => 'filament.admin.resources.reviews.index',
                    'finance.view' => 'filament.admin.resources.invoices.index',
                    'availability.view' => 'filament.admin.resources.availability-blocks.index',
                    'settings.manage' => 'filament.admin.resources.clinic-settings.index',
                    'users.view' => 'filament.admin.resources.users.index',
                    'users.manage' => 'filament.admin.resources.users.index',
                ];

                foreach ($permissionRouteMap as $permission => $route) {
                    if ($user->can($permission)) {
                        return route($route);
                    }
                }

                return route('filament.admin.pages.dashboard');
            })
            ->databaseNotifications(isLazy: false)
            ->databaseNotificationsPolling('10s')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                AppointmentCalendar::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                PendingAppointmentsOverview::class,
                TodaysPlanning::class,
                AlertsOverview::class,
                TopServicesChart::class,
                MonthlyPatientGrowthChart::class,
                RevenueVsExpenseChart::class,
                FinanceOverviewStats::class,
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
