<?php

use App\Filament\Widgets\QuickActionsWidget;
use App\Filament\Widgets\RecentActivityTable;
use App\Filament\Widgets\RecentUsersTable;
use App\Filament\Widgets\RegistrationsChart;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\SystemInfoWidget;
use App\Models\Post;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('dashboard widgets render for a super admin', function () {
    $admin = createSuperAdmin();
    Post::factory()->published()->create();

    Livewire::actingAs($admin);

    Livewire::test(StatsOverview::class)
        ->assertSuccessful()
        ->assertSee('Total users')
        ->assertSee('Roles')
        ->assertSee('Permissions');

    Livewire::test(RegistrationsChart::class)
        ->assertSuccessful();

    Livewire::test(RecentUsersTable::class)
        ->assertSuccessful()
        ->assertSee('Recent users');

    Livewire::test(RecentActivityTable::class)
        ->assertSuccessful()
        ->assertSee('Recent activity');

    Livewire::test(QuickActionsWidget::class)
        ->assertSuccessful()
        ->assertSee('Quick actions')
        ->assertSee('Create user');

    Livewire::test(SystemInfoWidget::class)
        ->assertSuccessful()
        ->assertSee('System information')
        ->assertSee('Laravel');
});

test('widgets respect permissions for limited users', function () {
    $user = createUserWithRole('User');

    Livewire::actingAs($user);

    Livewire::test(StatsOverview::class)
        ->assertSuccessful()
        ->assertSee('Signed in as')
        ->assertDontSee('Total users');

    Livewire::test(RecentUsersTable::class)
        ->assertForbidden();

    Livewire::test(RecentActivityTable::class)
        ->assertForbidden();

    expect(RecentUsersTable::canView())->toBeFalse();
    expect(RecentActivityTable::canView())->toBeFalse();
    expect(QuickActionsWidget::canView())->toBeTrue();
});
