<?php

namespace App\Notifications;

use App\Models\Review;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewPendingApprovalNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Review $review
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('New review pending approval')
            ->body(sprintf('%s submitted a review.', $this->review->patient_name))
            ->icon('heroicon-o-star')
            ->warning()
            ->actions([
                Action::make('view')
                    ->label('View')
                    ->url(route('filament.admin.resources.reviews.edit', $this->review)),
            ])
            ->getDatabaseMessage();
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
