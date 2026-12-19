# Operaciones y comandos Make

Es un entorno CLI local para proyectos de confianza, no un sandbox ni un stack de producción. El código y los scripts/plugins de Composer pueden modificar los archivos montados del host.

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## Actualizar PHP

Para actualizar todas las líneas modernas, ejecuta `make build && make up`. Para una línea:

```bash
make build PHP=8.4
make up PHP=8.4
make versions PHP=8.4
```

`make build` solicita la imagen oficial según la etiqueta minor o de parche exacto elegida en el `.env` local; `make rebuild` también desactiva la caché. Si la etiqueta Docker no está disponible, falla la compilación; una versión de seguridad de PHP puede preceder a su imagen Docker. `make up` no fuerza pull de la base en cada inicio. La compilación no reinicia contenedores; el siguiente up aplica la nueva imagen conservando código, home y caché. `make versions PHP=8.4` muestra la versión real y el registro de compilación indica el digest resuelto. Las etiquetas móviles no garantizan reproducibilidad byte por byte; no se actualizan automáticamente las versiones y locks de Composer, Xdebug, PECL ni las herramientas.

El `.env` local junto a `compose.yaml` admite `PHP83_VERSION=8.3`, `PHP84_VERSION=8.4`, `PHP85_VERSION=8.5` y `PHP82_VERSION=8.2`. Si se omiten, se usan esos valores minor. Para probar un parche exacto, establece p. ej. `PHP84_VERSION=8.4.28` y ejecuta los mismos comandos. Se rechazan otra línea, RC, etiquetas arbitrarias y valores vacíos. Si el contenedor en ejecución no coincide con la nueva selección, Make rechaza los comandos exec, diagnóstico y restart hasta `make up PHP=8.4` (los logs siguen disponibles). Restablece `PHP84_VERSION=8.4` y repite build y up para actualizar al parche actual. Un parche antiguo puede contener vulnerabilidades conocidas; ni siquiera una etiqueta de parche exacto fija el digest. No hace falta modificar archivos versionados ni incluir .env en un commit.

Para la línea transitoria 8.2, ejecuta `make build PHP=8.2 && make up-legacy PHP=8.2`. Tras el 31-12-2026 no se garantizan correcciones de PHP 8.2; una etiqueta disponible no implica soporte. Fijar el digest final o retirar la línea requiere una decisión del mantenedor. PHP 8.1 sigue fijado y requiere inicio legacy explícito; no hay migración automática entre líneas minor.

## Detener y cambiar de proyecto

Para cambiar de proyecto de forma secuencial, modifica solo HOST_PROJECT_PATH en .env y ejecuta los comandos de abajo. La carpeta anterior puede haber desaparecido. Se conservan home y cachés y se reutiliza la imagen solo si coincide la selección PHP; ejecuta make build explícitamente para actualizarla. Comprueba la nueva asignación del IDE. Para trabajar en paralelo usa copias con nombres únicos y rutas de aplicaciones distintas.

```bash
make down && make up
```

PHP 8.5 no incluye igbinary ni sus integraciones con Redis/memcached. Para ext-igbinary elige 8.3 o 8.4. PHP 8.2 es transitorio (soporte de seguridad hasta el 31-12-2026); PHP 8.1 está fuera de soporte (EOL). Las líneas antiguas requieren inicio explícito y no son seguras para código no confiable.

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## Pruebas

Estos comandos ejecutan pruebas reales en copias sintéticas independientes; HOST_CALLBACK=yes verifica la conexión por la puerta de enlace, DELETE_TEST_VOLUMES=yes permite borrar únicamente volúmenes de prueba cuya propiedad se ha comprobado. Sin este último, se conservan copias y volúmenes. Sin prune global. CI comprueba estática, smoke modern y legacy separados, arranque de las tres líneas, aislamiento, cambio de proyecto e integración CLI del IDE. La aceptación GUI es manual.

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[Matriz, configuración y PhpStorm](../reference/runtime.md) · [Diagnóstico](troubleshooting.md)
