<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Support\Adminkit;
use Composer\InstalledVersions;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;
use Throwable;

class SystemInfoWidget extends Widget
{
    protected string $view = 'filament.widgets.system-info';

    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 1;

    public static function canView(): bool
    {
        return auth()->user()?->hasAdminPermission('dashboard.view') ?? false;
    }

    /**
     * @return array<string, string>
     */
    protected function getViewData(): array
    {
        return [
            'items' => [
                'Application' => Adminkit::name(),
                'Environment' => app()->environment(),
                'PHP' => PHP_VERSION,
                'Laravel' => app()->version(),
                'Filament' => $this->packageVersion('filament/filament'),
                'Database' => (string) DB::connection()->getDriverName(),
                'Timezone' => Adminkit::timezone(),
                'Locale' => Adminkit::locale(),
            ],
        ];
    }

    private function packageVersion(string $package): string
    {
        try {
            return InstalledVersions::getPrettyVersion($package) ?? 'Unknown';
        } catch (Throwable) {
            return 'Unknown';
        }
    }
}
