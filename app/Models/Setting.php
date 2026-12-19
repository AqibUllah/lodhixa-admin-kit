<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Throwable;

#[Fillable([
    'app_name',
    'app_url',
    'app_description',
    'support_email',
    'footer_text',
    'footer_url',
    'logo_path',
    'favicon_path',
    'primary_color',
    'secondary_color',
    'default_theme',
    'sidebar_branding',
    'locale',
    'timezone',
    'date_format',
])]
class Setting extends Model
{
    use LogsActivity;

    public const CACHE_KEY = 'lodhixa.settings';

    protected $table = 'settings';

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'app_name' => config('lodhixa.name'),
            'app_url' => config('lodhixa.url'),
            'app_description' => config('lodhixa.tagline'),
            'support_email' => config('lodhixa.support_email'),
            'footer_text' => config('lodhixa.footer_text'),
            'footer_url' => config('lodhixa.footer_url'),
            'logo_path' => null,
            'favicon_path' => null,
            'primary_color' => config('lodhixa.primary_color'),
            'secondary_color' => config('lodhixa.secondary_color'),
            'default_theme' => config('lodhixa.default_theme'),
            'sidebar_branding' => true,
            'locale' => config('app.locale', 'en'),
            'timezone' => config('app.timezone', 'UTC'),
            'date_format' => config('lodhixa.date_format', 'M j, Y'),
        ];
    }

    public static function current(): self
    {
        try {
            $attributes = Cache::rememberForever(self::CACHE_KEY, function (): array {
                $record = static::query()->first();

                return $record?->getAttributes() ?? static::defaults();
            });
        } catch (Throwable) {
            $attributes = static::defaults();
        }

        $setting = new static;
        $setting->setRawAttributes($attributes, sync: true);

        return $setting;
    }

    public static function flushCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (Throwable) {
            // Cache is unavailable (e.g. before migrations); nothing to forget.
        }
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('settings')
            ->logOnly([
                'app_name',
                'app_url',
                'app_description',
                'support_email',
                'footer_text',
                'footer_url',
                'primary_color',
                'secondary_color',
                'default_theme',
                'sidebar_branding',
                'locale',
                'timezone',
                'date_format',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => "Settings {$eventName}");
    }

    protected static function booted(): void
    {
        static::saved(static fn () => static::flushCache());
        static::deleted(static fn () => static::flushCache());
    }

    protected function casts(): array
    {
        return [
            'sidebar_branding' => 'boolean',
        ];
    }
}
