<?php

namespace App\Filament\Widgets;

use App\Services\ClinicAnalyticsService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingAppointmentsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '15s';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->canAny([
            'appointments.view',
            'finance.view',
        ]);
    }

    protected function getStats(): array
    {
        $user = auth()->user();

        if (! $user) {
            return [];
        }

        $analytics = app(ClinicAnalyticsService::class);
        $stats = [];

        if ($user->can('appointments.view')) {
            $stats[] = Stat::make('Appointments Today', \App\Models\Appointment::query()->today()->count())
                ->color('info');
        }

        if ($user->can('finance.view')) {
            $stats[] = Stat::make('Revenue Today', '$'.number_format($analytics->dailyRevenue(), 2))
                ->color('success');
            $stats[] = Stat::make('Revenue This Month', '$'.number_format($analytics->monthlyRevenue(), 2))
                ->color('primary');
        }

        return $stats;
    }
}
