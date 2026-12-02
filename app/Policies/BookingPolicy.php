<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff']);
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->role === 'Admin' || $user->role === 'Receptionist';
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->role === 'Admin' || $user->role === 'Receptionist';
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->role === 'Admin';
    }

    public function restore(User $user, Booking $booking): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Booking $booking): bool
    {
        return false;
    }
}
