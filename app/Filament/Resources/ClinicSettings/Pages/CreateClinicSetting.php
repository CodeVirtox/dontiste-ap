<?php

namespace App\Filament\Resources\ClinicSettings\Pages;

use App\Filament\Resources\ClinicSettings\ClinicSettingResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width;

class CreateClinicSetting extends CreateRecord
{
    protected static string $resource = ClinicSettingResource::class;

    protected Width | string | null $maxContentWidth = Width::ScreenTwoExtraLarge;
}
