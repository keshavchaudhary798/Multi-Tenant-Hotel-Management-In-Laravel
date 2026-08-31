<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('booking.guest')->latest()->get();
        return view('tenant.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['booking.guest', 'booking.room']);
        return view('tenant.invoices.show', compact('invoice'));
    }

    public function store(Request $request, Booking $booking)
    {
        // Simple logic to generate invoice from booking
        $invoice = Invoice::create([
            'booking_id' => $booking->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'subtotal' => $booking->total_price,
            'tax_amount' => $booking->total_price * 0.1, // 10% tax example
            'total_amount' => $booking->total_price * 1.1,
            'balance_due' => $booking->total_price * 1.1,
            'status' => 'Unpaid'
        ]);

        return redirect()->route('tenant.invoices.show', $invoice->id);
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['booking.guest', 'booking.room']);
        $pdf = Pdf::loadView('tenant.invoices.pdf', compact('invoice'));
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    public function updatePayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $newAmountPaid = $invoice->amount_paid + $request->amount_paid;
        $balance = $invoice->total_amount - $newAmountPaid;
        
        $status = 'Partial';
        if ($balance <= 0) {
            $status = 'Paid';
            $balance = 0;
        }

        $invoice->update([
            'amount_paid' => $newAmountPaid,
            'balance_due' => $balance,
            'status' => $status
        ]);

        return redirect()->back()->with('success', 'Payment recorded successfully!');
    }
}
