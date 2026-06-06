<?php

namespace App\Filament\Resources\Reviews\Tables;

use App\Models\Review;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient_name')->searchable()->sortable(),
                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn (int $state): string => str_repeat('*', $state)),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'hidden' => 'Hidden',
                    ]),
            ])
            ->recordActions([
                Action::make('approve')
                    ->color('success')
                    ->visible(fn (Review $record): bool => $record->status !== 'approved' && (auth()->user()?->can('reviews.update') ?? false))
                    ->action(fn (Review $record) => $record->update(['status' => 'approved', 'approved_at' => now()])),
                Action::make('hide')
                    ->color('gray')
                    ->visible(fn (Review $record): bool => $record->status !== 'hidden' && (auth()->user()?->can('reviews.update') ?? false))
                    ->action(fn (Review $record) => $record->update(['status' => 'hidden', 'approved_at' => null])),
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('reviews.update') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('reviews.delete') ?? false),
                ]),
            ]);
    }
}
