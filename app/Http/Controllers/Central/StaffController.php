<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $tenants = Tenant::all();
        return view('central.staff.index', compact('tenants'));
    }

    public function show(Tenant $tenant)
    {
        tenancy()->initialize($tenant);
        $users = User::all();
        tenancy()->end();

        return view('central.staff.show', compact('tenant', 'users'));
    }

    public function store(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            'role' => 'required|string',
        ]);

        tenancy()->initialize($tenant);

        // Do NOT use Hash::make() here — the User model's 'hashed' cast
        // on the password field already hashes it automatically on save.
        // Using Hash::make() would double-hash the password, making login impossible.
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => $request->role,
        ]);

        tenancy()->end();

        return redirect()->back()->with('success', 'Staff member added successfully to ' . $tenant->hotel_name);
    }
}
