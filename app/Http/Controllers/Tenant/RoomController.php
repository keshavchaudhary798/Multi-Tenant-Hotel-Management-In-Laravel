<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;

use App\Models\Room;
use App\Models\RoomType;

class RoomController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Room::class);

        $rooms = Room::with('type')
            ->latest()
            ->paginate(15);
        return view('tenant.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $this->authorize('create', Room::class);

        $roomTypes = RoomType::all();
        return view('tenant.rooms.create', compact('roomTypes'));
    }

    public function store(StoreRoomRequest $request)
    {
        $this->authorize('create', Room::class);

        Room::create($request->validated());

        return redirect()->route('tenant.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        $this->authorize('update', $room);

        $roomTypes = RoomType::all();
        return view('tenant.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $this->authorize('update', $room);

        $room->update($request->validated());

        return redirect()->route('tenant.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $this->authorize('delete', $room);

        if ($room->bookings()->where('status', '!=', 'Completed')->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete room with active bookings.');
        }

        $room->delete();
        return redirect()->route('tenant.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }
}
