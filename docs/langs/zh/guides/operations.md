# 操作与 Make 命令

这是可信项目的本地 CLI 环境，并非沙箱或生产环境。项目代码及 Composer 脚本/插件可修改宿主机挂载的文件。

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## 停止和切换项目

顺序切换项目时，只修改 .env 中的 HOST_PROJECT_PATH，再执行下面命令。旧目录可以已经不存在。home 和缓存保留，现有镜像复用；如需更新镜像，先显式执行 make build。检查 IDE 的新路径映射。并行工作时使用名称唯一、项目目录不同的独立副本。

```bash
make down && make up
```

PHP 8.5 不包含 igbinary 及 Redis/memcached 的相关集成。需要 ext-igbinary 时选择 8.3 或 8.4。PHP 8.2 为过渡版本（安全支持至 2026-12-31），PHP 8.1 已 EOL。旧版本需显式启动，不适合不可信代码。

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## 检查

这些命令在独立合成测试副本中执行实际测试；HOST_CALLBACK=yes 验证宿主机网关回连，DELETE_TEST_VOLUMES=yes 只允许删除已证明归属的测试卷。不设置后者则保留副本和卷。不执行全局 prune。CI 分别检查静态、现代与旧版 smoke、三服务启动、隔离、项目切换及 IDE CLI 集成。图形界面验收仍需人工完成。

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[版本矩阵、配置与 PhpStorm](../reference/runtime.md) · [故障排查](troubleshooting.md)
