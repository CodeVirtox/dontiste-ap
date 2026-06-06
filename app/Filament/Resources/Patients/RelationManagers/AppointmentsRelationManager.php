<?php

namespace App\Filament\Resources\Patients\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'Appointment History';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('appointment_at')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('service.name')->label('Service'),
                TextColumn::make('status')->badge(),
                TextColumn::make('paid_amount')->money('USD'),
                TextColumn::make('duration_minutes')->label('Duration'),
            ]);
    }
}
