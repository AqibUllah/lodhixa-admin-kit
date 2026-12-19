<?php

use App\Filament\Pages\ManageSettings;
use App\Models\Activity;
use App\Models\Setting;
use App\Support\Adminkit;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('a super admin can update application settings', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(ManageSettings::class)
        ->fillForm([
            'app_name' => 'Acme Admin',
            'primary_color' => '#112233',
            'secondary_color' => '#445566',
            'default_theme' => 'dark',
            'locale' => 'en',
            'timezone' => 'UTC',
            'date_format' => 'M j, Y',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Setting::current()->app_name)->toBe('Acme Admin');
    expect(Adminkit::name())->toBe('Acme Admin');
    expect(Adminkit::primaryColor())->toBe('#112233');
});

test('users without settings view permission cannot open the settings page', function () {
    $user = createUserWithRole('User');

    $this->actingAs($user)
        ->get(ManageSettings::getUrl(isAbsolute: false))
        ->assertForbidden();
});

test('users with only settings view permission cannot save settings', function () {
    $user = createUserWithRole('User');
    $user->givePermissionTo('settings.view');

    $this->actingAs($user);

    Livewire::test(ManageSettings::class)
        ->call('save')
        ->assertForbidden();
});

test('sensitive mail credentials are not exposed on the settings page', function () {
    config([
        'mail.default' => 'smtp',
        'mail.mailers.smtp.password' => 'super-secret-smtp-password',
        'mail.mailers.smtp.username' => 'secret-smtp-user',
    ]);

    $admin = createSuperAdmin();

    $this->actingAs($admin)
        ->get(ManageSettings::getUrl(isAbsolute: false))
        ->assertOk()
        ->assertDontSee('super-secret-smtp-password')
        ->assertDontSee('secret-smtp-user');
});

test('saving settings records an activity log entry', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(ManageSettings::class)
        ->fillForm([
            'app_name' => 'Logged Admin',
            'primary_color' => '#4f46e5',
            'secondary_color' => '#0ea5e9',
            'default_theme' => 'system',
            'locale' => 'en',
            'timezone' => 'UTC',
            'date_format' => 'M j, Y',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Activity::query()
        ->where('causer_id', $admin->getKey())
        ->where('log_name', 'settings')
        ->count())->toBeGreaterThanOrEqual(1);
});

test('test notification action stores a database notification for the user', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(ManageSettings::class)
        ->callAction('testNotification');

    expect($admin->notifications()->count())->toBe(1);
});

test('settings cache is flushed after saving', function () {
    $admin = createSuperAdmin();

    Setting::current();

    Livewire::actingAs($admin)
        ->test(ManageSettings::class)
        ->fillForm([
            'app_name' => 'Fresh Name',
            'primary_color' => '#4f46e5',
            'secondary_color' => '#0ea5e9',
            'default_theme' => 'system',
            'locale' => 'en',
            'timezone' => 'UTC',
            'date_format' => 'M j, Y',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Setting::current()->app_name)->toBe('Fresh Name');
});
