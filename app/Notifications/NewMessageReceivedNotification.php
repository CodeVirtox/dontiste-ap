<?php

namespace App\Notifications;

use App\Models\Message;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Message $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('New message received')
            ->body(sprintf('%s sent a new message.', $this->message->name))
            ->icon('heroicon-o-chat-bubble-left-right')
            ->info()
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->url(route('filament.admin.resources.messages.edit', $this->message)),
            ])
            ->getDatabaseMessage();
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
