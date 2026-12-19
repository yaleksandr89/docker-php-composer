# Matrix, configuration and PhpStorm

## Compatibility matrix

Verified 15–18 December 2026 on Ubuntu 26.04, linux/amd64, Docker Engine 29.10.2, Compose v5.8.1 (v2 interface). `compose.yaml` selects official CLI/trixie tags on linux/amd64 for PHP 8.2–8.5 using the local `.env`: a minor or exact patch of the same line; PHP 8.1.34 remains digest-pinned (CLI/bookworm). Patches verified on 15–18 December 2026 before adopting moving tags: 8.5.13, 8.4.28, 8.3.37, 8.2.36 and 8.1.34. These are historical results, not current image versions. Other architectures and older plugins are unverified.

| PHP CLI | Service | Debian | Tier and tools |
|---|---|---|---|
| 8.5.x | php85 | trixie | Modern; Deployer 8.0.5; no igbinary or its Redis/memcached integrations |
| 8.4.x | php84 | trixie | Modern; Deployer 8.0.5 |
| 8.3.x | php83 | trixie | Modern; Deployer 8.0.5 |
| 8.2.x | php82 | trixie | Transitional; no Deployer; security support through 2026-12-31 |
| 8.1.34 | php81 | bookworm | EOL; no Deployer or Laravel Installer |

