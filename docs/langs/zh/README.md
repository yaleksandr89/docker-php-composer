# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](../../../LICENSE.md)

![Docker PHP Composer — 用于本地开发的容器化 PHP CLI 解释器](../../assets/docker-php-composer-readme-cover.png)

## 选择语言

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | **已选择** | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

基于 Docker Compose 的本地 PHP 开发工具集：独立的 PHP CLI 解释器、Composer、Xdebug 和全局工具均运行在容器内。源代码保留在宿主机并挂载到 `/project`。PhpStorm 可选择对应的 Compose 解释器。

这是可信项目的本地 CLI 环境，并非沙箱或生产环境。项目代码及 Composer 脚本/插件可修改宿主机挂载的文件。

## 功能

- 同时启动 PHP 8.3–8.5，或选择单一版本；PHP 8.2 和 8.1 须显式启动。
- Composer、扩展和 CLI 工具；各 PHP 版本使用独立的 home 和缓存。
- 触发式 Xdebug，PhpStorm 连接到已运行的容器。
- 现代版本包含 Deployer 8.0.5，默认不挂载 SSH 密钥。
- 顺序切换可信项目，或并行运行独立实例。

## 架构

```mermaid
flowchart TD
    I["PhpStorm / 终端"] --> C["Docker Compose: PHP CLI"]
    P["宿主机上的可信项目"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("独立 home / 缓存 8.3")]
    B --- V2[("独立 home / 缓存 8.4")]
    D --- V3[("独立 home / 缓存 8.5")]
```

## 环境要求

已验证环境：Ubuntu 26.04、linux/amd64、本地 Docker Engine 与 Compose（v2 接口）、GNU Make、Bash、Git、Python 3 和 Ubuntu 标准工具（含 flock）。静态测试还需 Zsh。宿主机无需 PHP 或 Composer。其他系统和架构尚未验证。

## 快速开始

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

编辑 Compose 同目录生成的 `.env`，将 `HOST_PROJECT_PATH` 设为独立可信项目的已存在绝对路径。不要用 source 执行 .env。启动前检查实例名和配置。

```bash
make check-env
make up
make ps
make versions
```

make up 启动三个现代服务。未指定版本的单服务命令使用 PHP 8.5；make down 保留卷和缓存。

PHP 8.5 不包含 igbinary 及 Redis/memcached 的相关集成。需要 ext-igbinary 时选择 8.3 或 8.4。PHP 8.2 为过渡版本（安全支持至 2026-12-31），PHP 8.1 已 EOL。旧版本需显式启动，不适合不可信代码。

```bash
make down
```

## 文档

- [开始使用](guides/getting-started.md)
- [操作与 Make 命令](guides/operations.md)
- [故障排查](guides/troubleshooting.md)
- [版本矩阵、配置与 PhpStorm](reference/runtime.md)
- [贡献指南](CONTRIBUTING.md)

## 反馈

- 可复现缺陷 — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- 问题与建议 — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- 安全漏洞 — [安全策略](SECURITY.md).

---

<p align="center">
  如果这个项目对你有帮助，请在 GitHub 上为它点一颗星，让其他开发者更容易找到它。🤘
</p>
