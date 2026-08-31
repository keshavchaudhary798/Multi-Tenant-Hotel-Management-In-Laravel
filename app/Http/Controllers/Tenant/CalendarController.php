<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class CalendarController extends Controller
{
    /**
     * Display the calendar view.
     */
    public function index()
    {
        return view('tenant.calendar.index');
    }

    /**
     * Fetch bookings for the FullCalendar instance.
     */
    public function events()
    {
        // Ensure Booking dates are cast as Carbon objects in the Booking model
        $bookings = Booking::with(['guest', 'room'])->get();
        
        $events = $bookings->map(function ($booking) {
            return [
                'id' => $booking->id,
                'title' => 'Room ' . $booking->room->room_number . ': ' . $booking->guest->first_name,
                'start' => $booking->check_in->format('Y-m-d'),
                'end' => $booking->check_out->copy()->addDay()->format('Y-m-d'), 
                'url' => route('tenant.bookings.show', $booking->id),
                'backgroundColor' => $booking->status === 'Confirmed' ? '#4f46e5' : '#9ca3af',
                'borderColor' => $booking->status === 'Confirmed' ? '#4f46e5' : '#9ca3af',
            ];
        });

        return response()->json($events);
    }
}
