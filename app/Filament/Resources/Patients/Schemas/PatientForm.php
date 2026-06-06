<?php

namespace App\Filament\Resources\Patients\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')->required()->maxLength(80),
                TextInput::make('last_name')->required()->maxLength(80),
                TextInput::make('phone')->tel()->required()->maxLength(30),
                TextInput::make('email')->email()->maxLength(120),
                DatePicker::make('date_of_birth'),
                Select::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),
                Textarea::make('address')->columnSpanFull(),
                Textarea::make('medical_notes')->columnSpanFull(),
                Textarea::make('doctor_notes')->columnSpanFull(),
            ]);
    }
}
