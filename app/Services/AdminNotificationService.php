<?php

namespace App\Services;

use App\Notifications\NewAppointmentBookedNotification;
use App\Notifications\NewAppointmentSubmitted;
use App\Notifications\NewAppointmentUpdatedNotification;
use App\Notifications\NewMessageReceivedNotification;
use App\Notifications\NewReviewPendingApprovalNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\Notification;

class AdminNotificationService
{
    public function notifyAdmins(Notification $notification): void
    {
        $requiredPermission = $this->requiredPermissionFor($notification);
        $users = $this->usersWithPermission($requiredPermission);

        $users
            ->unique('id')
            ->each(fn (User $user) => $user->notify($notification));
    }

    /**
     * @return Collection<int, User>
     */
    private function usersWithPermission(string $permission): Collection
    {
        return User::permission($permission)
            ->distinct()
            ->get();
    }

    private function requiredPermissionFor(Notification $notification): string
    {
        return match (true) {
            $notification instanceof NewMessageReceivedNotification => 'messages.view',
            $notification instanceof NewReviewPendingApprovalNotification => 'reviews.view',
            $notification instanceof NewAppointmentBookedNotification,
            $notification instanceof NewAppointmentUpdatedNotification,
            $notification instanceof NewAppointmentSubmitted => 'appointments.view',
            default => 'settings.manage',
        };
    }
}
