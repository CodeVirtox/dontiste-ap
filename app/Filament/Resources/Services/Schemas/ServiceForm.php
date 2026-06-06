<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('duration_minutes')
                    ->numeric()
                    ->default(30)
                    ->required()
                    ->minValue(10)
                    ->maxValue(300),
                TextInput::make('price')->numeric()->prefix('$')->minValue(0),
                Toggle::make('is_active')->default(true)->required(),
                Textarea::make('description')->columnSpanFull(),
            ]);
    }
}
