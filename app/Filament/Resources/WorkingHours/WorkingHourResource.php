<?php

namespace App\Filament\Resources\WorkingHours;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\WorkingHours\Pages\CreateWorkingHour;
use App\Filament\Resources\WorkingHours\Pages\EditWorkingHour;
use App\Filament\Resources\WorkingHours\Pages\ListWorkingHours;
use App\Filament\Resources\WorkingHours\Schemas\WorkingHourForm;
use App\Filament\Resources\WorkingHours\Tables\WorkingHoursTable;
use App\Models\WorkingHour;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class WorkingHourResource extends BaseResource
{
    protected static ?string $model = WorkingHour::class;

    protected static ?string $permissionPrefix = 'settings';

    protected static ?string $navigationLabel = 'Working Hours';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public static function form(Schema $schema): Schema
    {
        return WorkingHourForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkingHoursTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorkingHours::route('/'),
            'create' => CreateWorkingHour::route('/create'),
            'edit' => EditWorkingHour::route('/{record}/edit'),
        ];
    }
}
