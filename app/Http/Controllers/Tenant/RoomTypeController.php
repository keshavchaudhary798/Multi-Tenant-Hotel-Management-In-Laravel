<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Http\Requests\UpdateRoomTypeRequest;

use App\Models\RoomType;

class RoomTypeController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', RoomType::class);

        $roomTypes = RoomType::latest()
            ->paginate(15);
        return view('tenant.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        $this->authorize('create', RoomType::class);

        return view('tenant.room-types.create');
    }

    public function store(StoreRoomTypeRequest $request)
    {
        $this->authorize('create', RoomType::class);

        RoomType::create($request->validated());

        return redirect()->route('tenant.room-types.index')
            ->with('success', 'Room Type created successfully.');
    }

    public function edit(RoomType $roomType)
    {
        $this->authorize('update', $roomType);

        return view('tenant.room-types.edit', compact('roomType'));
    }

    public function update(UpdateRoomTypeRequest $request, RoomType $roomType)
    {
        $this->authorize('update', $roomType);

        $roomType->update($request->validated());

        return redirect()->route('tenant.room-types.index')
            ->with('success', 'Room Type updated successfully.');
    }

    public function destroy(RoomType $roomType)
    {
        $this->authorize('delete', $roomType);

        if ($roomType->rooms()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete a room category that has rooms assigned to it.');
        }

        $roomType->delete();
        return redirect()->route('tenant.room-types.index')
            ->with('success', 'Room Type deleted successfully.');
    }
}
