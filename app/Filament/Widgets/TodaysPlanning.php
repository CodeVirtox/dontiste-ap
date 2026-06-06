<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TodaysPlanning extends TableWidget
{
    protected static ?string $heading = "Today's Planning";

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('appointments.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Appointment::query()->with(['patient', 'service'])->today()->orderBy('appointment_at'))
            ->columns([
                TextColumn::make('appointment_at')->label('Time')->dateTime('H:i'),
                TextColumn::make('patient.full_name')->label('Patient'),
                TextColumn::make('service.name')->label('Service'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => ($state instanceof AppointmentStatus ? $state : AppointmentStatus::from((string) $state))->label())
                    ->color(fn (mixed $state): string => ($state instanceof AppointmentStatus ? $state : AppointmentStatus::from((string) $state))->badgeColor()),
                TextColumn::make('is_urgent')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Urgent' : 'Normal'),
            ]);
    }
}
