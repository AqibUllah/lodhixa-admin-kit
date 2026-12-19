<?php

use App\Filament\Resources\Users\UserResource;
use App\Models\Role;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    seedAccessControl();
});

test('a super admin can view the dashboard', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk();
});

test('the dashboard requires dashboard view permission', function () {
    $authorized = createUserWithRole('User');
    $unauthorized = createUserWithRole('Editor');

    // Remove the dashboard permission from Editor to confirm explicit checks.
    Role::findByName('Editor', 'web')->revokePermissionTo('dashboard.view');

    $this->actingAs($authorized)->get('/admin')->assertOk();
    $this->actingAs($unauthorized)->get('/admin')->assertForbidden();
});

test('permission checks control access to resources', function () {
    $user = createUserWithRole('User');
    $manager = createUserWithRole('Manager');

    $this->actingAs($user);
    expect(UserResource::canViewAny())->toBeFalse();

    $this->actingAs($manager);
    expect(UserResource::canViewAny())->toBeTrue();
});

test('the Super Admin role cannot be deleted', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('Super Admin', 'web');

    expect(Gate::forUser($admin)->denies('delete', $role))->toBeTrue();
});

test('only a super admin can update the Super Admin role', function () {
    $admin = createUserWithRole('Admin');
    $superAdmin = createSuperAdmin();
    $role = Role::findByName('Super Admin', 'web');

    expect(Gate::forUser($admin)->denies('update', $role))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('update', $role))->toBeTrue();
});
