<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\Locked;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /**
     * @var array<int, string>
     */
    #[Locked]
    public array $originalRoleNames = [];

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var User $user */
        $user = $this->getRecord();

        $this->originalRoleNames = $user->getRoleNames()->all();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var User $record */
        $record = $this->getRecord();

        if ($record->isLastSuperAdmin() && array_key_exists('is_active', $data) && ! $data['is_active']) {
            $data['is_active'] = true;

            Notification::make()
                ->danger()
                ->title('Super Admin protected')
                ->body('The last Super Admin cannot be deactivated.')
                ->send();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var User $user */
        $user = $this->getRecord();

        $newRoles = $user->getRoleNames()->all();
        $oldRoles = $this->originalRoleNames;

        sort($newRoles);
        sort($oldRoles);

        if ($newRoles !== $oldRoles) {
            activity('roles')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $oldRoles,
                    'new' => $newRoles,
                ])
                ->log('User roles updated');

            $this->originalRoleNames = $newRoles;
        }
    }
}
