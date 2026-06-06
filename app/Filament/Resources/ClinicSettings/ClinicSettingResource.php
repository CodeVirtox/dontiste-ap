<?php

namespace App\Filament\Resources\ClinicSettings;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ClinicSettings\Pages\CreateClinicSetting;
use App\Filament\Resources\ClinicSettings\Pages\EditClinicSetting;
use App\Filament\Resources\ClinicSettings\Pages\ListClinicSettings;
use App\Filament\Resources\ClinicSettings\Schemas\ClinicSettingForm;
use App\Filament\Resources\ClinicSettings\Tables\ClinicSettingsTable;
use App\Models\ClinicSetting;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ClinicSettingResource extends BaseResource
{
    protected static ?string $model = ClinicSetting::class;

    protected static ?string $permissionPrefix = 'settings';

    protected static ?string $navigationLabel = 'Clinic Profile';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return ClinicSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClinicSettingsTable::configure($table);
    }

    public static function canDelete(mixed $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClinicSettings::route('/'),
            'create' => CreateClinicSetting::route('/create'),
            'edit' => EditClinicSetting::route('/{record}/edit'),
        ];
    }
}
