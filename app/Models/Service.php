<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'duration_minutes',
        'price',
        'default_duration_minutes',
        'base_price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service): void {
            if ($service->duration_minutes) {
                $service->default_duration_minutes = $service->duration_minutes;
            }

            if ($service->price !== null) {
                $service->base_price = $service->price;
            }
        });
    }

    public function getResolvedDurationMinutesAttribute(): int
    {
        return (int) ($this->duration_minutes ?: $this->default_duration_minutes ?: 30);
    }

    public function getResolvedPriceAttribute(): float
    {
        return (float) ($this->price ?? $this->base_price ?? 0);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
