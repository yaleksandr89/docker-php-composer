# AGENTS.md

## Product and architecture

php-composer is an unreleased local Docker Compose PHP development toolkit, not a PHP application or production stack. Keep PHP, Composer, extensions and debugging inside containers, and source code on the host. The baseline uses one CLI service, `HOST_PROJECT_PATH` → `/project`, numeric `HOST_UID/GID` and a host Makefile. Multi-version services, legacy profiles, persistent Composer and global tooling are proposed, not implemented yet; agree the public interface and migration before changing it. Preserve CLI-first behavior; no web/DB services, framework, host PHP or speculative abstraction. Makefile is the host interface, Compose owns services, Dockerfiles and INI own runtime composition and settings. Deployer is optional by product intent.

## Code and dependencies

- UTF-8/LF, YAML two spaces, shell/Python/PHP four spaces, Make recipe tabs. Quote shell expansions, preserve argument boundaries and executable bits; explicit errors, no eval or silent fallbacks. Do not pipe long producers into early-exit grep under pipefail. English identifiers; meaningful comments; PHP fixtures compatible with the minimum tested runtime.
- Official PHP CLI and Composer upstream; verify exact tags, compatibility, provenance and license before changing pins. Required extensions must load; built-in extensions need assertions, not duplicate installs. No ignored Composer platform requirements or unverified fallback. Legacy/EOL explicit opt-in only after proof, not a security guarantee. Separate Composer cache/home and global tools by compatibility; project-local test/quality tools use the target lockfile.

## Security and runtime

- Run as matching non-root UID/GID. Explicit existing narrow host mount; no whole HOME/root mount, Docker socket, privileged, broad chmod/chown/delete or unintended public ports. Treat bind-mounted project code and Composer scripts/plugins as executable trusted input, not a sandbox. No real secrets in build context, images, Git, CI or logs; private auth/SSH only explicit opt-in. Xdebug outbound to trusted IDE, trigger-based, no published debug port; disable JIT, validate version compatibility.
- Before build/start/write tests inspect resolved service/project, mounts, user and ownership, network and side effects. Use disposable fixture path and unique Compose project; never touch owner's live source/cache. No host PHP fallback. Cleanup only own resources; destructive volume/cache removal requires explicit confirmation.

## Checks and documentation

- Use actual repo commands, not proposed ones. Static: Bash syntax, Make help, Compose config with synthetic env, diff whitespace. Runtime: build relevant version matrix, assert version/SAPI/extensions/INI, Composer and installed tool versions, mount writes and ownership, cache/recreate behavior, negative cases; actual DBGp proof separate from `php -m`, PhpStorm breakpoint manual. Report PASS/FAIL/SKIPPED/NOT VERIFIED; no masked failures or claims without evidence. If Docker unavailable, state blocker.
- Russian canonical README and documentation; adapt layout from owner's docker-sql-lab/docker-elasticsearch after editorial agreement, including quick start, architecture, configuration, operations, troubleshooting, GitHub templates/security and verified badges/links; no fake CI, funding, cover or localization. Preserve MIT LICENSE.md unless owner directs. Keep docs in sync with implemented commands and matrix.

## Work and Git

Read before writing; one approved coherent scope and exact allowlist, preserve unrelated changes, security triage, stop for new product/security/dependency/compatibility decisions. Review complete diff and untracked, git diff --check (cached too if staged), relevant gates, final status. Before Git init compare with snapshot instead. Remote READ_ONLY_FOR_AI. No commit/push/PR/merge/rebase/reset/restore/clean/stash/force/tag/release/remote mutation or destructive operations without explicit owner authority. Owner publishes and independently verified CI/tag closure when applicable.
