<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RevenueExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Invoice::with('booking.guest')->get();
    }

    public function headings(): array
    {
        return [
            'Invoice Number',
            'Guest Name',
            'Total Amount',
            'Amount Paid',
            'Balance Due',
            'Status',
            'Date'
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->invoice_number,
            $invoice->booking->guest->first_name . ' ' . $invoice->booking->guest->last_name,
            $invoice->total_amount,
            $invoice->amount_paid,
            $invoice->balance_due,
            $invoice->status,
            $invoice->created_at->format('Y-m-d')
        ];
    }
}
