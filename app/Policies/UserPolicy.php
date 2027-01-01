<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $user, User $other): bool
    {
        return $user->hasAnyPermission(['manage users', 'manage employees'])
            && ! $other->hasRole('Admin');
    }
}
