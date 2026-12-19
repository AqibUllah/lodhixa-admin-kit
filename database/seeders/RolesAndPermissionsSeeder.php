<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'web';

        foreach (config('lodhixa.permissions', []) as $permissions) {
            foreach (array_keys($permissions) as $permissionName) {
                Permission::findOrCreate($permissionName, $guard);
            }
        }

        $allPermissions = Permission::query()->pluck('name')->all();

        foreach (config('lodhixa.roles', []) as $roleName => $patterns) {
            $role = Role::findOrCreate($roleName, $guard);

            $permissions = collect($patterns)
                ->flatMap(function (string $pattern) use ($allPermissions): array {
                    if ($pattern === '*') {
                        return $allPermissions;
                    }

                    if (str_ends_with($pattern, '.*')) {
                        $prefix = str($pattern)->before('.*')->toString().'.';

                        return array_values(array_filter(
                            $allPermissions,
                            fn (string $permission): bool => str_starts_with($permission, $prefix),
                        ));
                    }

                    return [$pattern];
                })
                ->filter(fn (string $permission): bool => in_array($permission, $allPermissions, true))
                ->unique()
                ->values()
                ->all();

            // Add missing permissions without removing any customizations made in the UI.
            $role->givePermissionTo($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
