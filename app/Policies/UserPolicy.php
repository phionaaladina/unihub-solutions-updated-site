<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /** Nobody can delete their own account, so there is always a super admin left. */
    public function delete(User $user, User $person): bool
    {
        return $user->isSuperAdmin() && $user->isNot($person);
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
