<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Support\Adminkit;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivityTable extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('activity_logs.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent activity')
            ->description('The latest administrative changes')
            ->query(Activity::query()->with(['causer', 'subject'])->latest()->limit(6))
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime(Adminkit::dateFormat().' H:i')
                    ->sortable(false),
                TextColumn::make('log_name')
                    ->label('Log')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('description')
                    ->wrap(),
                TextColumn::make('causer.name')
                    ->label('Causer')
                    ->placeholder('System'),
            ])
            ->paginated(false)
            ->emptyStateHeading('No activity recorded')
            ->emptyStateDescription('Administrative changes will appear here as they happen.')
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentList);
    }
}
