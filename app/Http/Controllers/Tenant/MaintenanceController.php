<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Room;
use App\Models\MaintenanceTicket;

class MaintenanceController extends Controller
{
    public function index()
    {
        $tickets = MaintenanceTicket::with(['room', 'requester', 'staff'])->latest()->get();
        return view('tenant.maintenance.index', compact('tickets'));
    }

    public function create()
    {
        $rooms = Room::all();
        // Assignable staff = every account holder in this hotel except the admin who assigns.
        $staff = User::whereNot('role', 'Admin')->orderBy('name')->get();
        return view('tenant.maintenance.create', compact('rooms', 'staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'staff_id' => 'required|exists:users,id',
            'priority' => 'required|in:Low,Medium,High,Emergency',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('maintenance', 'public');
        }

        MaintenanceTicket::create([
            'room_id' => $request->room_id,
            'requester_id' => auth()->id(),
            'staff_id' => $request->staff_id,
            'priority' => $request->priority,
            'description' => $request->description,
            'image_path' => $imagePath,
            'status' => 'Open'
        ]);

        // Automatically set room to Maintenance status
        Room::find($request->room_id)->update(['status' => 'Maintenance']);

        return redirect()->route('tenant.maintenance.index')->with('success', 'Maintenance ticket created and assigned successfully!');
    }

    /**
     * Tasks assigned to the logged-in staff member.
     */
    public function myTasks()
    {
        $tickets = MaintenanceTicket::with(['room', 'requester'])
            ->where('staff_id', auth()->id())
            ->latest()
            ->get();

        return view('tenant.maintenance.my-tasks', compact('tickets'));
    }

    public function updateStatus(Request $request, MaintenanceTicket $ticket)
    {
        $user = $request->user();
        $isAdmin = strtolower($user->role ?? '') === 'admin';
        $isAssignedStaff = $ticket->staff_id === $user->id;

        // Only the assigned staff member or an admin may update this ticket's status.
        if (! $isAdmin && ! $isAssignedStaff) {
            abort(403, 'You are not assigned to this ticket.');
        }

        // Staff can only mark their task ongoing (In Progress) or done (Resolved).
        $allowed = $isAdmin
            ? ['Open', 'In Progress', 'Resolved']
            : ['In Progress', 'Resolved'];

        $request->validate([
            'status' => 'required|in:' . implode(',', $allowed),
            'repair_cost' => 'nullable|numeric'
        ]);

        $ticket->update([
            'status' => $request->status,
            'repair_cost' => $request->repair_cost ?? $ticket->repair_cost
        ]);

        if ($request->status === 'Resolved') {
            $ticket->room->update(['status' => 'Dirty']); // Needs cleaning after repair
        }

        return redirect()->back()->with('success', 'Ticket status updated!');
    }
}