PHP 8.6 is deferred until stable compatible Xdebug and complete proof. PHP 7.4 and 8.0 are disabled. The PHP 8.1 line has a known unpatched HTTP response vulnerability ([advisory](https://github.com/php/php-src/security/advisories/GHSA-mmf9-xm3v-hg2x)); do not process untrusted responses. An EOL test is not a security guarantee.

igbinary 3.2.16 needs a header removed in PHP 8.5; 3.2.17RC1 is prerelease. Redis and memcached still support normal PHP serialization. If the project requires ext-igbinary or has igbinary-encoded data, select a compatible line and separate keyspaces or plan conversion. Do not treat those values as ordinary PHP serialization.

Installed tools: Composer 2.11.4, Symfony CLI 5.23.0, WP-CLI 3.0.1; Laravel Installer 5.33.0 except PHP 8.1. Laravel is installed from its reviewed lock into /opt/laravel, with scripts/plugins disabled. Use the application vendor/bin for project tools. Modern lines include Deployer 8.0.5, pinned in tools/deployer/composer.lock (manifest ~8.0.5), installed as an immutable root-owned tool in /opt/tools/deployer; /usr/local/bin/dep is its symlink. Not in PHP 8.1–8.2. Run versions or doctor for neutral diagnostics in /opt. In make shell, dep list or even version/help may load a trusted recipe; PHP/YAML tasks may modify host files and make network requests, including update checks and telemetry. Real deployment requires separate credentials and is outside toolkit tests.

To revisit the Deployer lock, use a separate manifest copy in PHP 8.3.37 with Composer 2.11.4 and empty temporary Composer state. The build uses install only, without plugins/scripts. Verify versions, sources, support, licenses, strict validation and the locked audit, then rebuild and retest all five lines. Source/dist refs are pinned; dist checksums are not provided. The current lock packages use MIT.

```bash
composer --no-plugins --no-scripts update --with deployer/deployer:8.0.5 --no-install --prefer-dist
composer --no-plugins --no-scripts validate --strict
composer --no-plugins --no-scripts audit --locked --abandoned=fail
```

Required modules and assertions are in tests/runtime.php. Redis 6.3.0, memcached 3.4.0, igbinary 3.2.16 except 8.5, Imagick 3.8.1, YAML 2.3.0, Xdebug 3.5.3. GD supports JPEG/PNG; PDO drivers for MySQL, PostgreSQL and SQLite are asserted. Additional database/broker/LDAP/mail/IPC extensions require a use case and compatibility proof.

## Migration from the old configuration

In the old copy with its old .docker.env, inspect and stop its own resources and save data. Move .docker.env to a private location outside the toolkit, then manually migrate values to the new .env after make init. Do not overwrite an existing regular .env; remove only the old symlink if present. PHP_VERSION and COMPOSER_VERSION are no longer used. Select the new IDE services. If names collide, preserve foreign objects; never forge labels.

## Configuration and trust boundaries

Use the regular toolkit-local .env created without overwrite by make init from .env.example. Do not source it or use the application dotenv. Accepts KEY=value without quotes, blank lines, and whole-line # comments; duplicate/unknown fields and interpolation are rejected. make init derives the lowercase Compose name from the toolkit directory, canonical TOOLKIT_PATH, HOST_UID and HOST_GID. Choose an existing writable project path owned by the current user, at least three path components, without symlinks, hidden/system directories or whole HOME. Internal spaces are supported. UID/GID must be nonzero; image account collisions fail the build. Default local Unix socket only; DOCKER_HOST/DOCKER_CONFIG/builder overrides are unsupported. Temporary anonymous registry configuration is used. Network access is needed for official upstream downloads. No default host keys or auth.json.

This is a local CLI environment for trusted projects, not a sandbox or production stack. Project code and Composer scripts/plugins can change mounted host files.

Resource labels local.php.instance use Compose name, canonical toolkit path and UID/GID as stable identity. Recorded target of reusable image/network/volume is historical; a container target must match its actual /project bind. Before down/up of changed project Make permits inspection/build but blocks execution on stale bind. Name collisions, including retained volumes after down, are rejected. Make serializes per-name operations with flock. Direct Compose/IDE operations bypass Make guards; check local context, env, name and model, and avoid ambient overrides. Do not modify config during an operation.

For sequential switching, change only HOST_PROJECT_PATH in .env and run the commands below. The previous directory may no longer exist. Home directories and caches are retained and the existing image is reused; explicitly run make build to refresh it. Verify the new IDE path mapping. For parallel work use separate copies with unique names and different application directories.

```bash
make down && make up
```

## Make commands

| Make | Effect |
|---|---|
| `help, init, check-env, config` | Help; create missing env; validate configuration and resources; output resolved JSON. |
| `build, rebuild, up` | Without a selector, build/start the modern lines. With PHP=8.4, select php84 only. build refreshes the base (--pull); rebuild also disables the cache. up builds as needed without a forced base pull and may reuse a verified image on project switch. Explicit build/rebuild PHP=8.2 is allowed; 8.1 remains pinned. |
| `up-legacy PHP=8.2, up-legacy PHP=8.1` | Explicit single old line; use the same selector for execution and diagnostics. |
| `restart, logs, shell` | Restart existing service; follow logs until Ctrl+C; open Bash. |
| `php, composer` | Run PHP/Composer at /project using ARGS. |
| `versions, modules, ini, doctor` | Tools and PHP versions, extensions, INI files and actual runtime checks. |
| `ps, containers, images, resources` | Running services; all containers including stopped; service images; container/image summary. |
| `down, clean CONFIRM=project` | Remove this instance’s containers and network including legacy, keep sources, images and volumes. |
| `test, test PHP=8.4` | Modern full test plus isolation, or static and selected-line smoke. |

Single-service commands select running php85 by default, with no automatic startup or fallback. Each instance/line has a home volume at /home/project, including .composer and .cache/composer; baked tools in /opt are not hidden. ARGS splits on spaces/tabs; embedded quotes do not group arguments. For complex arguments, validate the instance and use direct Compose as shown.

```bash
make check-env && docker --context default compose --env-file .env -f compose.yaml exec php84 php -r 'echo PHP_VERSION, PHP_EOL;'
```

## PHP configuration and debugging

Native /usr/local/bin/php matches PHP_BINARY. Effective CLI max_execution_time=0 and max_input_time=-1; memory_limit=2048M is per script, not a Docker reservation. Request/upload limits do not create an HTTP service. COMPOSER_PROCESS_TIMEOUT=1200 seconds applies to subprocesses; TZ defaults to UTC. Run up for the selected line after INI/env changes. Local errors may include application data. Until 8.5 OPcache loads before Xdebug; in 8.5 OPcache is built in. CLI OPcache and JIT disabled. Xdebug modes develop,debug, trigger-based, discovery and logging off. Default DEBUG_HOST=host.docker.internal via Linux host-gateway, DEBUG_PORT=9003; no published port. Use trusted client only. For temporary diagnostics enable -d xdebug.log=/tmp/xdebug.log and remove the log afterwards.

```bash
make php ARGS="-d max_execution_time=17 -i"
```

### Manual PhpStorm check

```bash
bash scripts/ide-fixture.sh prepare
```

From the toolkit root run the fixture command below in Bash or Zsh. It creates private neighboring directories, starts php85 and runs check-env and doctor; record the exact Cleanup line. Open printed Project in PhpStorm; choose local Docker default, printed Compose file, service php85, standard php, existing-container exec. Empty interpreter Environment variables; map Project root to /project. Name must match printed Name; do not import application dotenv or start an independent build/run from IDE. Run debug-target.php: output 42, exit 0. Put breakpoint on line 8; verify local file, stack, $probe = 21, step to line 9 with $result = 42 and resume. PhpStorm 2026.3.1 (263.8311.189) was checked for php85 and the other four lines, including Run/Debug and breakpoint values.

### Terminal debugging

For incoming CLI sessions configure Settings → PHP → Servers: Name phpkit-cli, Host localhost, Port 80, Debugger Xdebug and mapping Project → /project. This is a path-mapping record, not an HTTP service. Enable listening on 9003, breakpoint line 8; from printed Toolkit run the command below. Verify breakpoint and stack; resume to 42 and exit 0. For php83/php84 use selected make up; for php82/php81 use make up-legacy and --profile legacy before exec. Match selector and mapping, and use the exact serverName.

```bash
make check-env && docker --context default compose -f compose.yaml exec -T -e PHP_IDE_CONFIG=serverName=phpkit-cli -e XDEBUG_TRIGGER=1 php85 php /project/debug-target.php
```

For repeated fixture use, make down keeps volumes. To remove the fixture, close the IDE project and use the exact printed cleanup ID from the original root. A failed prepare attempts its own cleanup. Preserve the error and fixture if cleanup refuses. Normal commands leave an external idle helper volume untouched only when absent from the model, with the exact <project>_phpstorm_helpers_PS-N.N.N name, local driver/scope, no options, matching Compose labels, no instance label and no consumers (including stopped containers). New fixture startup refuses existing resources. Fixture cleanup requires mount-event evidence or matching private .phpstorm-proof-* receipt and matching full metadata including creation time; never copy/fabricate receipts. If history is unavailable, inspect exact volume and consumers and preserve it without independent proof. Unique names must not differ only by case, hyphen or underscore due to IDE discovery; preserve existing running paths and names.

## Checks

These commands run actual tests in separate synthetic copies; HOST_CALLBACK=yes tests the host gateway, and DELETE_TEST_VOLUMES=yes permits removal only of proven test volumes. Without the latter, tests retain copies and volumes. No global prune. CI runs static checks, separate modern and legacy smoke tests, three-service startup, isolation, switching and IDE CLI integration. GUI acceptance remains manual.

```bash
bash tests/static.sh
bash tests/ide-integration.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
```

## Sources and licenses

PHP official images, PHP lifecycle, Debian and Xdebug compatibility are linked below. PHP 8.1–8.5 uses PHP License 3.01; PHP 8.6 uses BSD-3-Clause. Debian packages come from signed repositories and versions can change. Extension checksums use exact PECL archives; Xdebug is checked against its published checksum. Redis/memcached/Imagick: PHP License; igbinary: BSD-3-Clause; YAML: MIT; Xdebug: Xdebug 1.03. Composer and WP-CLI: MIT; Symfony CLI: AGPL-3.0. Laravel Installer and lock libraries: MIT. Tools are downloaded at build time; individual dist archive signatures are not independently verified. An advisory-free audit is not proof of overall security.

- [Official PHP images](https://github.com/docker-library/official-images/blob/master/library/php)
- [PHP supported versions](https://www.php.net/supported-versions.php)
- [Debian](https://www.debian.org/releases/)
- [Xdebug compatibility](https://xdebug.org/docs/compat)
- [PECL](https://pecl.php.net/)
- [Composer](https://getcomposer.org/download/)
- [Symfony CLI](https://github.com/symfony-cli/symfony-cli/releases/tag/v5.23.0)
- [WP-CLI](https://github.com/wp-cli/wp-cli/releases/tag/v3.0.1)
- [Laravel Installer](https://packagist.org/packages/laravel/installer)
- [Deployer](https://deployer.org/docs/8.x/installation)

[Getting started](../guides/getting-started.md) · [Operations and Make commands](../guides/operations.md) · [Troubleshooting](../guides/troubleshooting.md)
