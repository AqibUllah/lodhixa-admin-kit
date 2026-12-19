<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Pages\Concerns;

use App\Enums\PostStatus;
use App\Models\Post;

trait PreparesPostData
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function preparePostData(array $data, ?Post $record = null): array
    {
        $canPublish = auth()->user()?->hasAdminPermission('posts.publish') ?? false;

        if (! $canPublish) {
            if ($record) {
                unset($data['status']);
            } else {
                $data['status'] = PostStatus::Draft->value;
            }
        }

        if (blank($data['slug'] ?? null) && filled($data['title'] ?? null)) {
            $data['slug'] = Post::generateUniqueSlug((string) $data['title'], $record?->getKey());
        }

        $effectiveStatus = $data['status'] ?? $record?->status?->value;

        if (
            ($effectiveStatus === PostStatus::Published->value || $effectiveStatus === PostStatus::Published)
            && blank($data['published_at'] ?? $record?->published_at)
        ) {
            $data['published_at'] = now();
        }

        if ($record === null && blank($data['author_id'] ?? null)) {
            $data['author_id'] = auth()->id();
        }

        return $data;
    }
}
