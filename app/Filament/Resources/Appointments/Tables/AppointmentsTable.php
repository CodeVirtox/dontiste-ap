<?php

namespace App\Filament\Resources\Appointments\Tables;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusUpdated;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AppointmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.first_name')
                    ->label('Patient First Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('patient.last_name')
                    ->label('Patient Last Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('patient.phone')
                    ->label('Phone')
                    ->searchable(),
                TextColumn::make('service.name')
                    ->label('Service')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('appointment_at')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                IconColumn::make('is_urgent')
                    ->label('Urgent')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-minus-circle'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => ($state instanceof AppointmentStatus ? $state : AppointmentStatus::from((string) $state))->label())
                    ->color(fn (mixed $state): string => ($state instanceof AppointmentStatus ? $state : AppointmentStatus::from((string) $state))->badgeColor())
                    ->action(function (Appointment $record): void {
                        if (! (auth()->user()?->can('appointments.confirm') ?? false)) {
                            return;
                        }

                        $status = $record->status instanceof AppointmentStatus
                            ? $record->status
                            : AppointmentStatus::from((string) $record->status);

                        $next = $status->nextWorkflowStatus();

                        if (! $next) {
                            return;
                        }

                        $record->moveToNextWorkflowStatus(auth()->id());

                        Notification::make()
                            ->title('Appointment moved to '.$next->label())
                            ->success()
                            ->send();
                    })
                    ->tooltip('Click to move status to next step'),
                TextColumn::make('source')
                    ->badge()
                    ->sortable(),
                TextColumn::make('paid_amount')
                    ->money('USD')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        AppointmentStatus::Pending->value => 'Pending',
                        AppointmentStatus::Confirmed->value => 'Confirmed',
                        AppointmentStatus::Arrived->value => 'Arrived',
                        AppointmentStatus::InProgress->value => 'In Progress',
                        AppointmentStatus::Completed->value => 'Completed',
                        AppointmentStatus::Cancelled->value => 'Cancelled',
                    ]),
                SelectFilter::make('is_urgent')
                    ->options([
                        '1' => 'Urgent only',
                        '0' => 'Non-urgent',
                    ]),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::Pending && (auth()->user()?->can('appointments.confirm') ?? false))
                    ->requiresConfirmation()
                    ->action(function (Appointment $record): void {
                        $record->update([
                            'status' => AppointmentStatus::Confirmed,
                            'confirmed_by_user_id' => auth()->id(),
                            'confirmed_at' => now(),
                            'cancelled_at' => null,
                            'cancellation_reason' => null,
                        ]);

                        if (! empty($record->patient?->email)) {
                            $record->patient->notify(new AppointmentStatusUpdated($record->fresh(['patient', 'service'])));
                        }

                        Notification::make()
                            ->title('Appointment confirmed')
                            ->success()
                            ->send();
                    }),
                Action::make('patient_is_here')
                    ->label('Patient is here')
                    ->icon('heroicon-o-user')
                    ->color('info')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::Confirmed && (auth()->user()?->can('appointments.confirm') ?? false))
                    ->requiresConfirmation()
                    ->action(function (Appointment $record): void {
                        $record->update([
                            'status' => AppointmentStatus::Arrived,
                        ]);

                        Notification::make()
                            ->title('Patient marked as arrived')
                            ->success()
                            ->send();
                    }),
                Action::make('cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Appointment $record): bool => in_array($record->status, [AppointmentStatus::Pending, AppointmentStatus::Confirmed, AppointmentStatus::Arrived, AppointmentStatus::InProgress], true) && (auth()->user()?->can('appointments.confirm') ?? false))
                    ->form([
                        Textarea::make('reason')
                            ->label('Cancellation reason')
                            ->required()
                            ->minLength(5),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $record->update([
                            'status' => AppointmentStatus::Cancelled,
                            'cancelled_at' => now(),
                            'cancellation_reason' => $data['reason'],
                        ]);

                        if (! empty($record->patient?->email)) {
                            $record->patient->notify(new AppointmentStatusUpdated($record->fresh(['patient', 'service'])));
                        }

                        Notification::make()
                            ->title('Appointment cancelled')
                            ->danger()
                            ->send();
                    }),
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('appointments.update') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('appointments.delete') ?? false),
                ]),
            ])
            ->defaultSort('appointment_at');
    }
}
