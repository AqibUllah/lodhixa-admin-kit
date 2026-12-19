<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAdminPermission('roles.view');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasAdminPermission('roles.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAdminPermission('roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        if (! $user->hasAdminPermission('roles.update')) {
            return false;
        }

        if ($role->isSuperAdmin() && ! $user->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    public function delete(User $user, Role $role): bool
    {
        if ($role->isSuperAdmin()) {
            return false;
        }

        return $user->hasAdminPermission('roles.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAdminPermission('roles.delete');
    }
}
