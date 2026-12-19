# Contributing to Lodhixa AdminKit

Thank you for considering a contribution. Please follow these guidelines to keep the project consistent and easy to review.

## Getting started

1. Fork the repository and create a feature branch from `main`.
2. Run `composer run setup` to configure the project.
3. Create an administrator with `php artisan adminkit:create-admin`.
4. Make your changes and add or update tests where appropriate.

## Development standards

- Follow existing Laravel, Filament 5, and project conventions; reuse existing components before creating new ones.
- Use PHP 8 constructor property promotion, explicit return types, and type hints.
- Use Filament's schema, table, action, and infolist APIs consistently with the existing resources.
- Keep authorization rules in policies and enforce sensitive protections server-side.
- Do not log or display secrets, passwords, or sensitive configuration values.
- Keep branding centralized through `App\Support\Adminkit`, `config/lodhixa.php`, and the settings page where possible.
- Add database migrations for schema changes and update factories/seeders when relevant.

## Tests and formatting

Before opening a pull request:

```bash
vendor/bin/pint
php artisan test --compact
npm run build
```

- Add feature tests for new behavior, authorization boundaries, and regressions.
- Use factories instead of manually creating models in tests where possible.
- Do not include unrelated formatting changes in a feature pull request.

## Pull requests

- Keep pull requests focused on a single concern.
- Describe the problem, the solution, and how you tested it.
- Update `README.md` or `CHANGELOG.md` when user-facing behavior or setup steps change.
- Link related issues when available.

## Reporting bugs and security issues

- Use the issue tracker for bugs and feature requests. Include reproduction steps and environment details.
- Do **not** report security vulnerabilities through public issues. Follow [SECURITY.md](SECURITY.md).

## Code of conduct

Be respectful, constructive, and inclusive. Harassment or abusive behavior is not tolerated.
