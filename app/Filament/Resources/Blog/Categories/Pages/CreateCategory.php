<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Categories\Pages;

use App\Filament\Resources\Blog\Categories\CategoryResource;
use App\Models\Category;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (blank($data['slug'] ?? null) && filled($data['name'] ?? null)) {
            $data['slug'] = Category::generateUniqueSlug((string) $data['name']);
        }

        return $data;
    }
}
