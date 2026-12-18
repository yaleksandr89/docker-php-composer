# 参与贡献

## 选择语言

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/CONTRIBUTING.md) | **中文** | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/CONTRIBUTING.md) |

错误请提交到 [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues)；漏洞请遵循[安全策略](https://github.com/yaleksandr89/php-project-skeleton/security/policy)。

## 打开 PR 之前

- 先讨论重大 API、兼容性、依赖和安全变化。
- 按任务创建分支，使用带俄文描述的签名 Conventional Commits。
- PR 前审查完整 diff，运行 `composer check` 和 `git diff --check`，报告实际结果及限制。
- 同步六种语言；仅使用合成数据。
- 不要在公开 Issue 泄露秘密或漏洞细节。

命令与代码要求见[开发](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/development.md)。

```bash
# 安装锁定的版本
composer install

# 运行全部质量检查
composer check

# 检查空白字符错误
git diff --check
```
