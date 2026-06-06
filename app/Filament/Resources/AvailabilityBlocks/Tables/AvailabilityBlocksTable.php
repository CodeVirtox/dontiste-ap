<?php

namespace App\Filament\Resources\AvailabilityBlocks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AvailabilityBlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('starts_at')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('ends_at')->dateTime('Y-m-d H:i')->sortable(),
                IconColumn::make('is_full_day')->boolean(),
                TextColumn::make('reason')->searchable()->limit(40),
                TextColumn::make('createdBy.name')->label('Created By')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('availability.update') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('availability.delete') ?? false),
                ]),
            ])
            ->defaultSort('starts_at', 'desc');
    }
}
