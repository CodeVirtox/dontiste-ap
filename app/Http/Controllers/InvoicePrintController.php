<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Contracts\View\View;

class InvoicePrintController extends Controller
{
    public function __invoke(Invoice $invoice): View
    {
        $invoice->loadMissing(['patient', 'items.service']);

        return view('invoices.print', [
            'invoice' => $invoice,
        ]);
    }
}
