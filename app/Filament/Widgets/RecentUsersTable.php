<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Support\Adminkit;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentUsersTable extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('users.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent users')
            ->description('The newest accounts in your application')
            ->query(User::query()->with('roles')->latest()->limit(5))
            ->columns([
                TextColumn::make('name')
                    ->weight('medium'),
                TextColumn::make('email')
                    ->color('gray'),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge()
                    ->placeholder('No roles'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Joined')
                    ->dateTime(Adminkit::dateFormat()),
            ])
            ->recordUrl(fn (User $record): string => UserResource::getUrl('view', ['record' => $record]))
            ->paginated(false)
            ->emptyStateHeading('No users yet')
            ->emptyStateDescription('Create your first user to see recent accounts here.')
            ->emptyStateIcon(Heroicon::OutlinedUsers)
            ->emptyStateActions([
                Action::make('createUser')
                    ->label('Create user')
                    ->url(UserResource::getUrl('create'))
                    ->icon(Heroicon::OutlinedPlus)
                    ->visible(fn (): bool => (bool) auth()->user()?->can('create', User::class)),
            ]);
    }
}
