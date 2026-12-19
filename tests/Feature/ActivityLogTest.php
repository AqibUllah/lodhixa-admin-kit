<?php

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Activity;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('user activity does not store passwords', function () {
    $admin = createSuperAdmin();
    $role = Role::findByName('User', 'web');

    Livewire::actingAs($admin)
        ->test(CreateUser::class)
        ->fillForm([
            'name' => 'Secret User',
            'email' => 'secret@example.com',
            'password' => 'SuperSecret123',
            'password_confirmation' => 'SuperSecret123',
            'is_active' => true,
            'roles' => [$role->getKey()],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $activityJson = Activity::query()
        ->where('log_name', 'users')
        ->get()
        ->map(fn (Activity $activity): string => json_encode($activity->properties->toArray()))
        ->implode(' ');

    expect($activityJson)->not->toContain('SuperSecret123');
    expect($activityJson)->not->toContain('password');
});

test('updating a user records an activity entry with the causer', function () {
    $admin = createSuperAdmin();
    $target = User::factory()->create(['name' => 'Before Name']);

    Livewire::actingAs($admin)
        ->test(EditUser::class, ['record' => $target->getKey()])
        ->fillForm([
            'name' => 'After Name',
            'email' => $target->email,
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $activity = Activity::query()
        ->where('log_name', 'users')
        ->where('subject_id', $target->getKey())
        ->where('event', 'updated')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull();
    expect($activity->causer_id)->toBe($admin->getKey());
});

test('authorized users can view activity logs', function () {
    $manager = createUserWithRole('Manager');

    $this->actingAs($manager)
        ->get(ActivityLogResource::getUrl('index', isAbsolute: false))
        ->assertOk();
});

test('unauthorized users cannot view activity logs', function () {
    $user = createUserWithRole('User');

    $this->actingAs($user)
        ->get(ActivityLogResource::getUrl('index', isAbsolute: false))
        ->assertForbidden();
});

test('activity logs are read-only through policies', function () {
    $admin = createSuperAdmin();
    $activity = Activity::query()->firstOrCreate([], [
        'log_name' => 'users',
        'description' => 'Test event',
    ]);

    expect(Gate::forUser($admin)->denies('create', Activity::class))->toBeTrue();
    expect(Gate::forUser($admin)->denies('update', $activity))->toBeTrue();
    expect(Gate::forUser($admin)->denies('delete', $activity))->toBeTrue();
});
