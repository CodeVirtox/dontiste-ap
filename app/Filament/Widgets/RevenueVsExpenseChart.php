<?php

namespace App\Filament\Widgets;

use App\Services\ClinicAnalyticsService;
use Filament\Widgets\ChartWidget;

class RevenueVsExpenseChart extends ChartWidget
{
    protected ?string $heading = 'Revenue vs Expenses (Monthly)';

    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return auth()->user()?->can('finance.view') ?? false;
    }

    protected function getData(): array
    {
        $analytics = app(ClinicAnalyticsService::class);
        $rows = $analytics->monthlyRevenueVsExpenses(12);

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $rows->pluck('revenue')->all(),
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.15)',
                    'fill' => true,
                ],
                [
                    'label' => 'Expenses',
                    'data' => $rows->pluck('expenses')->all(),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.08)',
                    'fill' => true,
                ],
            ],
            'labels' => $rows->pluck('month')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
