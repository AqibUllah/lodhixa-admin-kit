<?php

declare(strict_types=1);

namespace App\Filament\Resources\ActivityLogs\Schemas;

use App\Models\Activity;
use App\Support\Adminkit;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Activity details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('log_name')
                            ->label('Log')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('event')
                            ->badge()
                            ->placeholder('—'),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                        TextEntry::make('causer.name')
                            ->label('Causer')
                            ->placeholder('System'),
                        TextEntry::make('subject_type')
                            ->label('Subject type')
                            ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—'),
                        TextEntry::make('subject_id')
                            ->label('Subject ID')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Timestamp')
                            ->dateTime(Adminkit::dateFormat().' H:i:s'),
                        TextEntry::make('properties')
                            ->label('Properties')
                            ->state(fn (Activity $record): string => $record->properties?->isNotEmpty()
                                ? (string) json_encode($record->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : '—')
                            ->fontFamily('mono')
                            ->columnSpanFull(),
                        TextEntry::make('attribute_changes')
                            ->label('Attribute changes')
                            ->state(fn (Activity $record): string => $record->attribute_changes?->isNotEmpty()
                                ? (string) json_encode($record->attribute_changes->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                : '—')
                            ->fontFamily('mono')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
