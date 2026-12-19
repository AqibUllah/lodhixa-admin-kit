<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Services\NotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        /** @var User $user */
        $user = $this->getRecord();

        $roles = $user->getRoleNames()->all();

        if ($roles !== []) {
            activity('roles')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties(['roles' => $roles])
                ->log('User roles assigned');
        }

        app(NotificationService::class)->sendWelcomeNotification($user);
    }
}
