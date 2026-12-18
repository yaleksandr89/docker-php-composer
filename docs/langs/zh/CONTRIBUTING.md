# 贡献指南

## 选择语言

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/CONTRIBUTING.md) | **已选择** | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/CONTRIBUTING.md) |

修改 Make 接口、PHP 矩阵、依赖、挂载或安全边界前先讨论。创建独立分支，使用带俄语描述的签名 Conventional Commits。检查完整 diff、相关一次性测试、六种语言和秘密信息。不要对真实项目运行测试，也不要为此在宿主机安装 PHP。

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [安全策略](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## 检查

这些命令在独立合成测试副本中执行实际测试；HOST_CALLBACK=yes 验证宿主机网关回连，DELETE_TEST_VOLUMES=yes 只允许删除已证明归属的测试卷。不设置后者则保留副本和卷。不执行全局 prune。CI 分别检查静态、现代与旧版 smoke、三服务启动、隔离、项目切换及 IDE CLI 集成。图形界面验收仍需人工完成。

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[操作与 Make 命令](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/guides/operations.md)
