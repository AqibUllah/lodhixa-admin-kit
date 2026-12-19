<?php

use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\RoleResource;
use App\Models\Permission;
use App\Models\Role;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('a super admin can view the role edit page', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('Manager', 'web');

    $this->actingAs($admin)
        ->get(RoleResource::getUrl('edit', ['record' => $role], isAbsolute: false))
        ->assertOk()
        ->assertSee('Permissions');
});

test('role permissions can be updated through the edit page', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('User', 'web');
    $permissions = Permission::query()
        ->whereIn('name', ['dashboard.view', 'users.view'])
        ->pluck('id')
        ->all();

    Livewire::actingAs($admin)
        ->test(EditRole::class, ['record' => $role->getKey()])
        ->fillForm([
            'name' => $role->name,
            'permissions' => $permissions,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($role->refresh()->hasPermissionTo('users.view'))->toBeTrue();
    expect($role->hasPermissionTo('dashboard.view'))->toBeTrue();
});

test('the Super Admin role form is disabled', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('Super Admin', 'web');

    Livewire::actingAs($admin)
        ->test(EditRole::class, ['record' => $role->getKey()])
        ->assertSuccessful()
        ->assertFormFieldIsDisabled('name')
        ->assertFormFieldIsDisabled('permissions');
});
