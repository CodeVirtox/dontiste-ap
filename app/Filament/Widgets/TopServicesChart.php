<?php

namespace App\Filament\Widgets;

use App\Services\ClinicAnalyticsService;
use Filament\Widgets\ChartWidget;

class TopServicesChart extends ChartWidget
{
    protected ?string $heading = 'Top Requested Services';

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->canAny([
            'services.view',
            'appointments.view',
        ]);
    }

    protected function getData(): array
    {
        $rows = app(ClinicAnalyticsService::class)->topServices();

        return [
            'datasets' => [
                [
                    'label' => 'Requests',
                    'data' => $rows->pluck('total_requests')->all(),
                    'backgroundColor' => '#0ea5e9',
                ],
            ],
            'labels' => $rows->pluck('service_name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
