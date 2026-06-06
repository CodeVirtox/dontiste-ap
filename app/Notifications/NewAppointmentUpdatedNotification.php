<?php

namespace App\Notifications;

use App\Models\Appointment;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAppointmentUpdatedNotification extends Notification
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
            ->title('Appointment updated')
            ->body(sprintf(
                '%s appointment was updated for %s.',
                $this->appointment->patient?->full_name ?? 'A patient',
                optional($this->appointment->appointment_at)->format('Y-m-d H:i')
            ))
            ->icon('heroicon-o-pencil-square')
            ->warning()
            ->actions([
                \Filament\Actions\Action::make('view')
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
