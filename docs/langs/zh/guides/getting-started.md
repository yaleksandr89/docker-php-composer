# 开始使用

## 准备环境

已验证环境：Ubuntu 26.04、linux/amd64、本地 Docker Engine 与 Compose（v2 接口）、GNU Make、Bash、Git、Python 3 和 Ubuntu 标准工具（含 flock）。静态测试还需 Zsh。宿主机无需 PHP 或 Composer。其他系统和架构尚未验证。

以有权访问系统 Docker socket 的普通用户在工具集根目录运行 Make。default context 必须指向 unix:///var/run/docker.sock（root 所有）；不支持 rootless 或远程 context。首次构建需要访问官方镜像和软件包来源。

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

编辑 Compose 同目录生成的 `.env`，将 `HOST_PROJECT_PATH` 设为独立可信项目的已存在绝对路径。不要用 source 执行 .env。启动前检查实例名和配置。

```bash
make check-env
make config
make up
make ps
make doctor
```

make up 启动三个现代服务。未指定版本的单服务命令使用 PHP 8.5；make down 保留卷和缓存。

PHP 8.5 不包含 igbinary 及 Redis/memcached 的相关集成。需要 ext-igbinary 时选择 8.3 或 8.4。PHP 8.2 为过渡版本（安全支持至 2026-12-31），PHP 8.1 已 EOL。旧版本需显式启动，不适合不可信代码。

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

在 Settings → PHP → CLI Interpreter 中添加 Docker Compose，选择同一个 compose.yaml、服务 php85、可执行文件 php，Lifecycle 选择 Connect to existing container (exec)。Environment variables 保持为空，将项目根目录映射到 /project。先通过 Make 启动服务；IDE 直接调用会绕过 Make 的保护。

更新此前使用 docker-compose.yml 的副本时，在 PhpStorm 解释器中选择 `compose.yaml`。Compose 项目、服务和卷名称及 /project 保持不变。通过 Make 启动所选服务；没有 PHP 选择标签的旧镜像按需重新构建。不要保留第二个 Compose 文件或删除现有卷。

[版本矩阵、配置与 PhpStorm](../reference/runtime.md)

## 旧配置迁移

使用原 .docker.env 在旧副本中检查并停止其自身资源，保存数据。将 .docker.env 移到工具集外的私有位置，执行 make init 后手动将值迁移到新 .env。不要覆盖已有普通 .env；若有旧符号链接，仅移除该链接。不再使用 PHP_VERSION 和 COMPOSER_VERSION。在 IDE 中重新选择服务。发生名称冲突时保留其他资源，不伪造标签。

[操作与 Make 命令](operations.md) · [故障排查](troubleshooting.md)
