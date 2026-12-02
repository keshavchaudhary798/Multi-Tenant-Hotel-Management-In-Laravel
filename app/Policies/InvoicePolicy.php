<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist', 'Staff']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->role === 'Admin' || $user->role === 'Receptionist';
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Receptionist']);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->role === 'Admin' || $user->role === 'Receptionist';
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->role === 'Admin';
    }

    public function restore(User $user, Invoice $invoice): bool
    {
        return $user->role === 'Admin';
    }

    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return false;
    }
}
