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

## Stopping and switching projects

For sequential switching, change only HOST_PROJECT_PATH in .env and run the commands below. The previous directory may no longer exist. Home directories and caches are retained and the existing image is reused; explicitly run make build to refresh it. Verify the new IDE path mapping. For parallel work use separate copies with unique names and different application directories.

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
