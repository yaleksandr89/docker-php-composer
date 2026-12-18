# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](../../../LICENSE.md)

![Docker PHP Composer — containerized PHP CLI runtimes for local development](../../assets/docker-php-composer-readme-cover.png)

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | **Selected** | [Español](../es/README.md) | [中文](../zh/README.md) | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

A local Docker Compose toolkit for PHP development: independent PHP CLI runtimes, Composer, Xdebug and global tools inside containers. Source files stay on the host and are mounted at `/project`. PhpStorm can use the appropriate Compose interpreter.

This is a local CLI environment for trusted projects, not a sandbox or production stack. Project code and Composer scripts/plugins can change mounted host files.

## Features

- Run PHP 8.3–8.5 together or select one line; PHP 8.2 and 8.1 require an explicit command.
- Composer, extensions and CLI tools, with independent home directories and caches per PHP line.
- Trigger-based Xdebug and PhpStorm attachment to existing containers.
- Deployer 8.0.5 on modern lines, without default SSH key mounts.
- Switch trusted projects sequentially or run independent instances in parallel.

## Architecture

```mermaid
flowchart TD
    I["PhpStorm / terminal"] --> C["Docker Compose: PHP CLI"]
    P["Trusted host project"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("Separate home/cache volumes 8.3")]
    B --- V2[("Separate home/cache volumes 8.4")]
    D --- V3[("Separate home/cache volumes 8.5")]
```

## Requirements

Verified environment: Ubuntu 26.04, linux/amd64, local Docker Engine with Compose (v2 interface), GNU Make, Bash, Git, Python 3 and standard Ubuntu utilities including flock. Static tests also require Zsh. No host PHP or Composer is required. Other operating systems and architectures are unverified.

## Quick start

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Edit the generated `.env` beside Compose. Set `HOST_PROJECT_PATH` to an existing absolute path of a separate trusted project. Do not source .env. Check the instance name and configuration before starting.

```bash
make check-env
make up
make ps
make versions
```

make up starts all three modern services. Single-service commands without a selector use PHP 8.5; make down retains volumes and caches.

PHP 8.5 has no igbinary or its Redis/memcached integrations. Choose 8.3 or 8.4 for ext-igbinary. PHP 8.2 is transitional (security support until 2026-12-31); PHP 8.1 is EOL. Older lines require explicit startup and are not safe for untrusted code.

```bash
make down
```

## Documentation

- [Getting started](guides/getting-started.md)
- [Operations and Make commands](guides/operations.md)
- [Troubleshooting](guides/troubleshooting.md)
- [Matrix, configuration and PhpStorm](reference/runtime.md)
- [Contributing](CONTRIBUTING.md)

## Feedback

- Reproducible bugs — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- Questions and ideas — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- Vulnerabilities — [Security policy](SECURITY.md).

---

<p align="center">
  If this project is useful, give it a star on GitHub so other developers can find it more easily. 🤘
</p>
