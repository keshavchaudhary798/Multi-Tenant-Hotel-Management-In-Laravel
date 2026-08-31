<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; color: #333; margin: 0; padding: 0; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; line-height: 24px; }
        .header { background: #1e1b4b; color: #fff; padding: 40px; }
        .header h1 { margin: 0; font-size: 32px; text-transform: uppercase; }
        .section { padding: 30px 0; border-bottom: 1px solid #eee; }
        .grid { width: 100%; }
        .grid td { vertical-align: top; }
        .text-right { text-align: right; }
        .table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .table th { text-align: left; padding: 12px; color: #9ca3af; text-transform: uppercase; font-size: 10px; border-bottom: 2px solid #eee; }
        .table td { padding: 12px; border-bottom: 1px solid #eee; }
        .total { font-size: 20px; font-weight: bold; color: #4f46e5; margin-top: 20px; text-align: right; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <table class="grid">
            <tr>
                <td>
                    <h1>Invoice</h1>
                    <p>#{{ $invoice->invoice_number }}</p>
                </td>
                <td class="text-right">
                    <h3>{{ tenancy()->tenant->hotel_name ?? 'Hotel' }}</h3>
                    <p>{{ now()->format('M d, Y') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="invoice-box">
        <div class="section">
            <table class="grid">
                <tr>
                    <td>
                        <strong>BILLED TO</strong><br>
                        {{ $invoice->booking->guest->first_name }} {{ $invoice->booking->guest->last_name }}<br>
                        {{ $invoice->booking->guest->email }}<br>
                        {{ $invoice->booking->guest->phone }}
                    </td>
                    <td class="text-right">
                        <strong>STAY DETAILS</strong><br>
                        Room {{ $invoice->booking->room->room_number }}<br>
                        {{ $invoice->booking->check_in->format('M d') }} - {{ $invoice->booking->check_out->format('M d, Y') }}
                    </td>
                </tr>
            </table>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Room Accommodation</td>
                    <td class="text-right">${{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Service Tax (10%)</td>
                    <td class="text-right">${{ number_format($invoice->tax_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Total Amount: ${{ number_format($invoice->total_amount, 2) }}
        </div>

        <div style="margin-top: 40px; padding: 20px; background: #f3f4f6; border-radius: 8px;">
            <strong>Payment Status: {{ strtoupper($invoice->status) }}</strong><br>
            Amount Paid: ${{ number_format($invoice->amount_paid, 2) }}<br>
            Balance Due: ${{ number_format($invoice->balance_due, 2) }}
        </div>
    </div>

    <div class="footer">
        Thank you for Choosing {{ tenancy()->tenant->hotel_name ?? 'our Hotel' }}!
    </div>
</body>
</html>
