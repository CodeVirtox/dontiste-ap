<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['subtotal'] = collect($data['items'] ?? [])->sum(fn (array $item): float => (float) ($item['total_price'] ?? 0));
        $data['total_amount'] = $data['subtotal'] + (float) ($data['tax_amount'] ?? 0) - (float) ($data['discount_amount'] ?? 0);

        return $data;
    }
}
