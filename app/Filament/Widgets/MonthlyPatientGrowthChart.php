<?php

namespace App\Filament\Widgets;

use App\Services\ClinicAnalyticsService;
use Filament\Widgets\ChartWidget;

class MonthlyPatientGrowthChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Patient Growth';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()?->can('patients.view') ?? false;
    }

    protected function getData(): array
    {
        $rows = app(ClinicAnalyticsService::class)->monthlyPatientGrowth();

        return [
            'datasets' => [
                [
                    'label' => 'New Patients',
                    'data' => $rows->pluck('total_patients')->all(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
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
