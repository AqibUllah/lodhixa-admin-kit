<?php

declare(strict_types=1);

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use LogsActivity;

    public function groupName(): string
    {
        return str($this->name)->before('.')->headline()->toString();
    }

    public function label(): string
    {
        foreach (config('lodhixa.permissions', []) as $permissions) {
            if (isset($permissions[$this->name])) {
                return $permissions[$this->name];
            }
        }

        return $this->name;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('permissions')
            ->logOnly(['name'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => "Permission {$eventName}");
    }
}
