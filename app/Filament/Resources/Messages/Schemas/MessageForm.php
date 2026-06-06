<?php

namespace App\Filament\Resources\Messages\Schemas;

use App\Models\Message;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('email')->email()->required()->maxLength(150),
                TextInput::make('subject')->maxLength(120),
                TextInput::make('phone')->tel()->maxLength(30),
                Select::make('status')
                    ->options([
                        Message::STATUS_UNREAD => 'Unread',
                        Message::STATUS_READ => 'Read',
                        Message::STATUS_REPLIED => 'Replied',
                    ])
                    ->default(Message::STATUS_UNREAD)
                    ->required(),
                Textarea::make('message')->required()->columnSpanFull(),
            ]);
    }
}
