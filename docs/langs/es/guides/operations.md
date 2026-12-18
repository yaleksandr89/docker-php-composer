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

## Detener y cambiar de proyecto

Para cambiar de proyecto de forma secuencial, modifica solo HOST_PROJECT_PATH en .env y ejecuta los comandos de abajo. La carpeta anterior puede haber desaparecido. Se conservan home y cachés y se reutiliza la imagen; ejecuta make build explícitamente para actualizarla. Comprueba la nueva asignación del IDE. Para trabajar en paralelo usa copias con nombres únicos y rutas de aplicaciones distintas.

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
