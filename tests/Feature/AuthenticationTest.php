<?php

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('the admin login page renders', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Sign in');
});

test('an active authorized user can sign in to the admin panel', function () {
    $user = createUserWithRole('User', [
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@example.com',
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($user);
    expect($user->refresh()->last_login_at)->not->toBeNull();
});

test('invalid credentials are rejected', function () {
    createUserWithRole('User', [
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('an inactive user cannot sign in', function () {
    createUserWithRole('User', [
        'email' => 'inactive@example.com',
        'password' => Hash::make('password'),
        'is_active' => false,
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'inactive@example.com',
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('users without panel access cannot sign in', function () {
    $user = User::factory()->create([
        'email' => 'nobody@example.com',
        'password' => Hash::make('password'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $user->email,
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

test('guests are redirected from protected admin routes', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/users')->assertRedirect('/admin/login');
});

test('authenticated users can log out', function () {
    $user = createUserWithRole('User');

    $this->actingAs($user)
        ->post('/admin/logout')
        ->assertRedirect();

    $this->assertGuest();
});

test('password reset requests do not reveal whether an account exists', function () {
    createUserWithRole('User', ['email' => 'existing@example.com']);

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => 'missing@example.com'])
        ->call('request')
        ->assertHasNoFormErrors();

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => 'existing@example.com'])
        ->call('request')
        ->assertHasNoFormErrors();
});
