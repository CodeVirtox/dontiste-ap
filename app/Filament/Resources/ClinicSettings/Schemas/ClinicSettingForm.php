<?php

namespace App\Filament\Resources\ClinicSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClinicSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(12)
                    ->schema([
                        Group::make([
                            Section::make('Branding')
                                ->columns([
                                    'default' => 1,
                                    'md' => 2,
                                ])
                                ->schema([
                                    TextInput::make('clinic_name')->required()->maxLength(150),
                                    TextInput::make('site_name')->maxLength(150),
                                    FileUpload::make('site_logo')
                                        ->image()
                                        ->directory('clinic')
                                        ->disk('public')
                                        ->columnSpanFull(),
                                ]),
                            Section::make('Visibility Toggles')
                                ->columns([
                                    'default' => 1,
                                    'xl' => 2,
                                ])
                                ->schema([
                                    Toggle::make('show_review_form')->default(true),
                                    Toggle::make('show_quick_contact')->default(true),
                                    Toggle::make('show_before_after')->default(true),
                                    Toggle::make('enable_review_submission')->default(true),
                                    Toggle::make('enable_quick_contact')->default(true),
                                ]),
                            Section::make('Notifications')
                                ->columns([
                                    'default' => 1,
                                    'xl' => 2,
                                ])
                                ->schema([
                                    Toggle::make('email_notifications_enabled')->label('Enable Email Notifications')->default(true),
                                    Toggle::make('whatsapp_notifications_enabled')->label('Enable WhatsApp Notifications')->default(false),
                                ]),
                        ])
                            ->columnSpan([
                                'default' => 12,
                                '2xl' => 6,
                            ]),
                        Group::make([
                            Section::make('Hero Section')
                                ->columns([
                                    'default' => 1,
                                    'md' => 2,
                                ])
                                ->schema([
                                    TextInput::make('hero_badge')->maxLength(120),
                                    TextInput::make('hero_title')->maxLength(180),
                                    Textarea::make('hero_description')->maxLength(500)->columnSpanFull(),
                                    FileUpload::make('hero_background_image')
                                        ->image()
                                        ->directory('hero')
                                        ->disk('public')
                                        ->columnSpanFull(),
                                ]),
                            Section::make('Contact & Social')
                                ->columns([
                                    'default' => 1,
                                    'md' => 2,
                                ])
                                ->schema([
                                    TextInput::make('email')->email(),
                                    TextInput::make('phone')->tel(),
                                    TextInput::make('address'),
                                    TextInput::make('short_address'),
                                    TextInput::make('whatsapp_number')->tel(),
                                    TextInput::make('facebook_url')->url(),
                                    TextInput::make('instagram_url')->url()->columnSpanFull(),
                                ]),
                        ])
                            ->columnSpan([
                                'default' => 12,
                                '2xl' => 6,
                            ]),
                    ]),
            ]);
    }
}
