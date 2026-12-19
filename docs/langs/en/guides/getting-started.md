# Getting started

## Preparation

Verified environment: Ubuntu 26.04, linux/amd64, local Docker Engine with Compose (v2 interface), GNU Make, Bash, Git, Python 3 and standard Ubuntu utilities including flock. Static tests also require Zsh. No host PHP or Composer is required. Other operating systems and architectures are unverified.

Run Make from the toolkit root as a regular user with access to the system Docker socket. The default context must point to unix:///var/run/docker.sock (root-owned); rootless and remote contexts are unsupported. Initial builds require access to official image and package sources.

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Edit the generated `.env` beside Compose. Set `HOST_PROJECT_PATH` to an existing absolute path of a separate trusted project. Do not source .env. Check the instance name and configuration before starting.

```bash
make check-env
make config
make up
make ps
make doctor
```

make up starts all three modern services. Single-service commands without a selector use PHP 8.5; make down retains volumes and caches.

PHP 8.5 has no igbinary or its Redis/memcached integrations. Choose 8.3 or 8.4 for ext-igbinary. PHP 8.2 is transitional (security support until 2026-12-31); PHP 8.1 is EOL. Older lines require explicit startup and are not safe for untrusted code.

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

In Settings → PHP → CLI Interpreter, add Docker Compose with the same compose.yaml, service php85, binary php and Lifecycle: Connect to existing container (exec). Leave Environment variables empty and map the application root to /project. Start the selected service via Make first; direct IDE commands bypass Make guards.

When updating an existing copy that used docker-compose.yml, select `compose.yaml` in the PhpStorm interpreters. Compose project/service/volume names and /project stay unchanged. Start the selected service via Make; an image without the PHP selection label is rebuilt as needed. Do not retain a second Compose file or delete the existing volumes.

[Matrix, configuration and PhpStorm](../reference/runtime.md)

## Migration from the old configuration

In the old copy with its old .docker.env, inspect and stop its own resources and save data. Move .docker.env to a private location outside the toolkit, then manually migrate values to the new .env after make init. Do not overwrite an existing regular .env; remove only the old symlink if present. PHP_VERSION and COMPOSER_VERSION are no longer used. Select the new IDE services. If names collide, preserve foreign objects; never forge labels.

[Operations and Make commands](operations.md) · [Troubleshooting](troubleshooting.md)
