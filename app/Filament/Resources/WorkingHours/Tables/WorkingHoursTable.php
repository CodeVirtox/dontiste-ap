<?php

namespace App\Filament\Resources\WorkingHours\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkingHoursTable
{
    public static function configure(Table $table): Table
    {
        $dayLabels = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        return $table
            ->columns([
                TextColumn::make('day_of_week')
                    ->formatStateUsing(fn (int $state): string => $dayLabels[$state] ?? (string) $state)
                    ->sortable(),
                TextColumn::make('open_time'),
                TextColumn::make('close_time'),
                IconColumn::make('is_closed')->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('settings.manage') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('settings.manage') ?? false),
                ]),
            ]);
    }
}
