<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Room;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'rooms_count' => Room::count(),
            'bookings_count' => Booking::count(),
            'available_rooms' => Room::where('status', 'Available')->count(),
            'pending_bookings' => Booking::where('status', 'Pending')->count(),
        ];

        return view('tenant.dashboard', compact('stats'));
    }
}
