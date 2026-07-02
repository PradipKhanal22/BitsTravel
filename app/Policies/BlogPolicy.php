<?php

namespace App\Policies;

use App\Models\User;

class BlogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('blogs.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('blogs.create');
    }

    public function update(User $user, \App\Models\Blog $blog): bool
    {
        return $user->hasPermission('blogs.edit') || $blog->author_id === $user->id;
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('blogs.delete');
    }
}
