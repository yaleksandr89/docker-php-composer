# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](../../../LICENSE)

![PHP 项目模板封面](../../assets/php-project-skeleton-readme-cover.png)

## 选择语言

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | **中文** | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

<!-- skeleton-overview:start -->
独立 `PHP` 项目模板，包含 `Composer`、`PSR-4` 自动加载、`PHPUnit`、`PHPStan`、`PHP-CS-Fixer` 和 `GitHub Actions`。开发时选择项目类型（`HTTP`、`CLI` 或其他）；模板不提供应用入口。
<!-- skeleton-overview:end -->

## 要求

- 运行环境：`PHP 8.3–8.6`。
- 完整检查：`PHP 8.5`、`Composer 2` 及开发工具所需扩展（`DOM`、`XML`、`XMLWriter`、`mbstring`、`tokenizer`、`ctype`、`filter`、`iconv`）。
- 本地覆盖率需要 `Xdebug` 或 `PCOV`。

## 快速开始

<!-- skeleton-clone:start -->
**创建新项目？** 请阅读[分步指南](getting-started.md)：Local-first 或 GitHub-first、预览、应用、清理及 GitHub 设置。下面的命令仅用于检查模板本身。

克隆模板以检查工程设施。

```bash
# 克隆仓库
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# 进入项目目录
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# 安装锁定的版本
composer install

# 运行全部质量检查
composer check
```

## 示例 API

`Example::repeat()` 将字符串重复 0 到 10 次（含端点）。超出范围会抛出 `InvalidArgumentException`。这是可替换的示例，而不是未来项目的业务逻辑。

```bash
# 通过 Composer 自动加载运行示例
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

预期输出：

```text
ababab
```

## 文档

- [创建项目](getting-started.md)
- [开发](development.md)
- [参与贡献](CONTRIBUTING.md)
- [安全策略](SECURITY.md)

## 反馈

- 可复现的错误：[GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues)。
- 问题和想法：[GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions)。

---

<p align="center">
  如果这个项目对您有帮助，请在 GitHub 上点亮星标，方便其他开发者找到它。🤘
</p>
