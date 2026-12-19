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

## 更新 PHP

更新全部现代版本线：`make build && make up`。更新单一版本线：

```bash
make build PHP=8.4
make up PHP=8.4
make versions PHP=8.4
```

`make build` 按本地 `.env` 选择的 minor 或精确补丁标签请求官方镜像；`make rebuild` 还禁用构建缓存。如果 Docker 标签不可用，构建失败；PHP 安全补丁可能早于对应 Docker 镜像发布。`make up` 不要求每次启动都强制拉取基础镜像。构建不会重启容器，随后 up 应用新镜像并保留源码、home 和缓存。`make versions PHP=8.4` 显示实际版本，构建日志记录解析后的 digest。可变标签不保证逐字节可复现；Composer、Xdebug、PECL 和工具版本及锁文件不会自动更新。

`compose.yaml` 同目录的本地 `.env` 支持 `PHP83_VERSION=8.3`、`PHP84_VERSION=8.4`、`PHP85_VERSION=8.5` 和 `PHP82_VERSION=8.2`。省略时使用这些 minor 默认值。要测试精确补丁，例如设置 `PHP84_VERSION=8.4.28` 并运行相同命令。拒绝其他版本线、RC、任意标签或空值。若现有容器与新选择不符，Make 拒绝 exec、诊断和 restart，直至 `make up PHP=8.4`（仍可查看日志）。恢复 `PHP84_VERSION=8.4` 并再次执行 build 和 up 可刷新至当前补丁。旧补丁可能包含已知漏洞，精确补丁标签也不会固定镜像 digest。无需修改 Git 跟踪文件或提交 .env。

过渡版本 8.2 使用 `make build PHP=8.2 && make up-legacy PHP=8.2`。2026-12-31 之后不保证 PHP 8.2 的安全修复；标签存在不代表仍受支持。固定最终 digest 或移除版本线须由维护者决定。PHP 8.1 保持固定，必须显式 legacy 启动；不会自动切换 minor 版本线。

## 停止和切换项目

顺序切换项目时，只修改 .env 中的 HOST_PROJECT_PATH，再执行下面命令。旧目录可以已经不存在。home 和缓存保留，仅 PHP 选择一致才复用现有镜像；如需更新镜像，先显式执行 make build。检查 IDE 的新路径映射。并行工作时使用名称唯一、项目目录不同的独立副本。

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
