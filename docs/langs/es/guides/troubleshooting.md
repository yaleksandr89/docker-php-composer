# Diagnóstico

Es un entorno CLI local para proyectos de confianza, no un sandbox ni un stack de producción. El código y los scripts/plugins de Composer pueden modificar los archivos montados del host.

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## Si algo falla

- Si check-env falla, revisa el contexto local, nombre Compose, rutas canónicas absolutas y UID/GID distintos de cero. No borres volúmenes ajenos; las colisiones pueden persistir tras down.
- Si un servicio no está activo, inicia la línea elegida y revisa make ps, versions y doctor con el mismo selector PHP. No cambies silenciosamente de intérprete.
- Si Xdebug no conecta, revisa DEBUG_HOST de confianza, DEBUG_PORT (9003), listener del IDE, firewall y rutas. Xdebug conecta hacia fuera; el contenedor no publica puertos.
- Si un helper de PhpStorm causa un rechazo, no toques volúmenes desconocidos o en uso. Para la fixture usa el ID indicado y el comando cleanup exacto; nunca borres por prefijo sin verificar la propiedad.

Informa mediante el formulario privado de GitHub. Si no está disponible, solicita un canal privado en un Issue sin detalles técnicos. Incluye SHA, servicio PHP, SO/arquitectura, Docker/Compose, impacto y reproducción mínima sintética. No envíes .env reales, claves, tokens, logs de aplicaciones ni exploits. Coordina la divulgación; no se promete SLA ni recompensa.

[Matriz, configuración y PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
