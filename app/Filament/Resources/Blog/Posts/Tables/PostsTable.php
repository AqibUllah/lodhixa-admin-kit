<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Tables;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Support\Adminkit;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('')
                    ->disk('public')
                    ->height(40)
                    ->rounded(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn (Post $record): ?string => $record->excerpt ? Str::limit($record->excerpt, 70) : null),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('gray')
                    ->placeholder('Uncategorized'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (PostStatus|string $state): string => $state instanceof PostStatus ? $state->label() : PostStatus::from($state)->label())
                    ->color(fn (PostStatus|string $state): string => $state instanceof PostStatus ? $state->color() : PostStatus::from($state)->color()),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Publication date')
                    ->dateTime(Adminkit::dateFormat().' H:i')
                    ->placeholder('Not published')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime(Adminkit::dateFormat())
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(PostStatus::options()),
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords('delete'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
