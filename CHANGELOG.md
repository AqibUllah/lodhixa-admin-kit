# Changelog

All notable changes to Lodhixa AdminKit are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-19

### Added

- Initial public release of Lodhixa AdminKit.
- Laravel 13 + Filament 5 administration starter kit with branded login, password reset, profile, and logout flows.
- Role-based access control with database-backed roles and permissions, seeded default roles, Super Admin protection, grouped permission UI, and role escalation guards.
- User management with avatar uploads, active status, role assignment, welcome notifications, and last-Super-Admin/self-delete protections.
- Database-backed application settings for branding, appearance, localization, footer, and read-only email status.
- Permission-aware dashboard widgets: stats overview, registrations chart, recent users, recent activity, quick actions, and system information.
- Database notification centre and `NotificationService` examples.
- Activity logging for users, roles, settings, posts, and categories with sensitive fields excluded.
- Example Blog module with posts, categories, publishing permissions, SEO fields, featured images, and published-only public routes.
- Artisan commands `adminkit:install` and `adminkit:create-admin`.
- Pest feature test suite covering authentication, authorization, settings safety, blog publishing, and activity logging.
- Open-source documentation: README, MIT license, contribution guide, security policy, and changelog.
