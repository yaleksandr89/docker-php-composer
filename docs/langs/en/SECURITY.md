# Security policy

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/SECURITY.md) | **Selected** | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/SECURITY.md) |

Until the first Release, reports are accepted for current master. Modern PHP 8.3–8.5 is verified; 8.2 is transitional and 8.1 EOL with explicit startup and no guarantee of upstream fixes. 8.6, 8.0 and 7.4 are unsupported.

A container with a writable bind can alter sources; never execute untrusted code. The Docker daemon grants host-level authority. Do not mount the socket, HOME or keys; use SSH/auth only through a separately considered opt-in. Xdebug connects outbound to a trusted client. Old PHP and OS packages may contain unpatched vulnerabilities.

Report vulnerabilities through the private GitHub form. If unavailable, request a private channel in an Issue without technical details. Include SHA, PHP service, OS/architecture, Docker/Compose, impact and minimal synthetic reproduction. Do not submit real .env files, keys, tokens, application logs or exploits. Coordinate disclosure with the maintainer; no fixed SLA or bounty is promised.

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[Matrix, configuration and PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/reference/runtime.md)
