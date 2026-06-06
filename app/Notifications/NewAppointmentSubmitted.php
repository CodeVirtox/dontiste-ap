<?php

namespace App\Notifications;

use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAppointmentSubmitted extends Notification
{
    use Queueable;

    public function __construct(
        protected Appointment $appointment
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('New appointment request')
            ->body(sprintf(
                '%s requested %s on %s',
                $this->appointment->patient?->full_name ?? 'Patient',
                $this->appointment->service?->name ?? 'Service',
                $this->appointment->appointment_at?->format('Y-m-d H:i')
            ))
            ->icon('heroicon-o-calendar-days')
            ->info()
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->url(route('filament.admin.resources.appointments.edit', $this->appointment)),
            ])
            ->getDatabaseMessage();
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
