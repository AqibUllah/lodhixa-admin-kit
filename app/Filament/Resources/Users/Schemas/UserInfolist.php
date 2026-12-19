<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Schemas;

use App\Support\Adminkit;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User details')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('avatar_path')
                            ->label('Profile photo')
                            ->disk('public')
                            ->circular()
                            ->height(64)
                            ->columnSpanFull(),
                        TextEntry::make('name'),
                        TextEntry::make('email')
                            ->copyable(),
                        TextEntry::make('roles.name')
                            ->label('Roles')
                            ->badge()
                            ->placeholder('No roles'),
                        IconEntry::make('is_active')
                            ->label('Active')
                            ->boolean(),
                        TextEntry::make('email_verified_at')
                            ->label('Email verified')
                            ->dateTime(Adminkit::dateFormat().' H:i')
                            ->placeholder('Not verified'),
                        TextEntry::make('last_login_at')
                            ->label('Last login')
                            ->dateTime(Adminkit::dateFormat().' H:i')
                            ->placeholder('Never'),
                        TextEntry::make('created_at')
                            ->label('Account created')
                            ->dateTime(Adminkit::dateFormat().' H:i'),
                    ]),
            ]);
    }
}
