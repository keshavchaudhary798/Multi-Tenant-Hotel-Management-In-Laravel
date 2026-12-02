<?php

namespace App\Policies;

use App\Models\RoomType;
use App\Models\User;

class RoomTypePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function view(User $user, RoomType $roomType): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function create(User $user): bool
    {
        return $user->role === 'Admin';
    }

    public function update(User $user, RoomType $roomType): bool
    {
        return $user->role === 'Admin';
    }

    public function delete(User $user, RoomType $roomType): bool
    {
        return $user->role === 'Admin';
    }

    public function restore(User $user, RoomType $roomType): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, RoomType $roomType): bool
    {
        return false;
    }
}
