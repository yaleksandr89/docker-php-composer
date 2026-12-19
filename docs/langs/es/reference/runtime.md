# Matriz, configuración y PhpStorm

## Matriz de compatibilidad

Verificado el 15–18 de diciembre de 2026 en Ubuntu 26.04, linux/amd64, Docker Engine 29.10.2, Compose v5.8.1 (interfaz v2). `compose.yaml` selecciona etiquetas oficiales CLI/trixie para PHP 8.2–8.5 en linux/amd64 según el `.env` local: minor o parche exacto de la misma línea; PHP 8.1.34 sigue fijado por digest (CLI/bookworm). Parches verificados el 15–18 de diciembre de 2026 antes del cambio a etiquetas móviles: 8.5.13, 8.4.28, 8.3.37, 8.2.36 y 8.1.34. Son resultados históricos, no las versiones actuales de las imágenes. Otras arquitecturas y plugins antiguos no se han probado.

| PHP CLI | Servicio | Debian | Nivel y herramientas |
|---|---|---|---|
| 8.5.x | php85 | trixie | Moderno; Deployer 8.0.5; sin igbinary ni sus integraciones Redis/memcached |
| 8.4.x | php84 | trixie | Moderno; Deployer 8.0.5 |
| 8.3.x | php83 | trixie | Moderno; Deployer 8.0.5 |
| 8.2.x | php82 | trixie | Transitorio; sin Deployer; soporte de seguridad hasta 31-12-2026 |
| 8.1.34 | php81 | bookworm | EOL; sin Deployer ni Laravel Installer |

