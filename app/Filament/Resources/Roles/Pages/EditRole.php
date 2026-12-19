<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Role;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\Locked;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    /**
     * @var array<int, string>
     */
    #[Locked]
    public array $originalPermissions = [];

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var Role $role */
        $role = $this->getRecord();

        $this->originalPermissions = $role->permissions()->pluck('name')->all();
    }

    protected function afterSave(): void
    {
        /** @var Role $role */
        $role = $this->getRecord();

        $newPermissions = $role->permissions()->pluck('name')->all();
        $oldPermissions = $this->originalPermissions;

        sort($newPermissions);
        sort($oldPermissions);

        if ($newPermissions !== $oldPermissions) {
            activity('roles')
                ->performedOn($role)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $oldPermissions,
                    'new' => $newPermissions,
                ])
                ->log('Role permissions updated');

            $this->originalPermissions = $newPermissions;
        }
    }
}
