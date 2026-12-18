# 开发

## 开发环境

在仓库根目录执行命令。

- 将 `composer.lock` 纳入 Git 版本控制；使用 `PHP 8.5` 生成。
- CI 在 `Linux` 和 `Windows` 上为 `PHP 8.3–8.6` 解析最新兼容依赖。
- `PHPStan` 以 `PHP 8.3` 为目标；`PHPUnit 12` 和 `PHPUnit 13` 共用测试集。

> [!NOTE]
> 更新工具前，请查看 [PHP-CS-Fixer 官方支持情况](https://cs.symfony.com/)，确认是否支持最新稳定版 `PHP`。目前完整检查在 `PHP 8.5` 上执行。不要绕过版本检查，也不要使用 `--ignore-platform-reqs`。

## 命令

```bash
# 安装锁定的版本
composer install

# 运行 PHPUnit
composer test

# 运行 PHPStan
composer analyse

# 检查代码风格
composer cs:check

# 运行全部质量检查
composer check
```

## 文件与检查

- `composer cs:fix` 修改源文件；`composer update` 修改 `composer.lock` 和 `vendor/`。
- `composer coverage` 需要覆盖率驱动，报告写入 `.build/`。不要上传到外部服务。
- 不要提交 `vendor/`、`.build/` 或秘密。

替换 `Example` 时更新 `.github/workflows/ci.yml` 中的运行检查；新增运行时依赖时验证不含开发依赖的安装。

## 开发规则

- 遵循 `PER-CS 3.1` 和 `PSR-1`，启用 `strict_types`。
- 使用原生类型、英文标识符和明确的错误处理。
- 有意义的注释先写俄文（`RU:`），再写等义英文（`EN:`）。
- 保持核心与框架无关；仅在确有需要时添加依赖与架构。
- 编写确定性的正常行为、错误和回归测试。
