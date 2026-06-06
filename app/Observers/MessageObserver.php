<?php

namespace App\Observers;

use App\Models\Message;
use App\Notifications\NewMessageReceivedNotification;
use App\Services\AdminNotificationService;

class MessageObserver
{
    public function created(Message $message): void
    {
        app(AdminNotificationService::class)->notifyAdmins(
            new NewMessageReceivedNotification($message)
        );
    }
}
