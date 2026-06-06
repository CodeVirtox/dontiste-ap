<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\Review;
use App\Services\ClinicAnalyticsService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AlertsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->canAny([
            'appointments.view',
            'availability.view',
            'messages.view',
            'reviews.view',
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

        if ($user->canAny(['appointments.view', 'availability.view'])) {
            $stats[] = Stat::make('Alerts', $analytics->pendingAlertsCount())->color('danger');
        }

        if ($user->can('messages.view')) {
            $stats[] = Stat::make('Unread Messages', Message::query()->unread()->count())->color('warning');
        }

        if ($user->can('reviews.view')) {
            $stats[] = Stat::make('Hidden Reviews', Review::query()->where('status', 'hidden')->count())->color('gray');
        }

        return $stats;
    }
}
