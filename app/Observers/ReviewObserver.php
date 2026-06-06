<?php

namespace App\Observers;

use App\Models\Review;
use App\Notifications\NewReviewPendingApprovalNotification;
use App\Services\AdminNotificationService;

class ReviewObserver
{
    public function created(Review $review): void
    {
        if ($review->status !== 'pending') {
            return;
        }

        app(AdminNotificationService::class)->notifyAdmins(
            new NewReviewPendingApprovalNotification($review)
        );
    }
}
