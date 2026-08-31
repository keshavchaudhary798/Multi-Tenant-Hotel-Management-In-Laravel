<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\RoomType;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::all();
        return view('tenant.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('tenant.room-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'base_price' => 'required|numeric',
            'capacity' => 'required|integer',
        ]);

        RoomType::create($request->all());

        return redirect()->route('tenant.room-types.index')->with('success', 'Room Type created successfully.');
    }

    public function edit(RoomType $roomType)
    {
        return view('tenant.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $request->validate([
            'name' => 'required|string',
            'base_price' => 'required|numeric',
            'capacity' => 'required|integer',
        ]);

        $roomType->update($request->all());

        return redirect()->route('tenant.room-types.index')->with('success', 'Room Type updated successfully.');
    }

    public function destroy(RoomType $roomType)
    {
        // Check if there are rooms with this type before deleting (optional but good practice)
        if ($roomType->rooms()->count() > 0) {
            return redirect()->route('tenant.room-types.index')->with('error', 'Cannot delete a room category that has rooms assigned to it.');
        }
        
        $roomType->delete();
        return redirect()->route('tenant.room-types.index')->with('success', 'Room Type deleted successfully.');
    }
}
