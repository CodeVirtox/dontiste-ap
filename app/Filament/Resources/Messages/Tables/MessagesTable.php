<?php

namespace App\Filament\Resources\Messages\Tables;

use App\Models\Message;
use App\Models\MessageStatusLog;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('subject')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('message')->limit(60),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        Message::LEGACY_STATUS_NEW, Message::STATUS_UNREAD => 'danger',
                        Message::STATUS_READ => 'info',
                        Message::STATUS_REPLIED => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => $state === Message::LEGACY_STATUS_NEW ? Message::STATUS_UNREAD : $state),
                TextColumn::make('created_at')->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Unread')
                    ->options([
                        'unread' => 'Unread only',
                        'read' => 'Read',
                        'replied' => 'Replied',
                    ])
                    ->query(function ($query, array $data) {
                        $value = $data['value'] ?? null;

                        if ($value === 'unread') {
                            return $query->unread();
                        }

                        if ($value === Message::STATUS_READ) {
                            return $query->where('status', Message::STATUS_READ);
                        }

                        if ($value === Message::STATUS_REPLIED) {
                            return $query->where('status', Message::STATUS_REPLIED);
                        }

                        return $query;
                    }),
            ])
            ->recordActions([
                Action::make('mark_read')
                    ->label('Mark Read')
                    ->color('info')
                    ->visible(fn (Message $record): bool => $record->isUnread() && (auth()->user()?->can('messages.update') ?? false))
                    ->action(function (Message $record): void {
                        $record->update(['status' => Message::STATUS_READ]);

                        Notification::make()->title('Message marked as read')->success()->send();
                    }),
                Action::make('mark_replied')
                    ->label('Mark Replied')
                    ->color('success')
                    ->visible(fn (Message $record): bool => $record->status !== Message::STATUS_REPLIED && (auth()->user()?->can('messages.update') ?? false))
                    ->action(function (Message $record): void {
                        $record->update(['status' => Message::STATUS_REPLIED, 'replied_at' => now()]);

                        MessageStatusLog::create([
                            'message_id' => $record->id,
                            'channel' => 'whatsapp',
                            'status' => Message::STATUS_REPLIED,
                            'payload' => ['auto_log' => true],
                        ]);

                        Notification::make()->title('Reply status updated and logged')->success()->send();
                    }),
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('messages.update') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('messages.delete') ?? false),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
