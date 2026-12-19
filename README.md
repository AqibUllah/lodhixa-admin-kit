# Lodhixa AdminKit

**Your foundation for building better applications.**

Lodhixa AdminKit is a production-ready Laravel 13 + Filament 5 administration starter kit. It gives you a secure, polished admin panel with role-based access control, user management, application settings, activity logs, notifications, profile management, a permission-aware dashboard, and an example Blog module — so you can spend your time building your product instead of rebuilding admin scaffolding.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5-F59E0B)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Pest](https://img.shields.io/badge/Tests-Pest-22C55E)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](#license)

![Lodhixa AdminKit dashboard](public/img.png)

## Table of contents

- [Features](#features)
- [Tech stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Branding and settings](#branding-and-settings)
- [Permissions and roles](#permissions-and-roles)
- [Dashboard](#dashboard)
- [Notifications](#notifications)
- [Activity logs](#activity-logs)
- [Blog module](#blog-module)
- [Artisan commands](#artisan-commands)
- [Testing and code style](#testing-and-code-style)
- [Project structure](#project-structure)
- [Security](#security)
- [Removing the example blog module](#removing-the-example-blog-module)
- [Contributing](#contributing)
- [License](#license)

## Features

- **Authentication** — branded Filament login, password reset flow, active-account enforcement, last login tracking, and secure logout.
- **Role-based access control** — Spatie Laravel Permission with database-backed roles and permissions, a permission matrix UI, and a Super Admin role.
- **User management** — create, edit, view, activate/deactivate, and delete users; assign roles from the UI; upload avatars; send welcome notifications.
- **Roles and permissions management** — grouped permission checkboxes, role usage counts, and protections for the Super Admin role.
- **Account protections** — the last Super Admin cannot be deactivated, deleted, or stripped of the Super Admin role; users cannot delete themselves; non-super admins cannot edit Super Admins or assign the Super Admin role.
- **Application settings** — database-backed branding, appearance, localization, and read-only mail status, all editable from the admin panel.
- **Polished Filament panel** — branded login, sidebar logo, footer, custom theme, dark mode, theme switcher, collapsible sidebar, and unsaved-changes alerts.
- **Permission-aware dashboard** — real database stats, a 12-month registration chart, recent users, recent activity, quick actions, and system information widgets.
- **User profile** — avatar upload, password change with current-password verification, and account details.
- **Database notifications** — notification centre in the top bar plus a `NotificationService` example for sending notifications.
- **Activity logging** — audit trail for users, roles, settings, posts, and categories with sensitive values excluded.
- **Example Blog module** — posts, categories, rich text content, featured images, SEO fields, draft/published statuses, publishing permission, and public published-only routes.
- **Production-minded defaults** — policies, form validation, authorization checks, eager loading, cached settings, factories, seeders, and a comprehensive Pest test suite.
- **Open-source ready** — MIT license, contribution guide, security policy, changelog, and installation command.

## Tech stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 13 |
| Admin panel | Filament 5 |
| Authorization | `spatie/laravel-permission` |
| Audit log | `spatie/laravel-activitylog` |
| Frontend build | Vite + Tailwind CSS 4 |
| Tests | Pest 5 |
| Code style | Laravel Pint |

## Requirements

- PHP 8.3 or newer (PHP 8.4 recommended)
- Composer 2
- Node.js 20+ and npm
- SQLite, MySQL, MariaDB, or PostgreSQL

## Installation

### Quick start

Run the setup script from the repository root:

```bash
composer run setup
```

This installs PHP and JavaScript dependencies, creates `.env` and the SQLite database if needed, generates the app key, runs migrations, seeds roles and permissions, links storage, and builds frontend assets.

Create your first Super Admin:

```bash
php artisan adminkit:create-admin
```

Start the development server:

```bash
composer run dev
```

Visit `/` and sign in with your administrator account. The admin panel is served from the root URL; the example public blog lives at `/blog`.

### Manual installation

```bash
composer install
cp .env.example .env
php artisan key:generate

# SQLite (default)
touch database/database.sqlite

# Or configure MySQL/PostgreSQL in .env and run:
# php artisan adminkit:install

php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan storage:link
php artisan adminkit:create-admin

npm install
npm run build
```

For local development run `composer run dev` (or `php artisan serve` and `npm run dev` in separate terminals).

### Non-interactive admin creation

```bash
php artisan adminkit:create-admin \
  --name="Admin User" \
  --email="admin@example.com" \
  --password="a-strong-password"

# Update an existing user instead of failing
php artisan adminkit:create-admin --name="Admin User" --email="admin@example.com" --password="new-password" --update
```

## Branding and settings

Branding is centralized and can be overridden in three layers:

1. **Environment variables** — see `.env.example` for `LODHIXA_*` keys.
2. **Config file** — `config/lodhixa.php` provides fallbacks.
3. **Admin panel** — **Administration → Settings** stores overrides in the `settings` table (requires `settings.view`, saving requires `settings.update`).

Settings include application name, URL, description, support email, logo, favicon, primary/secondary brand colors, default theme, sidebar branding, locale, timezone, date format, footer text/link, and a read-only mail configuration summary. Mail credentials are never displayed in the UI.

Settings are cached and automatically flushed when saved or updated.

## Permissions and roles

Permissions use a `group.action` naming convention (for example `users.view`, `posts.publish`) and are grouped in the UI automatically.

Seeded roles:

| Role | Description |
| --- | --- |
| **Super Admin** | Full access. Cannot be deleted or lose its last member. |
| **Admin** | Manages users, roles, settings, activity logs, and blog content. |
| **Manager** | Manages users (no delete), views roles and activity logs, manages blog content. |
| **Editor** | Manages blog content and categories, including publishing. |
| **User** | Dashboard access only. |

Key protections:

- A gate bypass grants Super Admins every dotted permission, while **policies still enforce** last-Super-Admin, self-delete, and Super Admin role protections.
- Users without `dashboard.view` cannot access the admin panel.
- Resource navigation and dashboard widgets are permission-aware.
- The Super Admin role cannot be deleted or edited by non-super admins.
- Editors without `posts.publish` cannot publish or schedule posts, even via direct form input.

You can edit role permissions from **Administration → Roles** and manage permissions from **Administration → Permissions**.

## Dashboard

The dashboard is composed of auto-discovered widgets in `app/Filament/Widgets`:

- **Stats overview** — total, active, and inactive users, roles, and permissions (each stat respects the relevant permission).
- **Registrations chart** — 12-month user registration trend using a driver-aware SQL grouping.
- **Recent users** — latest accounts with roles and active status (`users.view`).
- **Recent activity** — latest audit entries (`activity_logs.view`).
- **Quick actions** — permission-filtered shortcuts.
- **System information** — runtime and environment details.

## Notifications

`App\Services\NotificationService` provides examples for sending Filament database notifications:

```php
use App\Services\NotificationService;

app(NotificationService::class)->sendToUser(
    user: $user,
    title: 'Invoice paid',
    body: 'Invoice #1042 has been paid.',
    level: 'success', // info, success, warning, danger
);
```

Welcome notifications are sent automatically when a user is created in the admin panel.

## Activity logs

Users, roles, settings, posts, and categories record meaningful changes using `spatie/laravel-activitylog`. Passwords, remember tokens, and other sensitive fields are explicitly excluded from logged attributes. Activity logs are view-only in the admin panel (`activity_logs.view`).

## Blog module

The example module demonstrates a complete content workflow:

- **Posts** with title, automatic unique slug, excerpt, rich text content, featured image, category, author, status, publication date, and SEO metadata.
- **Categories** with automatic unique slug.
- **Publishing controls** — only users with `posts.publish` can publish; others save as drafts and cannot change status on existing posts.
- **Public frontend** — `/blog` and `/blog/{slug}` expose only published posts whose `published_at` is in the past. Drafts and future-scheduled posts return 404 or are omitted from listings.

The module is intentionally small and easy to remove or extend; see [Removing the example blog module](#removing-the-example-blog-module).

## Artisan commands

| Command | Purpose |
| --- | --- |
| `php artisan adminkit:install` | Run migrations, link storage, seed roles/permissions, optionally create an admin. |
| `php artisan adminkit:create-admin` | Create or update a Super Admin (`--name`, `--email`, `--password`, `--update`). |

## Testing and code style

```bash
php artisan test --compact
# or
vendor/bin/pest
```

Format modified PHP files:

```bash
vendor/bin/pint
```

The feature test suite covers authentication, password reset privacy, user management, role escalation guards, last-Super-Admin protections, settings and secret exposure, blog publishing rules, public visibility, and activity log safety.

## Project structure

```text
app/
├── Console/Commands/            # adminkit:install, adminkit:create-admin
├── Enums/                       # PostStatus
├── Filament/
│   ├── Pages/                   # Login, EditProfile, ManageSettings
│   ├── Resources/               # Users, Roles, Permissions, ActivityLogs, Blog
│   └── Widgets/                 # Dashboard widgets
├── Http/
│   ├── Controllers/             # Public BlogController
│   └── Middleware/              # ApplyApplicationSettings
├── Models/                      # User, Role, Permission, Setting, Activity, Post, Category
├── Policies/                    # Authorization rules
├── Providers/                   # App + AdminPanelProvider
├── Services/                    # NotificationService
└── Support/                     # Adminkit branding, DatabaseDate helper
config/lodhixa.php               # Branding defaults, permission catalogue, seeded roles
database/
├── factories/                   # User, Category, Post factories
├── migrations/                  # Admin, settings, notifications, blog tables
└── seeders/                     # RolesAndPermissionsSeeder
resources/
├── css/filament/admin/theme.css # Custom Filament theme
├── views/blog/                  # Public blog views
├── views/filament/              # Footer, brand styles, widgets, settings page
└── views/welcome.blade.php
routes/web.php                   # Public blog routes
tests/Feature/                   # Pest feature tests
```

## Security

- All admin resources are protected by policies and permission checks.
- Super Admin safeguards are enforced server-side, including last-admin protection.
- Passwords are hashed, hidden from serialization, and excluded from activity logs.
- Settings pages never expose mail passwords or usernames.
- Public blog routes only expose published, past-dated posts.
- Session, cache, and queue tables use the database driver by default.

Report vulnerabilities responsibly as described in [SECURITY.md](SECURITY.md).

## Removing the example blog module

If you do not need the Blog example:

1. Delete `app/Http/Controllers/BlogController.php`, `resources/views/blog/`, and the blog routes in `routes/web.php`.
2. Delete `app/Filament/Resources/Blog/`.
3. Delete `app/Models/Post.php`, `app/Models/Category.php`, `app/Enums/PostStatus.php`, `app/Policies/PostPolicy.php`, `app/Policies/CategoryPolicy.php`, `database/factories/PostFactory.php`, `database/factories/CategoryFactory.php`, and the blog migration (`*create_blog_tables.php`).
4. Remove the `Blog` permission group from `config/lodhixa.php` and `posts.*` / `categories.*` references from `config/lodhixa.php` roles, then reseed or manage roles from the UI.
5. Remove blog-related tests and any blog widgets or links (`QuickActionsWidget`).
6. Run `php artisan migrate:fresh --seed` in development, or add a migration to drop the `posts` and `categories` tables in production.

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request.

## License

Lodhixa AdminKit is open-source software licensed under the [MIT license](LICENSE).

Built with care by [Lodhixa](https://lodhixa.com). Visit the project page at [lodhixa.com/open-source/laravel-filament-adminkit](https://lodhixa.com/open-source/laravel-filament-adminkit).
