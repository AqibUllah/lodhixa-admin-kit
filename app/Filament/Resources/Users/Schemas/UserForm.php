<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account details')
                    ->description('Basic account information and profile photo.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar_path')
                            ->label('Profile photo')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('avatars')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->autofocus(),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->autocomplete('off'),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->rule(Password::default())
                            ->same('password_confirmation')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->autocomplete('new-password')
                            ->helperText('Leave blank to keep the current password.'),
                        TextInput::make('password_confirmation')
                            ->password()
                            ->revealable()
                            ->required(fn (Get $get): bool => filled($get('password')))
                            ->visible(fn (Get $get): bool => filled($get('password')))
                            ->dehydrated(false)
                            ->autocomplete('new-password'),
                    ]),
                Section::make('Access & status')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active account')
                            ->helperText('Inactive users cannot sign in to the admin panel.')
                            ->default(true),
                        Select::make('roles')
                            ->label('Roles')
                            ->multiple()
                            ->relationship(
                                name: 'roles',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->when(
                                    ! (auth()->user()?->isSuperAdmin() ?? false),
                                    fn (Builder $query): Builder => $query->where('name', '!=', config('lodhixa.super_admin_role')),
                                ),
                            )
                            ->preload()
                            ->searchable()
                            ->visible(fn (): bool => auth()->user()?->hasAdminPermission('roles.update') ?? false)
                            ->disabled(fn (?User $record): bool => $record?->is(auth()->user()) && ! auth()->user()?->isSuperAdmin())
                            ->saveRelationshipsUsing(function (User $record, mixed $state, Select $component): void {
                                $actor = auth()->user();

                                if (! $actor instanceof User || ! $actor->hasAdminPermission('roles.update')) {
                                    return;
                                }

                                if (! $component->isEnabled()) {
                                    return;
                                }

                                $roleIds = collect(is_array($state) ? $state : [])
                                    ->filter(fn (mixed $id): bool => filled($id))
                                    ->map(fn (mixed $id): int => (int) $id)
                                    ->unique()
                                    ->values();

                                $superAdminRoleId = (int) Role::findByName(config('lodhixa.super_admin_role'), 'web')->getKey();
                                $wasSuperAdmin = $record->isSuperAdmin();
                                $willBeSuperAdmin = $roleIds->contains($superAdminRoleId);

                                if (! $actor->isSuperAdmin() && $willBeSuperAdmin) {
                                    Notification::make()
                                        ->danger()
                                        ->title('Action not allowed')
                                        ->body('Only a Super Admin can assign the Super Admin role.')
                                        ->send();

                                    return;
                                }

                                if ($wasSuperAdmin && ! $willBeSuperAdmin && $record->isLastSuperAdmin()) {
                                    Notification::make()
                                        ->danger()
                                        ->title('Super Admin protected')
                                        ->body('The last Super Admin cannot lose the Super Admin role.')
                                        ->send();

                                    return;
                                }

                                $record->syncRoles(Role::query()->whereIn('id', $roleIds)->get());
                            })
                            ->helperText('Roles control panel access and permissions.'),
                    ]),
            ]);
    }
}
