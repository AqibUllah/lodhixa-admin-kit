<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAdminPermission('categories.view');
    }

    public function view(User $user, Category $category): bool
    {
        return $user->hasAdminPermission('categories.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAdminPermission('categories.create');
    }

    public function update(User $user, Category $category): bool
    {
        return $user->hasAdminPermission('categories.update');
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->hasAdminPermission('categories.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAdminPermission('categories.delete');
    }
}
