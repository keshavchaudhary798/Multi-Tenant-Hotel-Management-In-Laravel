<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff']);
    }

    public function view(User $user, Guest $guest): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function update(User $user, Guest $guest): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->role === 'Admin';
    }

    public function restore(User $user, Guest $guest): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Guest $guest): bool
    {
        return false;
    }
}
