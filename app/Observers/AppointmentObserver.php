<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Notifications\NewAppointmentBookedNotification;
use App\Notifications\NewAppointmentUpdatedNotification;
use App\Services\AdminNotificationService;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        app(AdminNotificationService::class)->notifyAdmins(
            new NewAppointmentBookedNotification($appointment->loadMissing(['patient', 'service']))
        );
    }

    public function updated(Appointment $appointment): void
    {
        if (! $appointment->wasChanged([
            'patient_id',
            'service_id',
            'status',
            'is_urgent',
            'appointment_at',
            'duration_minutes',
            'paid_amount',
            'confirmed_by_user_id',
        ])) {
            return;
        }

        app(AdminNotificationService::class)->notifyAdmins(
            new NewAppointmentUpdatedNotification($appointment->loadMissing(['patient', 'service']))
        );
    }
}
