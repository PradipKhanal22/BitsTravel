<?php

namespace App\Policies;

use App\Models\User;

class TourPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('tours.view');
    }

    public function view(User $user): bool
    {
        return $user->hasPermission('tours.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('tours.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('tours.edit');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('tours.delete');
    }
}
