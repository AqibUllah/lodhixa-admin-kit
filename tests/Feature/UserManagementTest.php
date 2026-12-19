<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\UserResource;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('a super admin can view the users list', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin)
        ->get(UserResource::getUrl('index', isAbsolute: false))
        ->assertOk();
});

test('users without permission cannot access the users module', function () {
    $user = createUserWithRole('User');

    $this->actingAs($user)
        ->get(UserResource::getUrl('index', isAbsolute: false))
        ->assertForbidden();
});

test('a super admin can create a user with a role and a welcome notification', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('User', 'web');

    Livewire::actingAs($admin)
        ->test(CreateUser::class)
        ->fillForm([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'is_active' => true,
            'roles' => [$role->getKey()],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::query()->where('email', 'jane@example.com')->firstOrFail();

    expect($user->hasRole($role))->toBeTrue();
    expect(Hash::check('Password123', $user->password))->toBeTrue();
    expect($user->notifications()->count())->toBe(1);
});

test('creating a user with a duplicate email fails validation', function () {
    $admin = createSuperAdmin();
    User::factory()->create(['email' => 'taken@example.com']);

    Livewire::actingAs($admin)
        ->test(CreateUser::class)
        ->fillForm([
            'name' => 'Duplicate User',
            'email' => 'taken@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasFormErrors(['email']);

    expect(User::query()->where('email', 'taken@example.com')->count())->toBe(1);
});

test('a super admin can change another user role', function () {
    $admin = createSuperAdmin();
    $target = User::factory()->create();
    $managerRole = Role::findByName('Manager', 'web');

    Livewire::actingAs($admin)
        ->test(EditUser::class, ['record' => $target->getKey()])
        ->fillForm([
            'name' => $target->name,
            'email' => $target->email,
            'is_active' => true,
            'roles' => [$managerRole->getKey()],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($target->refresh()->hasRole($managerRole))->toBeTrue();
});

test('a non super admin cannot assign the Super Admin role', function () {
    $admin = createUserWithRole('Admin');
    $target = User::factory()->create();
    $superAdminRole = Role::findByName('Super Admin', 'web');

    Livewire::actingAs($admin)
        ->test(EditUser::class, ['record' => $target->getKey()])
        ->fillForm([
            'name' => $target->name,
            'email' => $target->email,
            'is_active' => true,
            'roles' => [$superAdminRole->getKey()],
        ])
        ->call('save');

    expect($target->refresh()->isSuperAdmin())->toBeFalse();
});

test('the last super admin cannot be deactivated', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(EditUser::class, ['record' => $admin->getKey()])
        ->fillForm([
            'name' => $admin->name,
            'email' => $admin->email,
            'is_active' => false,
            'roles' => [Role::findByName('Super Admin', 'web')->getKey()],
        ])
        ->call('save');

    expect($admin->refresh()->is_active)->toBeTrue();
});

test('the last super admin cannot be deleted or lose the role', function () {
    $admin = createSuperAdmin();
    $otherSuperAdmin = createSuperAdmin();
    $regular = createUserWithRole('Admin');

    expect(Gate::forUser($admin)->denies('delete', $admin))->toBeTrue();
    expect(Gate::forUser($regular)->denies('delete', $otherSuperAdmin))->toBeTrue();
    expect(Gate::forUser($regular)->denies('update', $otherSuperAdmin))->toBeTrue();

    // With two super admins, the first one is no longer the last and can be deleted.
    expect(Gate::forUser($otherSuperAdmin)->allows('delete', $admin))->toBeTrue();
});

test('a non super admin cannot edit a super admin account', function () {
    $admin = createUserWithRole('Admin');
    $superAdmin = createSuperAdmin();

    $this->actingAs($admin)
        ->get(UserResource::getUrl('edit', ['record' => $superAdmin], isAbsolute: false))
        ->assertForbidden();
});

test('the create admin command creates a super admin non-interactively', function () {
    $this->artisan('adminkit:create-admin', [
        '--name' => 'CLI Admin',
        '--email' => 'cli-admin@example.com',
        '--password' => 'Password123',
    ])->assertSuccessful();

    $user = User::query()->where('email', 'cli-admin@example.com')->firstOrFail();

    expect($user->name)->toBe('CLI Admin');
    expect($user->isSuperAdmin())->toBeTrue();
    expect($user->is_active)->toBeTrue();
});

test('the create admin command protects existing users unless update is requested', function () {
    $existing = createSuperAdmin([
        'name' => 'Original Name',
        'email' => 'existing-admin@example.com',
    ]);

    $this->artisan('adminkit:create-admin', [
        '--name' => 'Changed Name',
        '--email' => 'existing-admin@example.com',
        '--password' => 'Password123',
    ])->assertFailed();

    expect($existing->refresh()->name)->toBe('Original Name');

    $this->artisan('adminkit:create-admin', [
        '--name' => 'Changed Name',
        '--email' => 'existing-admin@example.com',
        '--password' => 'Password123',
        '--update' => true,
    ])->assertSuccessful();

    expect($existing->refresh()->name)->toBe('Changed Name');
    expect($existing->isSuperAdmin())->toBeTrue();
});
