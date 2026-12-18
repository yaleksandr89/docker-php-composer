# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](../../../LICENSE.md)

![Docker PHP Composer — intérpretes PHP CLI en contenedores para desarrollo local](../../assets/docker-php-composer-readme-cover.png)

## Elige un idioma

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | **Seleccionado** | [中文](../zh/README.md) | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

Entorno local de desarrollo PHP con Docker Compose: intérpretes CLI independientes, Composer, Xdebug y herramientas globales en contenedores. El código permanece en el host, montado en `/project`. PhpStorm puede usar el intérprete Compose correspondiente.

Es un entorno CLI local para proyectos de confianza, no un sandbox ni un stack de producción. El código y los scripts/plugins de Composer pueden modificar los archivos montados del host.

## Funciones

- Ejecuta PHP 8.3–8.5 a la vez o elige una línea; PHP 8.2 y 8.1 requieren un comando explícito.
- Composer, extensiones y herramientas CLI, con directorios home y cachés separados por línea.
- Xdebug mediante disparador y conexión de PhpStorm a contenedores existentes.
- Deployer 8.0.5 en líneas modernas, sin montar claves SSH por defecto.
- Cambio secuencial de proyectos de confianza o instancias independientes en paralelo.

## Arquitectura

```mermaid
flowchart TD
    I["PhpStorm / terminal"] --> C["Docker Compose: PHP CLI"]
    P["Proyecto de confianza en el host"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("Home/caché separados 8.3")]
    B --- V2[("Home/caché separados 8.4")]
    D --- V3[("Home/caché separados 8.5")]
```

## Requisitos

Entorno verificado: Ubuntu 26.04, linux/amd64, Docker Engine local con Compose (interfaz v2), GNU Make, Bash, Git, Python 3 y utilidades estándar de Ubuntu, incluido flock. Las pruebas estáticas también requieren Zsh. No se necesita PHP ni Composer en el host. Otras plataformas no se han verificado.

## Inicio rápido

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Edita el `.env` generado junto a Compose. Define `HOST_PROJECT_PATH` como una ruta absoluta existente a un proyecto de confianza separado. No ejecutes source sobre .env. Comprueba el nombre de instancia y la configuración antes de iniciar.

```bash
make check-env
make up
make ps
make versions
```

make up inicia los tres servicios modernos. Los comandos de un solo servicio sin selector usan PHP 8.5; make down conserva volúmenes y cachés.

PHP 8.5 no incluye igbinary ni sus integraciones con Redis/memcached. Para ext-igbinary elige 8.3 o 8.4. PHP 8.2 es transitorio (soporte de seguridad hasta el 31-12-2026); PHP 8.1 está fuera de soporte (EOL). Las líneas antiguas requieren inicio explícito y no son seguras para código no confiable.

```bash
make down
```

## Documentación

- [Primeros pasos](guides/getting-started.md)
- [Operaciones y comandos Make](guides/operations.md)
- [Diagnóstico](guides/troubleshooting.md)
- [Matriz, configuración y PhpStorm](reference/runtime.md)
- [Contribuir](CONTRIBUTING.md)

## Comentarios

- Errores reproducibles — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- Preguntas e ideas — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- Vulnerabilidades — [Política de seguridad](SECURITY.md).

---

<p align="center">
  Si te resulta útil el proyecto, dale una estrella en GitHub para que otros desarrolladores lo encuentren más fácilmente. 🤘
</p>
