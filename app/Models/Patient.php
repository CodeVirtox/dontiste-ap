<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Patient extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'medical_notes',
        'doctor_notes',
        'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'last_contacted_at' => 'datetime',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->appointments()->sum('paid_amount');
    }

    public function getRemainingBalanceAttribute(): float
    {
        $serviceTotal = (float) $this->appointments()
            ->join('services', 'services.id', '=', 'appointments.service_id')
            ->selectRaw('COALESCE(SUM(COALESCE(services.price, services.base_price, 0)), 0) as total_service_amount')
            ->value('total_service_amount');

        return max($serviceTotal - $this->total_paid, 0);
    }

    public function getWhatsappPhoneAttribute(): string
    {
        $normalized = preg_replace('/[^0-9+]/', '', (string) $this->phone) ?: '';

        if (str_starts_with($normalized, '+')) {
            return ltrim($normalized, '+');
        }

        if (str_starts_with($normalized, '00')) {
            return substr($normalized, 2);
        }

        if (str_starts_with($normalized, '0')) {
            return '212'.ltrim($normalized, '0');
        }

        return $normalized;
    }

    public function whatsappUrl(?string $message = null): string
    {
        $defaultMessage = 'Hello, this is your dental clinic. We are contacting you regarding your appointment.';

        return 'https://wa.me/'.$this->whatsapp_phone.'?text='.urlencode($message ?: $defaultMessage);
    }
}
