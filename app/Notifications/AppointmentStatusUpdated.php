<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        protected Appointment $appointment
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->appointment->status->label();
        $patientName = $this->appointment->patient?->full_name ?? 'Patient';

        return (new MailMessage)
            ->subject("Appointment {$status}")
            ->greeting("Hello {$patientName},")
            ->line("Your dental appointment status is now: {$status}.")
            ->line('Date: '.$this->appointment->appointment_at?->format('Y-m-d H:i'))
            ->line('Service: '.($this->appointment->service?->name ?? 'General consultation'))
            ->line('If you need to update your appointment, please contact the clinic.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->appointment->status->value,
        ];
    }
}
