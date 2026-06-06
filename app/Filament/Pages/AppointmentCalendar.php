<?php

namespace App\Filament\Pages;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\AvailabilityBlock;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AppointmentCalendar extends Page
{
    protected static ?string $title = 'Appointment Calendar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.appointment-calendar';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('appointments.view') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getViewData(): array
    {
        $appointments = Appointment::query()
            ->with(['patient', 'service'])
            ->get()
            ->map(function (Appointment $appointment): array {
                $status = $appointment->status instanceof AppointmentStatus
                    ? $appointment->status
                    : AppointmentStatus::from((string) $appointment->status);

                return [
                    'id' => 'appointment-'.$appointment->id,
                    'title' => sprintf(
                        '%s %s (%s)',
                        $appointment->patient?->full_name ?? 'Unknown Patient',
                        $appointment->service?->name ?? 'General consultation',
                        $status->label()
                    ),
                    'start' => $appointment->appointment_at?->toIso8601String(),
                    'end' => $appointment->appointment_at?->copy()->addMinutes($appointment->duration_minutes)->toIso8601String(),
                    'color' => $status->color(),
                    'url' => route('filament.admin.resources.appointments.edit', $appointment),
                    'extendedProps' => [
                        'kind' => 'appointment',
                        'appointment_id' => $appointment->id,
                        'status' => $status->value,
                        'is_urgent' => (bool) $appointment->is_urgent,
                    ],
                ];
            });

        $blocks = AvailabilityBlock::query()->get()->map(fn (AvailabilityBlock $block): array => [
            'id' => 'block-'.$block->id,
            'title' => 'Blocked: '.($block->reason ?: 'Unavailable'),
            'start' => $block->starts_at?->toIso8601String(),
            'end' => $block->ends_at?->toIso8601String(),
            'color' => '#6b7280',
            'display' => 'block',
            'extendedProps' => [
                'kind' => 'block',
            ],
        ]);

        return [
            'calendarEvents' => $appointments->merge($blocks)->values()->all(),
        ];
    }

    public function rescheduleAppointment(int $appointmentId, string $start): void
    {
        $appointment = Appointment::query()->findOrFail($appointmentId);
        $appointment->appointment_at = $start;
        $appointment->save();
    }
}
