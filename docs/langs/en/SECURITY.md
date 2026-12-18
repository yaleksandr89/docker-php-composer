# Security policy

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/SECURITY.md) | **English** | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/SECURITY.md) |

<!-- skeleton-security:start -->
No stable releases are published yet; reports are accepted for the current default branch.

The actual security boundary is local file initialization and the supply chain (`Composer`, `CI` and source).

Run the initializer only in a trusted, not yet initialized copy of the template.

## Reporting a vulnerability

Use the [private vulnerability reporting form](https://github.com/yaleksandr89/php-project-skeleton/security/advisories/new) if available.

If the form is unavailable, request a private channel in a public issue without technical details.

Include in your report:

- commit SHA;
- `PHP` version and operating system;
- impact;
- minimal reproduction using synthetic data;
- expected and actual behavior.

Do not send tokens, private files or exploits.

Coordinate disclosure with the maintainer; no fixed SLA or bounty is promised.
<!-- skeleton-security:end -->
