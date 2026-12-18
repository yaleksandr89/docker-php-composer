# Política de seguridad

## Elige un idioma

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/SECURITY.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/SECURITY.md) | **Seleccionado** | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/SECURITY.md) |

Hasta el primer Release se reciben informes sobre master actual. Se verifican PHP 8.3–8.5 modernos; 8.2 es transitorio y 8.1 EOL, con inicio explícito y sin garantía de correcciones upstream. 8.6, 8.0 y 7.4 no se admiten.

Un contenedor con bind escribible puede modificar el código; no ejecutes código no confiable. Docker daemon concede autoridad sobre el host. No montes el socket, HOME ni claves; SSH/auth solo de forma voluntaria y evaluada por separado. Xdebug conecta a un cliente de confianza. PHP antiguo y paquetes del SO pueden contener vulnerabilidades sin parche.

Informa mediante el formulario privado de GitHub. Si no está disponible, solicita un canal privado en un Issue sin detalles técnicos. Incluye SHA, servicio PHP, SO/arquitectura, Docker/Compose, impacto y reproducción mínima sintética. No envíes .env reales, claves, tokens, logs de aplicaciones ni exploits. Coordina la divulgación; no se promete SLA ni recompensa.

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[Matriz, configuración y PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/reference/runtime.md)
