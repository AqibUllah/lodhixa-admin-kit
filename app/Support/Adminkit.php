<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Setting;
use Filament\Enums\ThemeMode;
use Illuminate\Support\Facades\Storage;

final class Adminkit
{
    public static function settings(): Setting
    {
        return Setting::current();
    }

    public static function name(): string
    {
        return (string) (self::settings()->app_name ?: config('lodhixa.name'));
    }

    public static function url(): string
    {
        return (string) (self::settings()->app_url ?: config('lodhixa.url'));
    }

    public static function description(): string
    {
        return (string) (self::settings()->app_description ?: config('lodhixa.tagline'));
    }

    public static function supportEmail(): ?string
    {
        $email = self::settings()->support_email;

        return filled($email) ? (string) $email : null;
    }

    public static function primaryColor(): string
    {
        return self::normalizeHex(self::settings()->primary_color, config('lodhixa.primary_color', '#4f46e5'));
    }

    public static function secondaryColor(): string
    {
        return self::normalizeHex(self::settings()->secondary_color, config('lodhixa.secondary_color', '#0ea5e9'));
    }

    public static function logoUrl(): ?string
    {
        $path = self::settings()->logo_path;

        return filled($path) ? Storage::disk('public')->url($path) : null;
    }

    public static function faviconUrl(): ?string
    {
        $path = self::settings()->favicon_path;

        return filled($path) ? Storage::disk('public')->url($path) : null;
    }

    public static function footerText(): string
    {
        return (string) (self::settings()->footer_text ?: config('lodhixa.footer_text'));
    }

    public static function footerUrl(): ?string
    {
        $url = self::settings()->footer_url;

        return filled($url) ? (string) $url : null;
    }

    public static function sidebarBranding(): bool
    {
        return (bool) self::settings()->sidebar_branding;
    }

    public static function dateFormat(): string
    {
        return (string) (self::settings()->date_format ?: 'M j, Y');
    }

    public static function locale(): string
    {
        return (string) (self::settings()->locale ?: config('app.locale', 'en'));
    }

    public static function timezone(): string
    {
        return (string) (self::settings()->timezone ?: config('app.timezone', 'UTC'));
    }

    public static function themeMode(): ThemeMode
    {
        return match (self::settings()->default_theme) {
            'light' => ThemeMode::Light,
            'dark' => ThemeMode::Dark,
            default => ThemeMode::System,
        };
    }

    private static function normalizeHex(?string $value, ?string $fallback): string
    {
        $fallback = $fallback ?? '#4f46e5';

        if (is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1) {
            return $value;
        }

        return $fallback;
    }
}
