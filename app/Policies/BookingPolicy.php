<?php

namespace App\Policies;

use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('bookings.view');
    }

    public function view(User $user): bool
    {
        return $user->hasPermission('bookings.view');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('bookings.edit');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('bookings.delete');
    }
}
