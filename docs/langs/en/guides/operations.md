# Operations and Make commands

This is a local CLI environment for trusted projects, not a sandbox or production stack. Project code and Composer scripts/plugins can change mounted host files.

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## Updating PHP

To refresh all modern lines, run `make build && make up`. For one line:

```bash
make build PHP=8.4
make up PHP=8.4
make versions PHP=8.4
```

`make build` requests the official image for the minor or exact patch selected in local `.env`; `make rebuild` also disables the build cache. If the Docker tag is unavailable, the build fails; a PHP security release may precede its Docker image. `make up` does not force a base pull every time. Building does not restart containers; the subsequent up applies the new image while retaining sources, home and cache. `make versions PHP=8.4` shows the actual version; the build log records the resolved digest. Moving tags are not byte-for-byte reproducible; Composer, Xdebug, PECL and tool pins/locks are not automatically updated.

Local `.env` next to `compose.yaml` accepts `PHP83_VERSION=8.3`, `PHP84_VERSION=8.4`, `PHP85_VERSION=8.5` and `PHP82_VERSION=8.2`. If omitted, these minor defaults apply. To test an exact patch, set e.g. `PHP84_VERSION=8.4.28` and run the same commands. A different line, RC, arbitrary tag or empty value is rejected. If a running container does not match the new selection, Make refuses exec, diagnostics and restart until `make up PHP=8.4` (logs remain available). Restore `PHP84_VERSION=8.4` and repeat build and up to refresh to the current patch. An old patch may contain known vulnerabilities; even an exact patch tag does not pin the image digest. No tracked configuration change or .env commit is needed.

For transitional 8.2, run `make build PHP=8.2 && make up-legacy PHP=8.2`. After 2026-12-31, PHP 8.2 fixes are not guaranteed; tag availability does not imply support. Freezing the final digest or removing the line requires a maintainer decision. PHP 8.1 remains pinned and requires explicit legacy startup; there is no automatic minor-line migration.

## Stopping and switching projects

For sequential switching, change only HOST_PROJECT_PATH in .env and run the commands below. The previous directory may no longer exist. Home directories and caches are retained and the existing image is reused only for the same PHP selection; explicitly run make build to refresh it. Verify the new IDE path mapping. For parallel work use separate copies with unique names and different application directories.

```bash
make down && make up
```

PHP 8.5 has no igbinary or its Redis/memcached integrations. Choose 8.3 or 8.4 for ext-igbinary. PHP 8.2 is transitional (security support until 2026-12-31); PHP 8.1 is EOL. Older lines require explicit startup and are not safe for untrusted code.

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## Checks

These commands run actual tests in separate synthetic copies; HOST_CALLBACK=yes tests the host gateway, and DELETE_TEST_VOLUMES=yes permits removal only of proven test volumes. Without the latter, tests retain copies and volumes. No global prune. CI runs static checks, separate modern and legacy smoke tests, three-service startup, isolation, switching and IDE CLI integration. GUI acceptance remains manual.

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[Matrix, configuration and PhpStorm](../reference/runtime.md) · [Troubleshooting](troubleshooting.md)
