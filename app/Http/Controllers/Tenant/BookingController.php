<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Invoice;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Booking::class);

        $bookings = Booking::with(['guest', 'room.type', 'invoice'])
            ->latest()
            ->paginate(15);
        return view('tenant.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $this->authorize('create', Booking::class);

        $guests = Guest::all();
        $rooms = Room::with('type')->where('status', 'Available')->get();
        return view('tenant.bookings.create', compact('guests', 'rooms'));
    }

    public function store(StoreBookingRequest $request)
    {
        $this->authorize('create', Booking::class);

        $validated = $request->validated();
        $validated['status'] = $validated['status'] ?? 'Confirmed';

        try {
            DB::transaction(function () use ($validated) {
                $booking = Booking::create($validated);

                Room::find($validated['room_id'])->update(['status' => 'Occupied']);

                $taxRate = config('billing.tax_rate', 0.1);
                $taxAmount = $validated['total_price'] * $taxRate;
                $totalAmount = $validated['total_price'] + $taxAmount;

                Invoice::create([
                    'booking_id' => $booking->id,
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'subtotal' => $validated['total_price'],
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'amount_paid' => 0,
                    'balance_due' => $totalAmount,
                    'status' => 'Unpaid'
                ]);
            });

            return redirect()->route('tenant.bookings.index')
                ->with('success', 'Booking created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create booking. Please try again.');
        }
    }

    public function edit(Booking $booking)
    {
        $this->authorize('update', $booking);

        $guests = Guest::all();
        $rooms = Room::with('type')->get();
        return view('tenant.bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $booking) {
                $oldRoomId = $booking->room_id;
                $booking->update($validated);

                if ($oldRoomId != $validated['room_id']) {
                    Room::find($oldRoomId)->update(['status' => 'Available']);
                    Room::find($validated['room_id'])->update(['status' => 'Occupied']);
                }

                if (in_array($validated['status'], ['Cancelled', 'Completed'])) {
                    Room::find($validated['room_id'])->update(['status' => 'Available']);
                }
            });

            return redirect()->route('tenant.bookings.index')
                ->with('success', 'Booking updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update booking. Please try again.');
        }
    }

    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);

        try {
            DB::transaction(function () use ($booking) {
                if (!in_array($booking->status, ['Cancelled', 'Completed'])) {
                    Room::find($booking->room_id)->update(['status' => 'Available']);
                }
                $booking->delete();
            });

            return redirect()->route('tenant.bookings.index')
                ->with('success', 'Booking deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete booking. Please try again.');
        }
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoiceNumber = 'INV-' . strtoupper(Str::random(12));
        } while (Invoice::where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }
}
