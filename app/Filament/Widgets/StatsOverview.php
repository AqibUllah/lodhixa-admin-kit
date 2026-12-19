<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected int | array | null $columns = 5;

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('dashboard.view') ?? false;
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user?->hasAdminPermission('users.view')) {
            $total = User::query()->count();
            $active = User::query()->where('is_active', true)->count();

            $stats[] = Stat::make('Total users', number_format($total))
                ->description('Registered accounts')
                ->descriptionIcon(Heroicon::OutlinedUsers)
                ->color('primary');

            $stats[] = Stat::make('Active users', number_format($active))
                ->description($total > 0 ? round(($active / $total) * 100).'% of all users' : 'No users yet')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('success');

            $stats[] = Stat::make('Inactive users', number_format($total - $active))
                ->description('Access less the panel')
                ->descriptionIcon(Heroicon::OutlinedLockClosed)
                ->color('warning');
        }

        if ($user?->hasAdminPermission('roles.view')) {
            $stats[] = Stat::make('Roles', number_format(Role::query()->count()))
                ->description('Permission groups')
                ->descriptionIcon(Heroicon::OutlinedShieldCheck)
                ->color('info');
        }

        if ($user?->hasAdminPermission('permissions.view')) {
            $stats[] = Stat::make('Permissions', number_format(Permission::query()->count()))
                ->description('Available abilities')
                ->descriptionIcon(Heroicon::OutlinedKey)
                ->color('gray');
        }

        if ($stats === []) {
            $stats[] = Stat::make('Signed in as', (string) $user?->name)
                ->description('Your account is active')
                ->descriptionIcon(Heroicon::OutlinedUserCircle)
                ->color('primary');
        }

        return $stats;
    }
}
