<?php

namespace App\Filament\Resources\Appointments\Schemas;

use App\Enums\AppointmentStatus;
use App\Models\Patient;
use App\Models\Service;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('patient_id')
                    ->label('Patient')
                    ->relationship('patient', 'first_name')
                    ->searchable()
                    ->preload()
                ->createOptionForm([
                    TextInput::make('first_name')
                        ->required(),
                    TextInput::make('last_name')
                        ->required(),
                    TextInput::make('phone')
                        ->required(),
                ])
                    ->getSearchResultsUsing(fn (string $search): array => Patient::query()
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->limit(25)
                        ->get()
                        ->mapWithKeys(fn (Patient $patient): array => [$patient->id => $patient->full_name.' - '.$patient->phone])
                        ->toArray())
                    ->getOptionLabelFromRecordUsing(fn (Patient $record): string => $record->full_name.' - '.$record->phone)
                    ->required(),
                Select::make('service_id')
                    ->label('Service')
                    ->options(fn (): array => Service::query()->where('is_active', true)->pluck('name', 'id')->all())
                    ->searchable()
                    ->preload()
                    ->live()
                ->afterStateUpdated(function ($set, $state) {
                    if (!$state) return;

                    $service = Service::find($state);

                    if (!$service) return;

                    $set('duration_minutes', $service->resolved_duration_minutes);
                })
                    ->required(),
                Select::make('status')
                    ->options(collect(AppointmentStatus::cases())->mapWithKeys(
                        fn (AppointmentStatus $status): array => [$status->value => $status->label()]
                    ))
                    ->default(AppointmentStatus::Pending->value)
                    ->required(),
                Toggle::make('is_urgent')
                    ->label('Urgent')
                    ->default(false),
                DateTimePicker::make('appointment_at')
                    ->seconds(false)
                    ->native(false)
                    ->required(),
                TextInput::make('duration_minutes')
                    ->numeric()
                    ->default(30)
                    ->minValue(15)
                    ->maxValue(240)
                    ->required(),
                TextInput::make('source')
                    ->default('website')
                    ->maxLength(30)
                    ->required(),
                TextInput::make('paid_amount')
                    ->numeric()
                    ->prefix('$')
                    ->default(0)
                    ->minValue(0)
                    ->dehydrateStateUsing(fn ($state): float => is_numeric($state) ? (float) $state : 0.0),
                Textarea::make('message')->columnSpanFull(),
                Textarea::make('internal_notes')->columnSpanFull(),
            ]);
    }
}
