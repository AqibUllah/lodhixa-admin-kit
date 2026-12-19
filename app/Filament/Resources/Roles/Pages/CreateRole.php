<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Role;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function afterCreate(): void
    {
        /** @var Role $role */
        $role = $this->getRecord();

        activity('roles')
            ->performedOn($role)
            ->causedBy(auth()->user())
            ->withProperties(['permissions' => $role->permissions()->pluck('name')->all()])
            ->log('Role permissions assigned');
    }
}
