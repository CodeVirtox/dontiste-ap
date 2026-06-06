<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => auth()->user()?->can('finance.delete') ?? false),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['subtotal'] = collect($data['items'] ?? [])->sum(fn (array $item): float => (float) ($item['total_price'] ?? 0));
        $data['total_amount'] = $data['subtotal'] + (float) ($data['tax_amount'] ?? 0) - (float) ($data['discount_amount'] ?? 0);

        return $data;
    }
}
