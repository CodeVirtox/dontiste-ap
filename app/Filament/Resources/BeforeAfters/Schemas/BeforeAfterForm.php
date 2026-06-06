<?php

namespace App\Filament\Resources\BeforeAfters\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BeforeAfterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(150),
                FileUpload::make('before_image')
                    ->image()
                    ->disk('public')
                    ->directory('before-after')
                    ->visibility('public')
                    ->required(),
                FileUpload::make('after_image')
                    ->image()
                    ->disk('public')
                    ->directory('before-after')
                    ->visibility('public')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
