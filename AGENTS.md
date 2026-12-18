# PHP Project Skeleton: repository agent contract

## Purpose and compatibility

- `yaleksandr89/php-project-skeleton` is a GitHub template for standalone PHP projects, not a published library. `Example` is replaceable sample code, not a permanent domain API. Read the actual code, tests and Russian canonical docs before changing it.
- Runtime PHP `>=8.3 <8.7`, development target PHP 8.6. Verify the latest stable PHP before new work; changing the support floor requires owner approval. Use PSR-4, PHP-FIG PER Coding Style 3.1 and PSR-1, `declare(strict_types=1)`, native types, explicit errors and English identifiers. Keep syntax compatible with PHP 8.3 (including parentheses around dereferenced new expressions).
- Framework-agnostic core; zero runtime dependencies by default. Use constructor injection and composition root at the application boundary when needed, `final` for leaf classes and `readonly` for immutable state. No speculative abstractions, framework integrations, storage, queues, HTTP/CLI entry points, Docker or telemetry. New dependencies require owner approval and evidence of source, maintenance, compatibility, security and necessity.
- Meaningful PHP comments and PHPDoc: all `RU:` lines followed by equivalent `EN:` lines; machine-readable tags once. Avoid comments duplicating signatures. Resolve conflicts between normative standard and executable formatter, not by silently changing either.
- The Composer type is `project`. This template defines no application entry point, HTTP contract or CLI command; choose those only when the actual project has a use case.

## Checks and dependencies

- `composer test`, `composer analyse`, `composer cs:check`, `composer cs:fix`, `composer check`, `composer coverage`. Read scripts before running. PHPStan level max, PHP target 80300. Keep PHPUnit 12/13 compatible tests with English identifiers and Russian TestDox. Check official PHP-CS-Fixer support before moving the full gate from PHP 8.5 to PHP 8.6 or a later stable branch; do not bypass platform checks or unsupported runtime checks.
- Track `composer.lock` for the development environment; fresh CI resolves compatible dependencies on each PHP version. No `version` field; releases require owner approval. Never publish the skeleton. No speculative legacy compatibility before publication; after publication, public API changes require owner BC/migration decision.
- Deterministic meaningful tests for success, failures and regressions. Generated state `.build/` and `vendor/` ignored; local diagnostic coverage only, no Codecov, external upload or public coverage badges. Before writes check entrypoint, effective user, ownership and side effects; isolated synthetic fixtures only. No production data/secrets or broad chmod/chown/delete. With shell pipefail consume full output before asserting.

## Template lifecycle

<!-- skeleton-only:start -->
- The initializer is a local development-only tool. Use an explicit write allowlist and the current source files; reject invalid or repeated initialization, unsafe paths and invalid input before writing. Detect changes to planned targets during the same execution. No network, shell execution, Git mutations or automatic self-removal. Support ZIP and Git checkout, explicit preview/apply. Never claim whole-batch atomicity; disclose any partial write. The map contains only template-specific replacement text, not file hashes or full source copies. Ordinary documentation edits must not require map updates. After initialization remove template-only tooling and any template cover through reviewed Git changes, regenerate lockfile using PHP 8.5 and review docs.
- Run `php tools/test-initializer.php` for local initializer behavior checks. CI uses `--keep-ci-fixture` to produce the isolated `.build/initializer-smoke` project for the full derived gate.
- Verify both local-first and GitHub-first creation and a runtime install without dev dependencies. Template settings and hosted evidence are owner-managed. No tag or release is needed for initial skeleton acceptance.
<!-- skeleton-only:end -->

## Documentation and Git

- Canonical RU `README.md`, `.github/CONTRIBUTING.md`, `.github/SECURITY.md`, thematic `docs/langs/ru/`; complete EN/ES/ZH/FR/DE counterparts in `docs/langs/<lang>/`. Keep examples, warnings, links and actual contract aligned. Use source/PHP/CI/license badges; no Packagist badges for projects. Light README cover and separate dark Social preview require owner approval; final centered CTA with 🤘 only. Support files and LICENSE remain owner-controlled, changes via Git only.
- Scope each task, read before write, exact allowlist, risk triage, meaningful failure/abuse tests, full diff and `git diff --check` before acceptance. Do not hide failures or claim unexecuted checks passed. Stop only the dependent part on a new product/security/dependency decision.
- Remote READ_ONLY_FOR_AI: no commit, push, PR creation/merge, settings mutations, tags, releases, publication, gh, reset, restore, clean, stash, rebase, force or deletion without separate owner authorization. Owner uses signed commits, merge commits, protected default branch, actual green CI; for a real release verify final SHA and green CI, signed annotated tag object and target before immutable Release. No production operations.
