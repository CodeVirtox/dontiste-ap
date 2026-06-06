<?php

namespace App\Filament\Resources\Patients\Tables;

use App\Models\Patient;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PatientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')->searchable()->sortable(),
                TextColumn::make('last_name')->searchable()->sortable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('total_paid')->money('USD')->label('Total Paid'),
                TextColumn::make('remaining_balance')->money('USD')->label('Remaining'),
                TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Appointments')
                    ->sortable(),
                TextColumn::make('created_at')->date('Y-m-d')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->url(fn (Patient $record): string => $record->whatsappUrl(), shouldOpenInNewTab: true),
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('patients.update') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('patients.delete') ?? false),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
