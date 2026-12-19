<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Adminkit;
use App\Support\DatabaseDate;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RegistrationsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'User registrations';

    protected ?string $description = 'New accounts created over the last 12 months';

    protected int|string|array $columnSpan = 'full';

    protected ?string $emptyStateHeading = 'No registrations yet';

    protected ?string $emptyStateDescription = 'User registrations will appear here once accounts are created.';

    protected string|\BackedEnum|null $emptyStateIcon = Heroicon::OutlinedChartBar;

    protected ?string $maxHeight = '250px';

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('dashboard.view') ?? false;
    }

    protected function getData(): array
    {
        $start = now()->startOfMonth()->subMonths(11);

        $expression = DatabaseDate::monthExpression('created_at');

        $counts = DB::table('users')
            ->where('created_at', '>=', $start)
            ->selectRaw("{$expression} as month, count(*) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        if ((int) $counts->sum() === 0) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $labels = [];
        $data = [];

        foreach (range(0, 11) as $offset) {
            $month = $start->copy()->addMonths($offset);
            $key = $month->format('Y-m');

            $labels[] = $month->format('M Y');
            $data[] = (int) ($counts[$key] ?? 0);
        }

        $primary = Adminkit::primaryColor();

        return [
            'datasets' => [
                [
                    'label' => 'Registrations',
                    'data' => $data,
                    'borderColor' => $primary,
                    'backgroundColor' => $primary.'26',
                    'pointBackgroundColor' => $primary,
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
