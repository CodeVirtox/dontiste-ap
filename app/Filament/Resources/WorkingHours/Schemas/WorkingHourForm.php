<?php

namespace App\Filament\Resources\WorkingHours\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkingHourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day_of_week')
                    ->options([
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ])
                    ->required(),
                TextInput::make('open_time')
                    ->label('Open (HH:MM)')
                    ->placeholder('09:00'),
                TextInput::make('close_time')
                    ->label('Close (HH:MM)')
                    ->placeholder('18:00'),
                Toggle::make('is_closed')->default(false),
            ]);
    }
}
