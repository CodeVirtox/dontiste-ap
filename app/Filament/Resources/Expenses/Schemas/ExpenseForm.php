<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(120),
                TextInput::make('amount')->numeric()->required()->prefix('$'),
                TextInput::make('category')->required()->maxLength(80),
                DatePicker::make('spent_at')->required()->default(now()),
                Textarea::make('notes')->columnSpanFull(),
            ]);
    }
}
