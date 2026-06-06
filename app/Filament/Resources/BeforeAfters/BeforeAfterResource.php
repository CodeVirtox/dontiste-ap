<?php

namespace App\Filament\Resources\BeforeAfters;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BeforeAfters\Pages\CreateBeforeAfter;
use App\Filament\Resources\BeforeAfters\Pages\EditBeforeAfter;
use App\Filament\Resources\BeforeAfters\Pages\ListBeforeAfters;
use App\Filament\Resources\BeforeAfters\Schemas\BeforeAfterForm;
use App\Filament\Resources\BeforeAfters\Tables\BeforeAftersTable;
use App\Models\BeforeAfter;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class BeforeAfterResource extends BaseResource
{
    protected static ?string $model = BeforeAfter::class;

    protected static ?string $permissionPrefix = 'before_after';

    protected static ?string $navigationLabel = 'Before & After';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';

    public static function form(Schema $schema): Schema
    {
        return BeforeAfterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BeforeAftersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBeforeAfters::route('/'),
            'create' => CreateBeforeAfter::route('/create'),
            'edit' => EditBeforeAfter::route('/{record}/edit'),
        ];
    }
}
