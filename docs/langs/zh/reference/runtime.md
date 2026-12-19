# 版本矩阵、配置与 PhpStorm

## 兼容性矩阵

2026 年 12 月 15–18 日，在 Ubuntu 26.04、linux/amd64、Docker Engine 29.10.2、Compose v5.8.1（v2 接口）验证。`compose.yaml` 根据本地 `.env` 为 PHP 8.2–8.5 选择 linux/amd64 官方稳定 CLI/trixie 标签：minor 或同一版本线的精确补丁；PHP 8.1.34 仍固定 digest（CLI/bookworm）。切换到可变标签之前，2026 年 12 月 15–18 日验证的补丁版本为 8.5.13、8.4.28、8.3.37、8.2.36 和 8.1.34。这些是历史验证结果，不代表当前镜像版本。其他架构和旧版插件未验证。

| PHP CLI | 服务 | Debian | 版本层级和工具 |
|---|---|---|---|
| 8.5.x | php85 | trixie | 现代；Deployer 8.0.5; 无 igbinary 及 Redis/memcached 相关集成 |
| 8.4.x | php84 | trixie | 现代；Deployer 8.0.5 |
| 8.3.x | php83 | trixie | 现代；Deployer 8.0.5 |
| 8.2.x | php82 | trixie | 过渡；无 Deployer；安全支持至 2026-12-31 |
| 8.1.34 | php81 | bookworm | EOL；无 Deployer 或 Laravel Installer |

