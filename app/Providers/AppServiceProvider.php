<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Message;
use App\Models\Review;
use App\Observers\AppointmentObserver;
use App\Observers\MessageObserver;
use App\Observers\ReviewObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Appointment::observe(AppointmentObserver::class);
        Message::observe(MessageObserver::class);
        Review::observe(ReviewObserver::class);
    }
}
