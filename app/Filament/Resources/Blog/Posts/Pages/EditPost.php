<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Pages;

use App\Filament\Resources\Blog\Posts\Pages\Concerns\PreparesPostData;
use App\Filament\Resources\Blog\Posts\PostResource;
use App\Models\Post;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use PreparesPostData;

    protected static string $resource = PostResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var Post $record */
        $record = $this->getRecord();

        return $this->preparePostData($data, $record);
    }
}
