<?php

namespace App\Filament\Resources\ClinicSettings\Pages;

use App\Filament\Resources\ClinicSettings\ClinicSettingResource;
use App\Models\ClinicSetting;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClinicSettings extends ListRecords
{
    protected static string $resource = ClinicSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => ClinicSetting::query()->count() === 0 && (auth()->user()?->can('settings.manage') ?? false)),
        ];
    }
}
