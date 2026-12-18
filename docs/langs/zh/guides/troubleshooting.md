# 故障排查

这是可信项目的本地 CLI 环境，并非沙箱或生产环境。项目代码及 Composer 脚本/插件可修改宿主机挂载的文件。

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## 故障处理

- check-env 失败时检查本地 context、Compose 名称、规范绝对路径和非零 UID/GID。不要删除其他实例的卷；down 后仍可能有冲突。
- 服务未运行时启动所选版本，并以相同 PHP 选择运行 make ps、versions 和 doctor。不要隐式回退到其他解释器。
- Xdebug 无法连接时检查可信 DEBUG_HOST、DEBUG_PORT（9003）、IDE 监听、firewall 和路径映射。Xdebug 主动向外连接，容器不发布端口。
- 若 PhpStorm helper 被拒绝，不要触碰未知或正在使用的卷。测试夹具按输出 ID 和确切 cleanup 命令处理；无归属证明不得按前缀删除。

通过 GitHub 私密漏洞表单报告。若不可用，可在 Issue 中请求私密沟通渠道，不披露技术细节。提供 SHA、PHP 服务、系统/架构、Docker/Compose、影响及最小合成复现步骤。不要提交真实 .env、密钥、令牌、应用日志或攻击利用代码。与维护者协调披露，不承诺固定 SLA 或奖励。

[版本矩阵、配置与 PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
