# Primeros pasos

## Preparación

Entorno verificado: Ubuntu 26.04, linux/amd64, Docker Engine local con Compose (interfaz v2), GNU Make, Bash, Git, Python 3 y utilidades estándar de Ubuntu, incluido flock. Las pruebas estáticas también requieren Zsh. No se necesita PHP ni Composer en el host. Otras plataformas no se han verificado.

Ejecuta Make desde la raíz como usuario normal con acceso al socket Docker del sistema. El contexto default debe apuntar a unix:///var/run/docker.sock (propiedad de root); no se admiten contextos rootless ni remotos. La primera compilación requiere acceso a fuentes oficiales de imágenes y paquetes.

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Edita el `.env` generado junto a Compose. Define `HOST_PROJECT_PATH` como una ruta absoluta existente a un proyecto de confianza separado. No ejecutes source sobre .env. Comprueba el nombre de instancia y la configuración antes de iniciar.

```bash
make check-env
make config
make up
make ps
make doctor
```

make up inicia los tres servicios modernos. Los comandos de un solo servicio sin selector usan PHP 8.5; make down conserva volúmenes y cachés.

PHP 8.5 no incluye igbinary ni sus integraciones con Redis/memcached. Para ext-igbinary elige 8.3 o 8.4. PHP 8.2 es transitorio (soporte de seguridad hasta el 31-12-2026); PHP 8.1 está fuera de soporte (EOL). Las líneas antiguas requieren inicio explícito y no son seguras para código no confiable.

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

En Settings → PHP → CLI Interpreter añade Docker Compose con el mismo compose.yaml, servicio php85, binario php y Lifecycle: Connect to existing container (exec). Deja Environment variables vacío y asigna la raíz de la aplicación a /project. Inicia el servicio con Make; las llamadas directas del IDE omiten sus protecciones.

Al actualizar una copia que usaba docker-compose.yml, selecciona `compose.yaml` en los intérpretes de PhpStorm. Se conservan los nombres del proyecto Compose, servicios, volúmenes y /project. Inicia el servicio con Make; la imagen sin etiqueta de selección PHP se recompila cuando sea necesario. No mantengas un segundo archivo Compose ni borres los volúmenes existentes.

[Matriz, configuración y PhpStorm](../reference/runtime.md)

## Migración de la configuración antigua

En la copia antigua con su .docker.env, comprueba y detén sus propios recursos y guarda los datos. Traslada .docker.env a una ubicación privada fuera del toolkit y migra los valores manualmente al nuevo .env después de make init. No sobrescribas un .env normal existente; elimina solo el enlace antiguo si lo hay. PHP_VERSION y COMPOSER_VERSION ya no se usan. Elige los servicios nuevos en el IDE. Si hay colisión, conserva recursos ajenos y no falsifiques etiquetas.

[Operaciones y comandos Make](operations.md) · [Diagnóstico](troubleshooting.md)
