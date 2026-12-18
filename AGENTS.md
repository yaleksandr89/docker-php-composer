# AGENTS.md

## Product and architecture

Docker PHP Composer is a local Docker Compose PHP development toolkit, not a PHP application, library, package or production stack. Keep source code on the host; PHP CLI, Composer, extensions and debugging run in independent containers. Compose owns services, Dockerfile and INI own runtime composition and settings, Makefile is the host interface. Preserve the native PHP executable, non-root UID/GID, exact existing HOST_PROJECT_PATH → /project bind, isolated per-line home/cache and CLI-first behavior. No web/DB services, host PHP, Docker socket or speculative abstractions.

Modern PHP 8.3–8.5: make up starts all three, selector defaults to 8.5 for single-service commands. Only 8.5 omits igbinary and its Redis/memcached integrations. PHP 8.2 and EOL 8.1 require explicit legacy selection. PHP 8.6, 8.0 and 7.4 remain disabled pending owner decision and proof. Deployer is installed only on modern lines, from the reviewed image-owned lock outside /project and mutable home. For changes to public CLI, support tier, platform, dependency or architecture, first obtain owner approval and define migration after publication.

## Code and dependencies

- UTF-8/LF, YAML two spaces, Bash/Python/PHP four spaces, Make recipe tabs; English identifiers, Russian meaningful first-party comments, bilingual command-per-line Make help (EN/RU). Preserve argument boundaries and native CLI, explicit errors, no eval or silent fallback. Consume full output before assertions under pipefail. PHP fixtures use syntax compatible with their minimum line. No package architecture, host Composer tooling or invented formatters.
- Use official PHP CLI and trusted pinned dependencies. Verify origin, exact version, compatibility, license and advisories before changing pins. Required extensions must load; built-in extensions need assertions, not redundant installs. No ignored Composer platform requirements or unverified fallback. Keep tool locks isolated, no automatic updates of user projects; project-local test tools use the target lockfile.

## Security and runtime

- Use the default local Unix Docker endpoint and one regular toolkit-local .env created without overwrite by make init from .env.example. Refuse legacy .docker.env until manual migration. Never source dotenv. Validate resolved model, exact mounts, users and resource ownership before mutation.
- Stable identity of reusable resources is Compose project name, canonical toolkit path and UID/GID. The container's recorded target must match its actual bind. Sequential trusted projects may share home/cache by changing HOST_PROJECT_PATH and running make down then make up; reject execution against stale binds. Parallel copies need distinct names, paths, volumes and networks; refuse collisions including retained resources.
- Keep PhpStorm discovery on the same Compose model and existing-container exec lifecycle. An idle external IDE helper matching the allowed metadata and absent from the model is left untouched by ordinary operations. A connected, conflicting or unknown resource is rejected. Fresh fixtures reject existing resources; deleting IDE helpers during fixture cleanup requires actual mount-event evidence or a matching private receipt, and no consumers.
- Trusted project code and Composer scripts/plugins can change host files; a writable bind is not a sandbox. No host-wide mounts, privileged or host network, published debug ports, Docker socket mount, broad chmod/chown/delete, real secrets in Git/build context/images/CI/logs, or default SSH/auth mounts. Trigger-based outbound Xdebug to a trusted IDE; no client discovery, default logging or JIT. Test writes only in disposable fixtures with unique names, synthetic input and non-root ownership; cleanup only proved fixture resources. No production or real deployment.

## Checks and documentation

- Read and use actual commands: make help, bash tests/static.sh (Docker/Compose and Zsh), make test or selected make test PHP=8.4 with explicit fixture-only cleanup, bash tests/isolation.sh switch, bash tests/ide-integration.sh as applicable. Verify relevant line builds, runtime/versions/modules/INI, ownership, cache/recreate, DBGp, negative paths and isolation; IDE breakpoint acceptance is manual. No host PHP fallback. Distinguish observed PASS, FAIL, SKIPPED and NOT VERIFIED. Do not mask failures. Hosted CI is separate evidence.
- Russian canonical README and support policy, guides/reference, EN/ES/ZH/FR/DE parity. Preserve actual commands, tiers, warnings and links; badges reflect actual stack and workflow. Light README cover, separate owner-approved Social preview, bilingual issue forms/PR template, MIT LICENSE.md; no Packagist metadata, external coverage badges or upload.

## Work and Git

Read before write; one coherent approved scope, exact allowlist, preserve unrelated changes. Security-impact triage, full diff including untracked, whitespace checks (cached too if staged), relevant gates, final status and ownership. No new compatibility guarantees, dependency or architecture changes without approval. Remote READ_ONLY_FOR_AI: no commit/push/PR/merge/tag/release/settings mutations, reset/restore/clean/stash/rebase/force or destructive operations without explicit owner authority. Owner publishes; independently verify remote SHA, signatures and CI before closure. Release/tag separately approved.
