# Security Policy

## Supported versions

| Version | Supported |
| --- | --- |
| 1.x | Yes |

## Reporting a vulnerability

Please do not open public issues for security vulnerabilities. Instead, report them privately to **security@lodhixa.com**.

Include as much of the following as possible:

- A description of the vulnerability and its potential impact.
- Steps to reproduce the issue.
- Affected versions and environment details (PHP, Laravel, Filament).
- Any proof-of-concept code or screenshots, if applicable.

We will acknowledge your report as soon as possible and keep you updated on the remediation progress. Please allow reasonable time for a fix to be released before publicly disclosing the vulnerability.

## Security design notes

- Admin resources are protected by policies and permission checks, in addition to panel authentication.
- The Super Admin bypass applies to dotted permission checks only; destructive safeguards remain enforced in policies.
- Passwords and tokens are hidden from serialization, hashed, and excluded from activity logs.
- Sensitive mail credentials are never rendered on the settings page.
- Public blog routes only expose published posts with a past or empty publication date.
