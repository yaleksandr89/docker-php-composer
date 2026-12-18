# 安全策略

## 选择语言

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/SECURITY.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/SECURITY.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/SECURITY.md) | **已选择** | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/SECURITY.md) |

首次 Release 前，接受基于当前 master 的报告。PHP 8.3–8.5 已验证；8.2 为过渡版本，8.1 已 EOL，须显式启动，不保证上游修复。8.6、8.0 和 7.4 不支持。

可写挂载的容器可以修改源码；不要执行不可信代码。Docker daemon 拥有宿主机级权限。不要挂载 socket、HOME 或密钥；SSH/auth 必须另行评估并显式启用。Xdebug 向可信客户端回连。旧 PHP 和系统软件包可能存在未修复漏洞。

通过 GitHub 私密漏洞表单报告。若不可用，可在 Issue 中请求私密沟通渠道，不披露技术细节。提供 SHA、PHP 服务、系统/架构、Docker/Compose、影响及最小合成复现步骤。不要提交真实 .env、密钥、令牌、应用日志或攻击利用代码。与维护者协调披露，不承诺固定 SLA 或奖励。

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[版本矩阵、配置与 PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/reference/runtime.md)
