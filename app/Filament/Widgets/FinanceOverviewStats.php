<?php

namespace App\Filament\Widgets;

use App\Services\ClinicAnalyticsService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceOverviewStats extends StatsOverviewWidget
{
    protected static ?int $sort = 5;

    protected function getStats(): array
    {
        $analytics = app(ClinicAnalyticsService::class);

        return [
            Stat::make('Total Revenue', '$'.number_format($analytics->totalRevenueOverall(), 2))
                ->color('success'),
            Stat::make('Total Expenses', '$'.number_format($analytics->totalExpensesOverall(), 2))
                ->color('danger'),
            Stat::make('Today Revenue', '$'.number_format($analytics->dailyRevenue(), 2))
                ->color('info'),
            Stat::make('This Month Profit', '$'.number_format($analytics->monthlyProfit(), 2))
                ->color($analytics->monthlyProfit() >= 0 ? 'success' : 'danger'),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }
}
