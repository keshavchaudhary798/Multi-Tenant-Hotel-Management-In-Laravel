<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff', 'Housekeeping']);
    }

    public function view(User $user, Room $room): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff', 'Housekeeping']);
    }

    public function create(User $user): bool
    {
        return $user->role === 'Admin';
    }

    public function update(User $user, Room $room): bool
    {
        return $user->role === 'Admin';
    }

    public function delete(User $user, Room $room): bool
    {
        return $user->role === 'Admin';
    }

    public function restore(User $user, Room $room): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Room $room): bool
    {
        return false;
    }
}
