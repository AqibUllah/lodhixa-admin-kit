<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Blog\Posts\Pages\Concerns\PreparesPostData;
use App\Filament\Resources\Blog\Posts\PostResource;
use App\Models\Post;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use PreparesPostData;

    protected static string $resource = PostResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->preparePostData($data, null);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        /** @var Post $post */
        $post = $this->getRecord();

        return $post->status === PostStatus::Published
            ? 'Post published'
            : 'Draft saved';
    }
}
