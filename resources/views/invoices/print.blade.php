<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; color: #111827; }
        h1, h2 { margin: 0 0 0.5rem 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #d1d5db; padding: 0.5rem; text-align: left; }
        .totals { margin-top: 1rem; width: 320px; margin-left: auto; }
        .totals td { border: none; padding: 0.25rem 0; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>{{ $invoice->invoice_number }}</h1>
    <p><strong>Issued:</strong> {{ optional($invoice->issued_at)->format('Y-m-d') }}</p>
    <p><strong>Due:</strong> {{ optional($invoice->due_at)->format('Y-m-d') }}</p>
    <p><strong>Patient:</strong> {{ $invoice->patient?->full_name ?? 'Walk-in' }}</p>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                    <td>${{ number_format((float) $item->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="right">${{ number_format((float) $invoice->subtotal, 2) }}</td></tr>
        <tr><td>Tax</td><td class="right">${{ number_format((float) $invoice->tax_amount, 2) }}</td></tr>
        <tr><td>Discount</td><td class="right">-${{ number_format((float) $invoice->discount_amount, 2) }}</td></tr>
        <tr><td><strong>Total</strong></td><td class="right"><strong>${{ number_format((float) $invoice->total_amount, 2) }}</strong></td></tr>
        <tr><td>Paid</td><td class="right">${{ number_format((float) $invoice->paid_amount, 2) }}</td></tr>
        <tr><td>Remaining</td><td class="right">${{ number_format((float) $invoice->remaining_amount, 2) }}</td></tr>
    </table>
</body>
</html>
