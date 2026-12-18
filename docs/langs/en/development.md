# Development

## Development environment

Run commands from the repository root.

- Track `composer.lock` in Git; generate it on `PHP 8.5`.
- CI resolves fresh dependencies on `PHP 8.3–8.6` on `Linux` and `Windows`.
- `PHPStan` targets `PHP 8.3`; `PHPUnit 12` and `PHPUnit 13` share the test suite.

> [!NOTE]
> Before updating tools, check [official PHP-CS-Fixer support](https://cs.symfony.com/) for the latest stable `PHP`. The full quality gate currently runs on `PHP 8.5`. Do not bypass the formatter version check or use `--ignore-platform-reqs`.

## Commands

```bash
# Install the locked versions
composer install

# Run PHPUnit
composer test

# Run PHPStan
composer analyse

# Check code style
composer cs:check

# Run all quality checks
composer check
```

## Files and checks

- `composer cs:fix` changes source files; `composer update` changes `composer.lock` and `vendor/`.
- `composer coverage` requires a coverage driver and writes its report to `.build/`. Do not upload it to external services.
- Do not commit `vendor/`, `.build/` or secrets.

When replacing `Example`, update the runtime smoke test in `.github/workflows/ci.yml`. When adding runtime dependencies, verify installation without dev dependencies.

## Coding rules

- Follow `PER-CS 3.1` and `PSR-1`; enable `strict_types`.
- Use native types, English identifiers and explicit error handling.
- Write meaningful comments in Russian (`RU:`), followed by equivalent English (`EN:`).
- Keep the core framework-independent; add dependencies and architecture only when needed.
- Write deterministic tests for normal behavior, errors and regressions.
