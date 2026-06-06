<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ClinicSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinic_name',
        'site_name',
        'site_logo',
        'email',
        'phone',
        'address',
        'facebook_url',
        'instagram_url',
        'whatsapp_number',
        'short_address',
        'hero_badge',
        'hero_title',
        'hero_description',
        'hero_background_image',
        'show_review_form',
        'show_quick_contact',
        'show_before_after',
        'enable_review_submission',
        'enable_quick_contact',
        'email_notifications_enabled',
        'whatsapp_notifications_enabled',
    ];

    protected function casts(): array
    {
        return [
            'email_notifications_enabled' => 'boolean',
            'whatsapp_notifications_enabled' => 'boolean',
            'show_review_form' => 'boolean',
            'show_quick_contact' => 'boolean',
            'show_before_after' => 'boolean',
            'enable_review_submission' => 'boolean',
            'enable_quick_contact' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('clinic.settings.current'));
        static::deleted(fn () => Cache::forget('clinic.settings.current'));
    }
}
