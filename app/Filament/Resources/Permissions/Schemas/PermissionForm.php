<?php

declare(strict_types=1);

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Permission details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->regex('/^[a-z0-9_]+(\.[a-z0-9_]+)+$/')
                            ->unique(ignoreRecord: true)
                            ->helperText('Use the "group.action" format, for example "posts.publish".'),
                    ]),
            ]);
    }
}
