<?php

declare(strict_types=1);

namespace App\Filament\Resources\Blog\Posts\Schemas;

use App\Enums\PostStatus;
use App\Models\Post;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Content')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state, ?Post $record): void {
                                if (filled($state)) {
                                    $set('slug', Post::generateUniqueSlug($state, $record?->getKey()));
                                }
                            })
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Generated from the title. You can adjust it before saving.'),
                        Textarea::make('excerpt')
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->columnSpanFull(),
                        FileUpload::make('featured_image')
                            ->label('Featured image')
                            ->image()
                            ->disk('public')
                            ->directory('posts')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Publishing')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options(PostStatus::options())
                            ->default(PostStatus::Draft->value)
                            ->required()
                            ->native(false)
                            ->disabled(fn (): bool => ! (auth()->user()?->hasAdminPermission('posts.publish') ?? false))
                            ->helperText(fn (): ?string => ! (auth()->user()?->hasAdminPermission('posts.publish') ?? false)
                                ? 'You need the "publish posts" permission to publish content.'
                                : null),
                        DateTimePicker::make('published_at')
                            ->label('Publication date')
                            ->seconds(false)
                            ->helperText('Leave empty to publish immediately when the status is Published.'),
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('author_id')
                            ->label('Author')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn (): ?int => auth()->id()),
                    ]),
                Section::make('SEO')
                    ->description('Optional search engine metadata.')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('SEO title')
                            ->maxLength(255),
                        Textarea::make('seo_description')
                            ->label('SEO description')
                            ->rows(2)
                            ->maxLength(500),
                    ]),
            ]);
    }
}
