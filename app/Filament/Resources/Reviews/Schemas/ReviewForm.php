<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Models\Patient;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('patient_id')
                    ->relationship('patient', 'first_name')
                    ->getSearchResultsUsing(fn (string $search): array => Patient::query()
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->limit(25)
                        ->get()
                        ->mapWithKeys(fn (Patient $patient): array => [$patient->id => $patient->full_name])
                        ->toArray())
                    ->getOptionLabelFromRecordUsing(fn (Patient $record): string => $record->full_name)
                    ->searchable(),
                TextInput::make('patient_name')->required()->maxLength(150),
                TextInput::make('rating')->numeric()->required()->minValue(1)->maxValue(5),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'hidden' => 'Hidden',
                    ])
                    ->default('pending')
                    ->required(),
                Textarea::make('content')->required()->columnSpanFull(),
            ]);
    }
}
