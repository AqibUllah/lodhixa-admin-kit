<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Schemas;

use App\Enums\PostStatus;
use App\Support\Adminkit;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Post details')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('featured_image')
                            ->label('Featured image')
                            ->disk('public')
                            ->columnSpanFull(),
                        TextEntry::make('title')
                            ->columnSpanFull(),
                        TextEntry::make('slug')
                            ->copyable(),
                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (PostStatus|string $state): string => $state instanceof PostStatus ? $state->label() : PostStatus::from($state)->label())
                            ->color(fn (PostStatus|string $state): string => $state instanceof PostStatus ? $state->color() : PostStatus::from($state)->color()),
                        TextEntry::make('category.name')
                            ->label('Category')
                            ->placeholder('Uncategorized'),
                        TextEntry::make('author.name')
                            ->label('Author')
                            ->placeholder('—'),
                        TextEntry::make('published_at')
                            ->label('Publication date')
                            ->dateTime(Adminkit::dateFormat().' H:i')
                            ->placeholder('Not scheduled'),
                        TextEntry::make('excerpt')
                            ->columnSpanFull(),
                        TextEntry::make('content')
                            ->html()
                            ->columnSpanFull(),
                        TextEntry::make('seo_title')
                            ->label('SEO title')
                            ->placeholder('—'),
                        TextEntry::make('seo_description')
                            ->label('SEO description')
                            ->placeholder('—'),
                        TextEntry::make('updated_at')
                            ->label('Last updated')
                            ->dateTime(Adminkit::dateFormat().' H:i'),
                    ]),
            ]);
    }
}
