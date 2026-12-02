<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Booking;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Invoice::class);

        $invoices = Invoice::with('booking.guest')
            ->latest()
            ->paginate(15);
        return view('tenant.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['booking.guest', 'booking.room']);
        return view('tenant.invoices.show', compact('invoice'));
    }

    public function store(Request $request, Booking $booking)
    {
        $this->authorize('create', Invoice::class);

        try {
            $invoice = Invoice::create([
                'booking_id' => $booking->id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'subtotal' => $booking->total_price,
                'tax_amount' => $booking->total_price * config('billing.tax_rate', 0.1),
                'total_amount' => $booking->total_price * (1 + config('billing.tax_rate', 0.1)),
                'amount_paid' => 0,
                'balance_due' => $booking->total_price * (1 + config('billing.tax_rate', 0.1)),
                'status' => 'Unpaid'
            ]);

            return redirect()->route('tenant.invoices.show', $invoice->id)
                ->with('success', 'Invoice created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create invoice. Please try again.');
        }
    }

    public function download(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['booking.guest', 'booking.room']);
        $pdf = Pdf::loadView('tenant.invoices.pdf', compact('invoice'));
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    public function updatePayment(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $request->validate([
            'amount_paid' => 'required|numeric|min:0.01|max:' . $invoice->balance_due,
        ], [
            'amount_paid.max' => 'Payment cannot exceed the balance due of $' . number_format($invoice->balance_due, 2),
        ]);

        try {
            DB::transaction(function () use ($request, $invoice) {
                $newAmountPaid = $invoice->amount_paid + $request->amount_paid;
                $balance = $invoice->total_amount - $newAmountPaid;

                $status = 'Partially Paid';
                if ($balance <= 0) {
                    $status = 'Paid';
                    $balance = 0;
                } elseif ($newAmountPaid == 0) {
                    $status = 'Unpaid';
                }

                $invoice->update([
                    'amount_paid' => $newAmountPaid,
                    'balance_due' => $balance,
                    'status' => $status
                ]);
            });

            return redirect()->back()
                ->with('success', 'Payment recorded successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to record payment. Please try again.');
        }
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = config('billing.invoice.prefix', 'INV') . '-' . strtoupper(Str::random(12));
        } while (Invoice::where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }
}
