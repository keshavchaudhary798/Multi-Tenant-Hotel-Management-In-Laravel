<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Room;
use App\Models\HousekeepingTask;

class HousekeepingController extends Controller
{
    public function index()
    {
        $rooms = Room::with('housekeepingTasks.staff')->get();
        return view('tenant.housekeeping.index', compact('rooms'));
    }

    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|in:Available,Occupied,Dirty,Cleaning,Maintenance'
        ]);

        $room->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Room status updated successfully!');
    }

    public function assignTask(Request $request, Room $room)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id',
            'task_details' => 'nullable|string'
        ]);

        HousekeepingTask::create([
            'room_id' => $room->id,
            'staff_id' => $request->staff_id,
            'status' => 'Pending',
            'task_details' => $request->task_details
        ]);

        $room->update(['status' => 'Cleaning']);

        return redirect()->back()->with('success', 'Housekeeping task assigned!');
    }
}
