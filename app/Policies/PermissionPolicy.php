<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAdminPermission('permissions.view');
    }

    public function view(User $user, Permission $permission): bool
    {
        return $user->hasAdminPermission('permissions.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAdminPermission('permissions.create');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->hasAdminPermission('permissions.update');
    }

    public function delete(User $user, Permission $permission): bool
    {
        return $user->hasAdminPermission('permissions.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAdminPermission('permissions.delete');
    }
}
