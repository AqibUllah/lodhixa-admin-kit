<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Categories\Pages;

use App\Filament\Resources\Blog\Categories\CategoryResource;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;
}
