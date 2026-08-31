<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Invoice;

class PublicBookingController extends Controller
{
    public function create(Request $request)
    {
        $selectedType = null;
        if ($request->has('room_type')) {
            $selectedType = RoomType::find($request->room_type);
        }
        
        $roomTypes = RoomType::all();
        $hotel_name = tenant('hotel_name');

        return view('tenant.public.booking', compact('selectedType', 'roomTypes', 'hotel_name'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        // 1. Find or Create Guest
        $guest = Guest::firstOrCreate(
            ['email' => $request->email],
            [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
            ]
        );

        // 2. Find Available Room of that type
        $room = Room::where('room_type_id', $request->room_type_id)
                    ->where('status', 'Available')
                    ->first();

        if (!$room) {
            return redirect()->back()->withErrors(['room_type_id' => 'No rooms of this type are currently available for the selected dates.'])->withInput();
        }

        // 3. Calculate Price
        $type = RoomType::find($request->room_type_id);
        $nights = (strtotime($request->check_out) - strtotime($request->check_in)) / (60 * 60 * 24);
        $totalPrice = $type->base_price * $nights;

        // 4. Create Booking
        $booking = Booking::create([
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $totalPrice,
            'status' => 'Confirmed', // Public bookings confirmed by default for this demo
        ]);

        // 5. Update Room Status
        $room->update(['status' => 'Occupied']);

        // 6. Generate Invoice
        Invoice::create([
            'booking_id' => $booking->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'subtotal' => $totalPrice,
            'tax_amount' => $totalPrice * 0.1,
            'total_amount' => $totalPrice * 1.1,
            'balance_due' => $totalPrice * 1.1,
            'status' => 'Unpaid'
        ]);

        return redirect()->route('hotel.welcome')->with('success', 'Your reservation has been confirmed! We have sent a confirmation to ' . $request->email);
    }
}
