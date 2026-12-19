<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Permission;
use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->disabled(fn (?Role $record): bool => $record?->isSuperAdmin() ?? false)
                            ->helperText(fn (?Role $record): ?string => $record?->isSuperAdmin()
                                ? 'The Super Admin role name cannot be changed.'
                                : null),
                    ]),
                Section::make('Permissions')
                    ->description('Select the permissions granted to this role.')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('')
                            ->relationship('permissions', 'name')
                            ->options(fn (): array => Permission::query()
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Permission $permission): array => [
                                    $permission->getKey() => $permission->groupName().' — '.$permission->label(),
                                ])
                                ->all())
                            ->columns(2)
                            ->bulkToggleable()
                            ->searchable()
                            ->disabled(fn (?Role $record): bool => $record?->isSuperAdmin() ?? false)
                            ->helperText(fn (?Role $record): ?string => $record?->isSuperAdmin()
                                ? 'Super Admin bypasses permission checks and always has full access.'
                                : null),
                    ]),
            ]);
    }
}
