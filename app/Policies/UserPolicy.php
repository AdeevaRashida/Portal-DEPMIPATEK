<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isStaff();
    }

    public function create(User $actor): bool
    {
        return $actor->isStaff();
    }

    /**
     * Superadmin can edit anyone. Admin can only edit plain users.
     */
    public function update(User $actor, User $target): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }

        return $actor->isStaff() && $target->role === UserRole::User;
    }

    /**
     * Same as update, but nobody can delete their own account.
     */
    public function delete(User $actor, User $target): bool
    {
        return $actor->isNot($target) && $this->update($actor, $target);
    }
}