PHP 8.6 等待兼容稳定 Xdebug 和完整验证。PHP 7.4 与 8.0 禁用。PHP 8.1 存在未修复 HTTP 响应漏洞（[公告](https://github.com/php/php-src/security/advisories/GHSA-mmf9-xm3v-hg2x)）；不要处理不可信响应。EOL 测试不等于安全保证。

igbinary 3.2.16 需要 PHP 8.5 已移除的头文件；3.2.17RC1 为预发布。Redis 和 memcached 保留普通 PHP 序列化。若需 ext-igbinary 或已有 igbinary 数据，选择兼容版本并分离键空间或规划转换；不要按普通 PHP 序列化读取。

Composer 2.11.4、Symfony CLI 5.23.0、WP-CLI 3.0.1；Laravel Installer 5.33.0（PHP 8.1 除外）。Laravel 从已审查 lock 安装到 /opt/laravel，禁用脚本和插件。应用工具使用其 vendor/bin。现代版本 Deployer 8.0.5 固定于 tools/deployer/composer.lock（manifest ~8.0.5），root 所有的不可写安装 /opt/tools/deployer，/usr/local/bin/dep 为链接。8.1–8.2 不含 Deployer。versions/doctor 在 /opt 运行。make shell 中 dep list、version 或 help 可能加载可信 recipe；PHP/YAML 任务可修改宿主文件，访问网络，包括更新检查和遥测。真实部署需另行配置凭证，不属于测试。

重新审查 Deployer lock 时，在 PHP 8.3.37、Composer 2.11.4 的独立 manifest 副本和空临时 Composer 状态中操作。构建仅 install，禁用插件和脚本。检查版本、来源、支持、许可证、strict validate 和 locked audit；重建并验证五条版本线。source/dist refs 固定，未提供 dist 校验和。当前 lock 软件包为 MIT。

```bash
composer --no-plugins --no-scripts update --with deployer/deployer:8.0.5 --no-install --prefer-dist
composer --no-plugins --no-scripts validate --strict
composer --no-plugins --no-scripts audit --locked --abandoned=fail
```

必需模块和断言在 tests/runtime.php。Redis 6.3.0、memcached 3.4.0、igbinary 3.2.16（8.5 除外）、Imagick 3.8.1、YAML 2.3.0、Xdebug 3.5.3。GD 支持 JPEG/PNG，PDO MySQL/PostgreSQL/SQLite 驱动经检查。其他数据库/消息队列/LDAP/邮件/IPC 扩展须有实际需求和兼容性证明。

## 旧配置迁移

使用原 .docker.env 在旧副本中检查并停止其自身资源，保存数据。将 .docker.env 移到工具集外的私有位置，执行 make init 后手动将值迁移到新 .env。不要覆盖已有普通 .env；若有旧符号链接，仅移除该链接。不再使用 PHP_VERSION 和 COMPOSER_VERSION。在 IDE 中重新选择服务。发生名称冲突时保留其他资源，不伪造标签。

## 配置与信任边界

使用 make init 从 .env.example 创建且不覆盖的普通工具集 .env。不要 source 或使用应用 dotenv。接受不带引号的 KEY=value、空行和整行 # 注释；拒绝重复、未知字段及插值。make init 从目录名生成小写 Compose 名称、规范 TOOLKIT_PATH、HOST_UID、HOST_GID。项目路径须存在、可写、当前用户所有，至少三个路径组件，无符号链接、隐藏/系统目录或整个 HOME。允许内部空格。UID/GID 非零；镜像账户冲突会使构建失败。仅 default 本地 Unix socket；不支持 DOCKER_HOST/DOCKER_CONFIG/builder 覆盖。使用临时匿名 registry 配置。官方源下载需要网络；默认无主机密钥和 auth.json。

这是可信项目的本地 CLI 环境，并非沙箱或生产环境。项目代码及 Composer 脚本/插件可修改宿主机挂载的文件。

local.php.instance 标签以 Compose 名称、规范工具集路径及 UID/GID 标识可复用资源。镜像/网络/卷记录的项目路径为历史值，容器记录须与实际 /project 挂载相符。切换项目后 down/up 前允许检查和构建，拒绝旧 bind 上执行。拒绝名称冲突，包括 down 后保留的卷。flock 按名称串行 Make 操作。直接 Compose/IDE 调用绕过 Make 保护；检查 context、env、名称、模型和外部覆盖。运行时不要修改配置。

顺序切换项目时，只修改 .env 中的 HOST_PROJECT_PATH，再执行下面命令。旧目录可以已经不存在。home 和缓存保留，现有镜像复用；如需更新镜像，先显式执行 make build。检查 IDE 的新路径映射。并行工作时使用名称唯一、项目目录不同的独立副本。

```bash
make down && make up
```

## Make 命令

| Make | 作用 |
|---|---|
| `help, init, check-env, config` | 帮助、创建缺失 env、验证配置与资源、输出 resolved JSON。 |
| `build, rebuild, up` | 无选择器时构建/启动现代版本线；PHP=8.4 仅选择 php84。build 刷新基础镜像（--pull），rebuild 还禁用构建缓存。up 按需构建，不强制拉取基础镜像，切换项目时可复用已验证镜像。允许显式 build/rebuild PHP=8.2；8.1 仍固定。 |
| `up-legacy PHP=8.2, up-legacy PHP=8.1` | 显式启动单一旧版本，使用相同选择器执行与诊断。 |
| `restart, logs, shell` | 重启已有服务、查看日志至 Ctrl+C、打开 Bash。 |
| `php, composer` | 通过 ARGS 在 /project 执行 PHP/Composer。 |
| `versions, modules, ini, doctor` | PHP 与工具版本、扩展、INI、实际运行检查。 |
| `ps, containers, images, resources` | 运行服务、全部容器（含停止）、镜像及汇总。 |
| `down, clean CONFIRM=project` | 删除本实例容器和网络（含 legacy），保留源码、镜像和卷。 |
| `test, test PHP=8.4` | 完整现代测试和隔离，或静态和选定版本 smoke。 |

单服务命令默认使用已运行 php85，不自动启动或回退。每实例/版本的 /home/project 卷含 .composer 和 .cache/composer；不遮盖 /opt 工具。ARGS 以空格/制表符分割，内部引号不分组。复杂参数应验证实例后按示例直接调用 Compose。

```bash
make check-env && docker --context default compose --env-file .env -f compose.yaml exec php84 php -r 'echo PHP_VERSION, PHP_EOL;'
```

## PHP 配置和调试

原生 /usr/local/bin/php 等同 PHP_BINARY。CLI max_execution_time=0，max_input_time=-1；memory_limit=2048M 为单脚本限制，不是 Docker 内存预留。请求/上传限制不创建 HTTP 服务。COMPOSER_PROCESS_TIMEOUT=1200 秒用于子进程；TZ 默认 UTC。INI/env 修改后对目标版本执行 up。本地错误可能含应用数据。8.5 之前 OPcache 先于 Xdebug；8.5 内置 OPcache。CLI OPcache 与 JIT 禁用。Xdebug develop,debug，触发式，关闭发现和日志。DEBUG_HOST=host.docker.internal (Linux host-gateway)，DEBUG_PORT=9003，不发布端口。仅可信客户端；可临时 -d xdebug.log=/tmp/xdebug.log，之后删除日志。

```bash
make php ARGS="-d max_execution_time=17 -i"
```

### PhpStorm 人工验证

```bash
bash scripts/ide-fixture.sh prepare
```

从根目录在 Bash/Zsh 执行下方夹具命令，创建私有相邻目录、启动 php85、运行 check-env 和 doctor；保存准确 Cleanup 行。PhpStorm 打开输出 Project，选择本地 Docker default、输出 Compose 文件、php85、php、已有容器 exec。Environment variables 留空，Project 映射 /project。Name 须一致，不导入应用 dotenv，不使 IDE 独立 build/run。Run debug-target.php 输出 42、退出 0。第 8 行断点检查本地文件、调用栈、$probe = 21，第 9 行 $result = 42，继续。PhpStorm 2026.3.1 (263.8311.189) 已验证 php85 和其他四条线的 Run/Debug 和断点值。

### 终端调试

CLI 入站会话设置 Settings → PHP → Servers：Name phpkit-cli、Host localhost、Port 80、Debugger Xdebug、Project → /project。仅路径映射记录，不启动 HTTP。监听 9003，第 8 行断点；从打印的 Toolkit 运行下面命令，确认断点/调用栈，继续输出 42 和退出 0。php83/php84 选定 make up，php82/php81 选 make up-legacy，在 exec 前加 --profile legacy。选择器、映射与 serverName 须一致。

```bash
make check-env && docker --context default compose -f compose.yaml exec -T -e PHP_IDE_CONFIG=serverName=phpkit-cli -e XDEBUG_TRIGGER=1 php85 php /project/debug-target.php
```

复用夹具时 make down 保留卷。删除夹具前关闭 IDE 项目，从原根目录执行输出的精确 cleanup ID。prepare 遇错尝试清理；cleanup 拒绝时保留夹具和错误。普通操作仅在外部空闲 helper 不在模型中、名称精确 <project>_phpstorm_helpers_PS-N.N.N、driver/scope local、无 options、Compose 标签一致、无实例标签及消费者（含停止）时保持不动。新夹具拒绝已有资源。夹具清理须挂载事件或匹配的私有 .phpstorm-proof-* 凭证，以及完整元数据（含创建时间）；不复制或伪造凭证。无历史时检查确切卷和消费者，无独立证据则保留。IDE 查找时名称不应仅靠大小写、连字符或下划线区分；保留现有实例路径与名称。

## 检查

这些命令在独立合成测试副本中执行实际测试；HOST_CALLBACK=yes 验证宿主机网关回连，DELETE_TEST_VOLUMES=yes 只允许删除已证明归属的测试卷。不设置后者则保留副本和卷。不执行全局 prune。CI 分别检查静态、现代与旧版 smoke、三服务启动、隔离、项目切换及 IDE CLI 集成。图形界面验收仍需人工完成。

```bash
bash tests/static.sh
bash tests/ide-integration.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
```

## 来源和许可证

官方 PHP 镜像、PHP 生命周期、Debian、Xdebug 兼容性见下方。PHP 8.1–8.5 为 PHP License 3.01；PHP 8.6 BSD-3-Clause。Debian 软件包来自签名仓库，版本可能变化。PECL 精确归档校验和，Xdebug 与公布校验和比对。Redis/memcached/Imagick PHP License；igbinary BSD-3-Clause；YAML MIT；Xdebug Xdebug 1.03。Composer、WP-CLI MIT，Symfony CLI AGPL-3.0，Laravel Installer 与 lock 库 MIT。工具构建时下载，dist 归档签名未独立验证。无已知警报不等于整体安全。

- [Official PHP images](https://github.com/docker-library/official-images/blob/master/library/php)
- [PHP supported versions](https://www.php.net/supported-versions.php)
- [Debian](https://www.debian.org/releases/)
- [Xdebug compatibility](https://xdebug.org/docs/compat)
- [PECL](https://pecl.php.net/)
- [Composer](https://getcomposer.org/download/)
- [Symfony CLI](https://github.com/symfony-cli/symfony-cli/releases/tag/v5.23.0)
- [WP-CLI](https://github.com/wp-cli/wp-cli/releases/tag/v3.0.1)
- [Laravel Installer](https://packagist.org/packages/laravel/installer)
- [Deployer](https://deployer.org/docs/8.x/installation)

[开始使用](../guides/getting-started.md) · [操作与 Make 命令](../guides/operations.md) · [故障排查](../guides/troubleshooting.md)
