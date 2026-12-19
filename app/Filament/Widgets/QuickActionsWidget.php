<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Blog\Posts\PostResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Post;
use App\Models\User;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected string $view = 'filament.widgets.quick-actions';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('dashboard.view') ?? false;
    }

    /**
     * @return array<int, array{label: string, description: string, url: string, icon: string}>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $actions = [];

        if ($user?->can('create', User::class)) {
            $actions[] = [
                'label' => 'Create user',
                'description' => 'Invite a new team member',
                'url' => UserResource::getUrl('create'),
                'icon' => 'heroicon-o-user-plus',
            ];
        }

        if ($user?->can('create', Post::class)) {
            $actions[] = [
                'label' => 'New post',
                'description' => 'Write a blog article',
                'url' => PostResource::getUrl('create'),
                'icon' => 'heroicon-o-document-plus',
            ];
        }

        if ($user?->hasAdminPermission('settings.view')) {
            $actions[] = [
                'label' => 'Settings',
                'description' => 'Branding and preferences',
                'url' => ManageSettings::getUrl(),
                'icon' => 'heroicon-o-cog-6-tooth',
            ];
        }

        return ['actions' => $actions];
    }
}
