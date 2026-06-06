<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\AvailabilityBlock;
use App\Models\WorkingHour;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class AppointmentSlotService
{
    /**
     * @return list<string>
     */
    public function getAvailableSlots(CarbonInterface $date, int $serviceDuration): array
    {
        $day = Carbon::parse($date)->startOfDay();

        if ($day->isPast()) {
            return [];
        }

        $workingHour = WorkingHour::query()
            ->where('day_of_week', $day->dayOfWeek)
            ->first();

        if (! $workingHour || $workingHour->is_closed || ! $workingHour->open_time || ! $workingHour->close_time) {
            return [];
        }

        $openAt = Carbon::parse($day->toDateString().' '.$workingHour->open_time);
        $closeAt = Carbon::parse($day->toDateString().' '.$workingHour->close_time);

        if ($closeAt->lessThanOrEqualTo($openAt)) {
            return [];
        }

        $appointments = Appointment::query()
            ->whereDate('appointment_at', $day->toDateString())
            ->whereIn('status', [
                AppointmentStatus::Confirmed->value,
                AppointmentStatus::Arrived->value,
                AppointmentStatus::InProgress->value,
            ])
            ->get(['appointment_at', 'duration_minutes']);

        $blocks = AvailabilityBlock::query()
            ->where(function ($query) use ($day): void {
                $query
                    ->whereDate('starts_at', '<=', $day->toDateString())
                    ->whereDate('ends_at', '>=', $day->toDateString())
                    ->orWhereDate('starts_at', $day->toDateString());
            })
            ->get(['starts_at', 'ends_at', 'is_full_day']);

        if ($blocks->contains(fn (AvailabilityBlock $block): bool => $block->is_full_day && $day->between($block->starts_at?->startOfDay(), $block->ends_at?->endOfDay() ?? $block->starts_at?->endOfDay()))) {
            return [];
        }

        $slots = [];
        $cursor = $openAt->copy();

        while ($cursor->copy()->addMinutes($serviceDuration)->lessThanOrEqualTo($closeAt)) {
            $slotEnd = $cursor->copy()->addMinutes($serviceDuration);

            if ($cursor->isPast()) {
                $cursor->addMinutes(15);
                continue;
            }

            if ($this->overlapsAppointments($cursor, $slotEnd, $appointments) || $this->overlapsBlocks($cursor, $slotEnd, $blocks, $day)) {
                $cursor->addMinutes(15);
                continue;
            }

            $slots[] = $cursor->format('H:i');
            $cursor->addMinutes(15);
        }

        return $slots;
    }

    public function isDateBlocked(CarbonInterface $date): bool
    {
        $day = Carbon::parse($date)->startOfDay();

        return AvailabilityBlock::query()
            ->where(function ($query) use ($day): void {
                $query
                    ->whereDate('starts_at', '<=', $day->toDateString())
                    ->whereDate('ends_at', '>=', $day->toDateString())
                    ->orWhereDate('starts_at', $day->toDateString());
            })
            ->where('is_full_day', true)
            ->exists();
    }

    private function overlapsAppointments(CarbonInterface $start, CarbonInterface $end, Collection $appointments): bool
    {
        return $appointments->contains(function (Appointment $appointment) use ($start, $end): bool {
            $appointmentStart = Carbon::parse($appointment->appointment_at);
            $appointmentEnd = $appointmentStart->copy()->addMinutes((int) $appointment->duration_minutes);

            return $start->lt($appointmentEnd) && $end->gt($appointmentStart);
        });
    }

    private function overlapsBlocks(CarbonInterface $start, CarbonInterface $end, Collection $blocks, CarbonInterface $day): bool
    {
        return $blocks->contains(function (AvailabilityBlock $block) use ($start, $end, $day): bool {
            if ($block->is_full_day) {
                return false;
            }

            $blockStart = Carbon::parse($block->starts_at);
            $blockEnd = $block->ends_at ? Carbon::parse($block->ends_at) : $blockStart->copy()->endOfDay();

            if ($blockStart->toDateString() !== $day->toDateString() && $blockEnd->toDateString() !== $day->toDateString()) {
                return false;
            }

            return $start->lt($blockEnd) && $end->gt($blockStart);
        });
    }
}
