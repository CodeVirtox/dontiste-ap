<?php

use App\Models\ClinicSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

if (! function_exists('settings')) {
    function settings(): ClinicSetting
    {
        if (! Schema::hasTable('clinic_settings')) {
            return new ClinicSetting();
        }

        return Cache::remember('clinic.settings.current', now()->addHour(), function (): ClinicSetting {
            return ClinicSetting::query()->first() ?? new ClinicSetting();
        });
    }
}
