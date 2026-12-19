<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAdminPermission('users.view');
    }

    public function view(User $user, User $target): bool
    {
        return $user->hasAdminPermission('users.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAdminPermission('users.create');
    }

    public function update(User $user, User $target): bool
    {
        if (! $user->hasAdminPermission('users.update')) {
            return false;
        }

        if ($target->isSuperAdmin() && ! $user->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    public function delete(User $user, User $target): bool
    {
        if (! $user->hasAdminPermission('users.delete')) {
            return false;
        }

        if ($target->is($user)) {
            return false;
        }

        if ($target->isSuperAdmin() && (! $user->isSuperAdmin() || $target->isLastSuperAdmin())) {
            return false;
        }

        return true;
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAdminPermission('users.delete');
    }

    public function restore(User $user, User $target): bool
    {
        return false;
    }

    public function forceDelete(User $user, User $target): bool
    {
        return false;
    }
}
