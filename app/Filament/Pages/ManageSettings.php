<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Models\User;
use App\Services\NotificationService;
use App\Support\Adminkit;
use DateTimeZone;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Application settings';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAdminPermission('settings.view') ?? false;
    }

    public function mount(): void
    {
        $setting = Setting::current();

        $attributes = $setting->attributesToArray();

        // Ensure defaults are present even when no settings row exists yet.
        $this->form->fill(array_merge(Setting::defaults(), $attributes));
    }

    public function form(Schema $schema): Schema
    {
        $timezones = collect(DateTimeZone::listIdentifiers())
            ->mapWithKeys(fn (string $timezone): array => [$timezone => $timezone])
            ->all();

        return $schema
            ->components([
                Form::make([
                    Tabs::make('Settings tabs')
                        ->persistTabInQueryString()
                        ->tabs([
                            Tab::make('General')
                                ->icon(Heroicon::OutlinedCog6Tooth)
                                ->schema([
                                    TextInput::make('app_name')
                                        ->label('Application name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('app_url')
                                        ->label('Application URL')
                                        ->url()
                                        ->maxLength(255)
                                        ->placeholder('https://example.com'),
                                    Textarea::make('app_description')
                                        ->label('Application description')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),
                                    TextInput::make('support_email')
                                        ->label('Support email')
                                        ->email()
                                        ->maxLength(255),
                                    TextInput::make('footer_text')
                                        ->label('Footer text')
                                        ->maxLength(255),
                                    TextInput::make('footer_url')
                                        ->label('Footer link')
                                        ->url()
                                        ->maxLength(255)
                                        ->helperText('Leave empty to display the footer text without a link.'),
                                    FileUpload::make('logo_path')
                                        ->label('Logo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding')
                                        ->visibility('public')
                                        ->maxSize(2048)
                                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml']),
                                    FileUpload::make('favicon_path')
                                        ->label('Favicon')
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding')
                                        ->visibility('public')
                                        ->maxSize(1024)
                                        ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml']),
                                ])
                                ->columns(2),
                            Tab::make('Appearance')
                                ->icon(Heroicon::OutlinedSwatch)
                                ->schema([
                                    ColorPicker::make('primary_color')
                                        ->label('Primary brand color')
                                        ->required()
                                        ->regex('/^#[0-9a-fA-F]{6}$/'),
                                    ColorPicker::make('secondary_color')
                                        ->label('Secondary brand color')
                                        ->required()
                                        ->regex('/^#[0-9a-fA-F]{6}$/'),
                                    Select::make('default_theme')
                                        ->label('Default theme')
                                        ->options([
                                            'system' => 'Follow system',
                                            'light' => 'Light',
                                            'dark' => 'Dark',
                                        ])
                                        ->required()
                                        ->native(false),
                                    Toggle::make('sidebar_branding')
                                        ->label('Show brand in sidebar')
                                        ->helperText('When disabled, the brand logo in the sidebar is hidden.'),
                                ])
                                ->columns(2),
                            Tab::make('Localization')
                                ->icon(Heroicon::OutlinedGlobeAlt)
                                ->schema([
                                    Select::make('locale')
                                        ->label('Default locale')
                                        ->options([
                                            'en' => 'English',
                                            'es' => 'Spanish',
                                            'fr' => 'French',
                                            'de' => 'German',
                                            'pt' => 'Portuguese',
                                            'ar' => 'Arabic',
                                            'ur' => 'Urdu',
                                        ])
                                        ->required()
                                        ->native(false),
                                    Select::make('timezone')
                                        ->label('Timezone')
                                        ->options($timezones)
                                        ->required()
                                        ->searchable()
                                        ->native(false),
                                    TextInput::make('date_format')
                                        ->label('Date format')
                                        ->required()
                                        ->maxLength(50)
                                        ->helperText('PHP date format used for displayed dates, for example: M j, Y'),
                                ])
                                ->columns(2),
                            Tab::make('Email')
                                ->icon(Heroicon::OutlinedEnvelope)
                                ->schema([
                                    Section::make('Email configuration status')
                                        ->description('Read-only status of the mail configuration. Sensitive values are never displayed.')
                                        ->schema([
                                            Placeholder::make('mailer')
                                                ->label('Mailer')
                                                ->content(fn (): string => (string) config('mail.default', 'log')),
                                            Placeholder::make('mail_from_address')
                                                ->label('From address')
                                                ->content(fn (): string => (string) config('mail.from.address', 'Not configured')),
                                            Placeholder::make('mail_from_name')
                                                ->label('From name')
                                                ->content(fn (): string => (string) config('mail.from.name', 'Not configured')),
                                            Placeholder::make('mail_scheme')
                                                ->label('Transport')
                                                ->content(fn (): string => (string) (config('mail.mailers.smtp.scheme') ?: 'default')),
                                        ])
                                        ->columns(2)
                                        ->columnSpanFull(),
                                ]),
                        ])
                        ->columnSpanFull(),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ])->alignment(Alignment::End),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('testNotification')
                ->label('Send test notification')
                ->icon(Heroicon::OutlinedBellAlert)
                ->color('gray')
                ->action(function (): void {
                    $user = auth()->user();

                    if ($user instanceof User) {
                        app(NotificationService::class)->sendToUser(
                            user: $user,
                            title: 'Test notification',
                            body: 'Notifications are working. This message is stored in your notification centre.',
                            level: 'info',
                        );
                    }

                    Notification::make()
                        ->success()
                        ->title('Test notification sent')
                        ->body('Open the notification bell in the top bar to view it.')
                        ->send();
                }),
        ];
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->hasAdminPermission('settings.update') ?? false, 403);

        $data = $this->form->getState();

        $setting = Setting::query()->first() ?? new Setting;

        $previousLogo = $setting->logo_path;
        $previousFavicon = $setting->favicon_path;

        $setting->fill($data);
        $setting->save();

        Setting::flushCache();

        if (filled($previousLogo) && $previousLogo !== $setting->logo_path) {
            Storage::disk('public')->delete($previousLogo);
        }

        if (filled($previousFavicon) && $previousFavicon !== $setting->favicon_path) {
            Storage::disk('public')->delete($previousFavicon);
        }

        $this->form->fill(array_merge(Setting::defaults(), $setting->refresh()->attributesToArray()));

        Notification::make()
            ->success()
            ->title('Settings saved')
            ->body('Your changes have been applied.')
            ->send();
    }

    public function getSubheading(): ?string
    {
        return 'Manage branding, appearance, localization and email status for '.Adminkit::name().'.';
    }
}
