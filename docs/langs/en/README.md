# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](../../../LICENSE)

![PHP project template cover](../../assets/php-project-skeleton-readme-cover.png)

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | **English** | [Español](../es/README.md) | [中文](../zh/README.md) | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

<!-- skeleton-overview:start -->
A standalone `PHP` project template with `Composer`, `PSR-4` autoloading, `PHPUnit`, `PHPStan`, `PHP-CS-Fixer` and `GitHub Actions`. Choose the project type (`HTTP`, `CLI` or other) during development; no application entry point is supplied.
<!-- skeleton-overview:end -->

## Requirements

- Runtime: `PHP 8.3–8.6`.
- Full checks: `PHP 8.5`, `Composer 2` and required development extensions (`DOM`, `XML`, `XMLWriter`, `mbstring`, `tokenizer`, `ctype`, `filter` and `iconv`).
- Local coverage requires `Xdebug` or `PCOV`.

## Quick start

<!-- skeleton-clone:start -->
**Creating a new project?** Follow the [step-by-step guide](getting-started.md): Local-first or GitHub-first, preview, apply, cleanup and GitHub settings. The commands below are only for checking the template itself.

Clone the template to check its infrastructure.

```bash
# Clone the repository
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# Enter the project directory
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# Install the locked versions
composer install

# Run all quality checks
composer check
```

## Example API

`Example::repeat()` repeats a string 0 to 10 times inclusive. Counts outside this range throw `InvalidArgumentException`. This is a replaceable example, not the future project’s domain logic.

```bash
# Run the example through Composer autoloading
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

Expected output:

```text
ababab
```

## Documentation

- [Creating a project](getting-started.md)
- [Development](development.md)
- [Contributing](CONTRIBUTING.md)
- [Security policy](SECURITY.md)

## Feedback

- Reproducible bugs: [GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues).
- Questions and ideas: [GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions).

---

<p align="center">
  If the project was useful, star it on GitHub so other developers can find it more easily. 🤘
</p>
