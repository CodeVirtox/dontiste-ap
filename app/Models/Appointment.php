<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'service_id',
        'confirmed_by_user_id',
        'source',
        'status',
        'is_urgent',
        'appointment_at',
        'duration_minutes',
        'paid_amount',
        'message',
        'internal_notes',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'appointment_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'status' => AppointmentStatus::class,
            'is_urgent' => 'boolean',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by_user_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AppointmentStatus::Pending->value);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('appointment_at', now());
    }

    public function getBalanceAttribute(): float
    {
        $serviceAmount = (float) ($this->service?->resolved_price ?? 0);

        return max($serviceAmount - (float) ($this->paid_amount ?? 0), 0);
    }

    public function moveToNextWorkflowStatus(?int $confirmedByUserId = null): bool
    {
        $status = $this->status instanceof AppointmentStatus
            ? $this->status
            : AppointmentStatus::from((string) $this->status);

        $next = $status->nextWorkflowStatus();

        if (! $next) {
            return false;
        }

        $this->status = $next;

        if ($next === AppointmentStatus::Confirmed) {
            $this->confirmed_by_user_id = $confirmedByUserId;
            $this->confirmed_at = now();
        }

        if ($next === AppointmentStatus::Completed) {
            $this->cancelled_at = null;
            $this->cancellation_reason = null;
        }

        return $this->save();
    }
}
