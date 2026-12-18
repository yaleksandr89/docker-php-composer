# Contributing

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/CONTRIBUTING.md) | **English** | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/CONTRIBUTING.md) |

Report bugs in [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues); for vulnerabilities follow the [security policy](https://github.com/yaleksandr89/php-project-skeleton/security/policy).

## Before opening a PR

- Discuss substantial API, compatibility, dependency and security changes first.
- Create a task branch and use signed Conventional Commits with Russian descriptions.
- Before a PR review the full diff, run `composer check` and `git diff --check`, and report actual results and limitations.
- Sync all six locales; use synthetic data only.
- Do not disclose secrets or vulnerability details in public issues.

See [Development](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/development.md) for commands and coding requirements.

```bash
# Install the locked versions
composer install

# Run all quality checks
composer check

# Check for whitespace errors
git diff --check
```
