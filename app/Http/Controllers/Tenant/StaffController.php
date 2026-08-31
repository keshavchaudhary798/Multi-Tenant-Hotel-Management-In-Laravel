<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class StaffController extends Controller
{
    /**
     * List all staff in this hotel (Admin sees everyone, others see nothing here).
     */
    public function index()
    {
        $staff = User::orderBy('name')->get();
        return view('tenant.staff.index', compact('staff'));
    }

    /**
     * Create a new staff account in this hotel.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:Receptionist,Housekeeping,Admin',
        ]);

        // User model has 'password' => 'hashed' cast — do NOT Hash::make() here.
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => $request->role,
        ]);

        return redirect()->route('tenant.staff.index')
            ->with('success', $request->name . ' has been added as ' . $request->role . '.');
    }

    /**
     * Reset a staff member's password.
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Direct assignment — model cast handles hashing.
        $user->password = $request->password;
        $user->save();

        return redirect()->route('tenant.staff.index')
            ->with('success', $user->name . '\'s password has been reset.');
    }

    /**
     * Delete a staff account (admin cannot delete themselves).
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('tenant.staff.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('tenant.staff.index')
            ->with('success', $name . ' has been removed.');
    }
}
