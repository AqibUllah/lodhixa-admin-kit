<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAdminPermission('posts.view');
    }

    public function view(User $user, Post $post): bool
    {
        return $user->hasAdminPermission('posts.view');
    }

    public function create(User $user): bool
    {
        return $user->hasAdminPermission('posts.create');
    }

    public function update(User $user, Post $post): bool
    {
        return $user->hasAdminPermission('posts.update');
    }

    public function publish(User $user, ?Post $post = null): bool
    {
        return $user->hasAdminPermission('posts.publish');
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->hasAdminPermission('posts.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAdminPermission('posts.delete');
    }
}
