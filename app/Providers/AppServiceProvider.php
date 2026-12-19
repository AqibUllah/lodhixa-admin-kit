<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (mixed $user, string $ability): ?bool {
            if (! $user instanceof User || ! str_contains($ability, '.')) {
                return null;
            }

            return $user->isSuperAdmin() ? true : null;
        });

        FilamentView::registerRenderHook(
            PanelsRenderHook::FOOTER,
            fn (): HtmlString => new HtmlString(view('filament.components.footer')->render()),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): HtmlString => new HtmlString(view('filament.components.brand-styles')->render()),
        );
    }
}