PHP 8.6 se aplaza hasta Xdebug estable compatible y pruebas completas. PHP 7.4 y 8.0 están deshabilitados. PHP 8.1 tiene una vulnerabilidad conocida sin corregir de respuestas HTTP ([aviso](https://github.com/php/php-src/security/advisories/GHSA-mmf9-xm3v-hg2x)); no proceses respuestas no confiables. Probar EOL no garantiza seguridad.

igbinary 3.2.16 requiere una cabecera eliminada en PHP 8.5; 3.2.17RC1 es preliminar. Redis y memcached conservan la serialización PHP normal. Si necesitas ext-igbinary o datos codificados con igbinary, elige una línea compatible y separa claves o planifica la conversión; no interpretes esos valores como serialización PHP normal.

Composer 2.11.4, Symfony CLI 5.23.0, WP-CLI 3.0.1; Laravel Installer 5.33.0 salvo PHP 8.1. Laravel se instala desde su lock revisado en /opt/laravel con scripts/plugins desactivados. Usa vendor/bin de la aplicación para sus herramientas. Deployer 8.0.5 se fija en tools/deployer/composer.lock (manifest ~8.0.5), instalado como herramienta inmutable de root en /opt/tools/deployer; /usr/local/bin/dep es el enlace. Ausente en 8.1–8.2. versions y doctor diagnostican desde /opt. En make shell, dep list o incluso version/help pueden cargar recetas; tareas PHP/YAML pueden modificar archivos del host y acceder a red, incluidas comprobaciones de actualización y telemetría. El despliegue real requiere credenciales aparte y no forma parte de las pruebas.

Para revisar el lock de Deployer, utiliza una copia del manifiesto en PHP 8.3.37, Composer 2.11.4 y estado temporal vacío. La compilación solo instala, sin plugins/scripts. Verifica versiones, fuentes, soporte, licencias, validación estricta y auditoría del lock; recompila y prueba las cinco líneas. Referencias source/dist fijadas, sin checksums dist. El lock actual usa MIT.

```bash
composer --no-plugins --no-scripts update --with deployer/deployer:8.0.5 --no-install --prefer-dist
composer --no-plugins --no-scripts validate --strict
composer --no-plugins --no-scripts audit --locked --abandoned=fail
```

Módulos requeridos y aserciones: tests/runtime.php. Redis 6.3.0, memcached 3.4.0, igbinary 3.2.16 salvo 8.5, Imagick 3.8.1, YAML 2.3.0, Xdebug 3.5.3. GD admite JPEG/PNG; se verifican PDO MySQL/PostgreSQL/SQLite. Drivers adicionales y extensiones necesitan un caso real y prueba de compatibilidad.

## Migración de la configuración antigua

En la copia antigua con su .docker.env, comprueba y detén sus propios recursos y guarda los datos. Traslada .docker.env a una ubicación privada fuera del toolkit y migra los valores manualmente al nuevo .env después de make init. No sobrescribas un .env normal existente; elimina solo el enlace antiguo si lo hay. PHP_VERSION y COMPOSER_VERSION ya no se usan. Elige los servicios nuevos en el IDE. Si hay colisión, conserva recursos ajenos y no falsifiques etiquetas.

## Configuración y límites de confianza

Usa un .env normal local creado sin sobrescribir por make init desde .env.example. No lo ejecutes con source ni uses el dotenv de la aplicación. KEY=value sin comillas, líneas vacías y comentarios # completos; duplicados, campos desconocidos e interpolación rechazados. make init genera el nombre Compose en minúsculas desde la carpeta, TOOLKIT_PATH canónico, HOST_UID y HOST_GID. Ruta existente escribible y propiedad del usuario, al menos tres componentes, sin symlinks, carpetas ocultas/sistema ni HOME completo. Se admiten espacios internos. UID/GID distintos de cero; colisiones de cuenta impiden la compilación. Solo socket Unix local default; no overrides DOCKER_HOST/DOCKER_CONFIG/builder. Configuración de registro anónima temporal. Red para descargas oficiales; sin claves host ni auth.json por defecto.

Es un entorno CLI local para proyectos de confianza, no un sandbox ni un stack de producción. El código y los scripts/plugins de Composer pueden modificar los archivos montados del host.

Las etiquetas local.php.instance identifican recursos reutilizables por nombre Compose, ruta canónica del toolkit y UID/GID. La ruta anterior es histórica en imagen/red/volumen; en contenedor debe coincidir con el bind real /project. Antes de down/up tras un cambio, Make permite inspección/compilación pero bloquea ejecución sobre bind antiguo. Rechaza colisiones incluso tras down. flock serializa operaciones por nombre. Compose/IDE directos omiten protecciones de Make: revisa contexto, env, nombre y modelo sin overrides. No cambies configuración durante la operación.

Para cambiar de proyecto de forma secuencial, modifica solo HOST_PROJECT_PATH en .env y ejecuta los comandos de abajo. La carpeta anterior puede haber desaparecido. Se conservan home y cachés y se reutiliza la imagen; ejecuta make build explícitamente para actualizarla. Comprueba la nueva asignación del IDE. Para trabajar en paralelo usa copias con nombres únicos y rutas de aplicaciones distintas.

```bash
make down && make up
```

## Comandos Make

| Make | Efecto |
|---|---|
| `help, init, check-env, config` | Ayuda, crear env ausente, validar recursos/configuración, JSON resuelto. |
| `build, rebuild, up` | Sin selector, compila/inicia las líneas modernas. PHP=8.4 selecciona solo php84. build actualiza la base (--pull); rebuild también desactiva la caché. up compila cuando hace falta sin forzar pull y puede reutilizar la imagen al cambiar de proyecto. Se permite build/rebuild PHP=8.2 explícito; 8.1 sigue fijado. |
| `up-legacy PHP=8.2, up-legacy PHP=8.1` | Una línea antigua explícita, conserva el selector para ejecución y diagnóstico. |
| `restart, logs, shell` | Reiniciar servicio, seguir logs hasta Ctrl+C, abrir Bash. |
| `php, composer` | PHP/Composer en /project con ARGS. |
| `versions, modules, ini, doctor` | Versiones, extensiones, INI y comprobación real. |
| `ps, containers, images, resources` | Servicios activos, contenedores incluso detenidos, imágenes y resumen. |
| `down, clean CONFIRM=project` | Elimina contenedores y red de la instancia, también legacy; conserva fuentes, imágenes y volúmenes. |
| `test, test PHP=8.4` | Prueba moderna completa con aislamiento o estática y smoke de una línea. |

Los comandos de una línea usan php85 activa por defecto; no autoinicio ni fallback. Cada instancia/línea tiene volumen /home/project con .composer y .cache/composer; las herramientas /opt no quedan ocultas. ARGS se divide en espacios/tabulaciones; comillas internas no agrupan. Para argumentos complejos, valida la instancia y usa Compose directo como se indica.

```bash
make check-env && docker --context default compose --env-file .env -f compose.yaml exec php84 php -r 'echo PHP_VERSION, PHP_EOL;'
```

## Configuración PHP y depuración

El PHP nativo /usr/local/bin/php coincide con PHP_BINARY. CLI max_execution_time=0, max_input_time=-1; memory_limit=2048M por script, no reserva Docker. Límites de solicitudes/carga no crean HTTP. COMPOSER_PROCESS_TIMEOUT=1200 segundos para subprocesos, TZ UTC. Tras cambiar INI/env ejecuta up para la línea. Errores locales pueden contener datos. Antes de 8.5 OPcache carga antes de Xdebug; en 8.5 es integrado. OPcache CLI y JIT desactivados. Xdebug develop,debug por disparador, sin detección ni logs. DEBUG_HOST=host.docker.internal vía host-gateway Linux, DEBUG_PORT=9003 sin publicar puerto. Solo cliente confiable. Temporalmente -d xdebug.log=/tmp/xdebug.log y elimina el log.

```bash
make php ARGS="-d max_execution_time=17 -i"
```

### Comprobación manual de PhpStorm

```bash
bash scripts/ide-fixture.sh prepare
```

Desde la raíz, ejecuta la fixture en Bash o Zsh. Crea carpetas privadas vecinas, inicia php85 y realiza check-env y doctor; conserva la línea Cleanup exacta. Abre Project en PhpStorm, Docker default local, Compose indicado, servicio php85, php y exec existente. Environment variables vacío, Project → /project. Name debe coincidir; no importes dotenv de aplicación ni hagas build/run independiente en IDE. Ejecuta debug-target.php: 42, código 0. Breakpoint línea 8; archivo local, pila, $probe = 21; paso línea 9, $result = 42, reanuda. PhpStorm 2026.3.1 (263.8311.189) verificado en php85 y las otras cuatro líneas, Run/Debug y valores.

### Depuración desde terminal

Para sesión CLI entrante configura Settings → PHP → Servers: Name phpkit-cli, Host localhost, Port 80, Debugger Xdebug, Project → /project. Es un registro de rutas, no un servicio HTTP. Escucha 9003 y breakpoint línea 8; desde Toolkit ejecuta el comando de abajo. Comprueba pausa/pila y continúa hasta 42/salida 0. php83/php84 con make up seleccionado, php82/php81 con make up-legacy y --profile legacy antes de exec. Usa selector, mapping y serverName correctos.

```bash
make check-env && docker --context default compose -f compose.yaml exec -T -e PHP_IDE_CONFIG=serverName=phpkit-cli -e XDEBUG_TRIGGER=1 php85 php /project/debug-target.php
```

Para reutilizar fixture, make down conserva volúmenes. Para eliminarla cierra IDE y ejecuta cleanup con ID exacto impreso desde raíz original. prepare intenta limpiar ante fallo. Conserva fixture/error si cleanup rechaza. Operaciones normales dejan helper externo inactivo intacto solo si ausente del modelo, nombre <project>_phpstorm_helpers_PS-N.N.N exacto, driver/scope local, sin opciones, labels Compose coincidentes, sin label de instancia ni consumidores incluso detenidos. Una fixture nueva rechaza recursos existentes. Limpieza requiere eventos de montaje o recibo privado .phpstorm-proof-* correspondiente y metadatos completos, creación incluida; no copies/falsifiques recibos. Sin historial inspecciona volumen exacto y consumidores; conserva sin prueba independiente. Nombres únicos no deben diferir solo por mayúsculas, guion o subrayado; conserva rutas/nombres activos.

## Pruebas

Estos comandos ejecutan pruebas reales en copias sintéticas independientes; HOST_CALLBACK=yes verifica la conexión por la puerta de enlace, DELETE_TEST_VOLUMES=yes permite borrar únicamente volúmenes de prueba cuya propiedad se ha comprobado. Sin este último, se conservan copias y volúmenes. Sin prune global. CI comprueba estática, smoke modern y legacy separados, arranque de las tres líneas, aislamiento, cambio de proyecto e integración CLI del IDE. La aceptación GUI es manual.

```bash
bash tests/static.sh
bash tests/ide-integration.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
```

## Fuentes y licencias

Imágenes oficiales PHP, ciclo de vida PHP, Debian y compatibilidad Xdebug en enlaces siguientes. PHP 8.1–8.5 PHP License 3.01; PHP 8.6 BSD-3-Clause. Paquetes Debian de repositorios firmados; versiones variables. Checksums de archivos PECL, Xdebug cotejado con suma publicada. Redis/memcached/Imagick PHP License, igbinary BSD-3-Clause, YAML MIT, Xdebug Xdebug 1.03. Composer y WP-CLI MIT; Symfony CLI AGPL-3.0; Laravel Installer y lock MIT. Descargas durante build; firmas individuales dist no verificadas independientemente. Auditoría sin avisos no garantiza seguridad global.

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

[Primeros pasos](../guides/getting-started.md) · [Operaciones y comandos Make](../guides/operations.md) · [Diagnóstico](../guides/troubleshooting.md)
