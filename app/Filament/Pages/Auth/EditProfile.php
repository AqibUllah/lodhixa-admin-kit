<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Support\Adminkit;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile')
                    ->description('Update your account details and profile photo.')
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
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                    ]),
                Section::make('Password')
                    ->description('Leave these fields blank to keep your current password.')
                    ->schema([
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent(),
                    ]),
                Section::make('Account')
                    ->schema([
                        Placeholder::make('created_at')
                            ->label('Account created')
                            ->content(fn (): string => $this->getUser()->created_at?->format(Adminkit::dateFormat()) ?? '—'),
                        Placeholder::make('last_login_at')
                            ->label('Last login')
                            ->content(function (): string {
                                $user = $this->getUser();

                                return $user instanceof User && $user->last_login_at
                                    ? $user->last_login_at->format(Adminkit::dateFormat().' H:i')
                                    : '—';
                            }),
                    ]),
            ]);
    }
}
