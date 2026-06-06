<?php

namespace App\Filament\Resources\ClinicSettings\Pages;

use App\Filament\Resources\ClinicSettings\ClinicSettingResource;
use Filament\Support\Enums\Width;
use Filament\Resources\Pages\EditRecord;

class EditClinicSetting extends EditRecord
{
    protected static string $resource = ClinicSettingResource::class;

    protected Width | string | null $maxContentWidth = Width::ScreenTwoExtraLarge;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
