<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Guest;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::withCount('bookings')->latest()->get();
        return view('tenant.guests.index', compact('guests'));
    }

    public function create()
    {
        return view('tenant.guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email',
            'id_proof' => 'nullable|image|max:2048',
            'is_vip' => 'boolean',
            'preferences' => 'nullable|string'
        ]);

        $idProofPath = null;
        if ($request->hasFile('id_proof')) {
            $idProofPath = $request->file('id_proof')->store('guest_ids', 'public');
        }

        Guest::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'id_card_type' => $request->id_card_type,
            'id_card_number' => $request->id_card_number,
            'id_proof_path' => $idProofPath,
            'is_vip' => $request->has('is_vip'),
            'preferences' => $request->preferences
        ]);

        return redirect()->route('tenant.guests.index')->with('success', 'Guest profile created successfully!');
    }

    public function show(Guest $guest)
    {
        $guest->load(['bookings.room']);
        return view('tenant.guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('tenant.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,'.$guest->id,
            'id_proof' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('id_proof')) {
            $guest->id_proof_path = $request->file('id_proof')->store('guest_ids', 'public');
        }

        $guest->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_vip' => $request->has('is_vip'),
            'is_blacklisted' => $request->has('is_blacklisted'),
            'preferences' => $request->preferences
        ]);

        return redirect()->route('tenant.guests.index')->with('success', 'Guest profile updated!');
    }
}
