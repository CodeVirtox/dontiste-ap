<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Models\Patient;
use App\Models\Service;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice_number')->required()->maxLength(60)->unique(ignoreRecord: true),
                Select::make('patient_id')
                    ->relationship('patient', 'first_name')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn (Patient $record): string => $record->full_name),
                DatePicker::make('issued_at')->required()->default(now()),
                DatePicker::make('due_at'),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'sent' => 'Sent',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                    ])
                    ->default('draft')
                    ->required(),
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        Select::make('service_id')
                            ->relationship('service', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('description')->required(),
                        TextInput::make('quantity')->numeric()->default(1)->required()->minValue(1),
                        TextInput::make('unit_price')->numeric()->prefix('$')->default(0)->required(),
                        TextInput::make('total_price')->numeric()->prefix('$')->default(0)->required(),
                    ])
                    ->columnSpanFull()
                    ->defaultItems(1),
                TextInput::make('subtotal')->numeric()->prefix('$')->default(0)->required(),
                TextInput::make('tax_amount')->numeric()->prefix('$')->default(0)->required(),
                TextInput::make('discount_amount')->numeric()->prefix('$')->default(0)->required(),
                TextInput::make('total_amount')->numeric()->prefix('$')->default(0)->required(),
                TextInput::make('paid_amount')->numeric()->prefix('$')->default(0)->required(),
                Textarea::make('notes')->columnSpanFull(),
            ]);
    }
}
