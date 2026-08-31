<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room.type', 'invoice'])->latest()->get();
        return view('tenant.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        $rooms = Room::with('type')->where('status', 'Available')->get();
        return view('tenant.bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric',
        ]);

        $booking = Booking::create($request->all());

        // Update room status
        Room::find($request->room_id)->update(['status' => 'Occupied']);

        // Automatically generate invoice
        Invoice::create([
            'booking_id' => $booking->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'subtotal' => $booking->total_price,
            'tax_amount' => $booking->total_price * 0.1, // 10% tax example
            'total_amount' => $booking->total_price * 1.1,
            'balance_due' => $booking->total_price * 1.1,
            'status' => 'Unpaid'
        ]);

        return redirect()->route('tenant.bookings.index')->with('success', 'Booking created successfully.');
    }

    public function edit(Booking $booking)
    {
        $guests = Guest::all();
        $rooms = Room::with('type')->get(); // include all rooms, not just available, since they might keep the same room
        return view('tenant.bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $oldRoomId = $booking->room_id;
        $booking->update($request->all());

        if ($oldRoomId != $request->room_id) {
            Room::find($oldRoomId)->update(['status' => 'Available']);
            Room::find($request->room_id)->update(['status' => 'Occupied']);
        }

        if ($request->status === 'Cancelled' || $request->status === 'Completed') {
            Room::find($request->room_id)->update(['status' => 'Available']);
        }

        return redirect()->route('tenant.bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->status !== 'Cancelled' && $booking->status !== 'Completed') {
            Room::find($booking->room_id)->update(['status' => 'Available']);
        }
        $booking->delete();
        return redirect()->route('tenant.bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
