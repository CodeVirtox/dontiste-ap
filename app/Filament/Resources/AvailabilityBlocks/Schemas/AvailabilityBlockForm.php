<?php

namespace App\Filament\Resources\AvailabilityBlocks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AvailabilityBlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('starts_at')
                    ->seconds(false)
                    ->native(false)
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->seconds(false)
                    ->native(false)
                    ->required()
                    ->after('starts_at'),
                Toggle::make('is_full_day')->default(false),
                TextInput::make('reason')->maxLength(120),
                Textarea::make('notes')->columnSpanFull(),
            ]);
    }
}
