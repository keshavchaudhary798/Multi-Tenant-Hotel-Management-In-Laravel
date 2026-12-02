<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuestRequest;
use App\Http\Requests\UpdateGuestRequest;

use App\Models\Guest;

class GuestController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Guest::class);

        $guests = Guest::withCount('bookings')
            ->latest()
            ->paginate(15);
        return view('tenant.guests.index', compact('guests'));
    }

    public function create()
    {
        $this->authorize('create', Guest::class);

        return view('tenant.guests.create');
    }

    public function store(StoreGuestRequest $request)
    {
        $this->authorize('create', Guest::class);

        $validated = $request->validated();
        $validated['is_vip'] = $request->has('is_vip');

        $idProofPath = null;
        if ($request->hasFile('id_proof')) {
            $idProofPath = $request->file('id_proof')->store('guest_ids', 'public');
        }

        $validated['id_proof_path'] = $idProofPath;

        Guest::create($validated);

        return redirect()->route('tenant.guests.index')
            ->with('success', 'Guest profile created successfully!');
    }

    public function show(Guest $guest)
    {
        $this->authorize('view', $guest);

        $guest->load(['bookings.room']);
        return view('tenant.guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        $this->authorize('update', $guest);

        return view('tenant.guests.edit', compact('guest'));
    }

    public function update(UpdateGuestRequest $request, Guest $guest)
    {
        $this->authorize('update', $guest);

        $validated = $request->validated();
        $validated['is_vip'] = $request->has('is_vip');
        $validated['is_blacklisted'] = $request->has('is_blacklisted');

        if ($request->hasFile('id_proof')) {
            $validated['id_proof_path'] = $request->file('id_proof')->store('guest_ids', 'public');
        }

        $guest->update($validated);

        return redirect()->route('tenant.guests.index')
            ->with('success', 'Guest profile updated!');
    }

    public function destroy(Guest $guest)
    {
        $this->authorize('delete', $guest);

        $guest->delete();

        return redirect()->route('tenant.guests.index')
            ->with('success', 'Guest deleted successfully!');
    }
}
