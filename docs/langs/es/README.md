# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](../../../LICENSE)

![Portada de la plantilla de proyectos PHP](../../assets/php-project-skeleton-readme-cover.png)

## Elija un idioma

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | **Español** | [中文](../zh/README.md) | [Français](../fr/README.md) | [Deutsch](../de/README.md) |

<!-- skeleton-overview:start -->
Plantilla para proyectos `PHP` independientes con `Composer`, carga automática `PSR-4`, `PHPUnit`, `PHPStan`, `PHP-CS-Fixer` y `GitHub Actions`. El tipo de proyecto (`HTTP`, `CLI` u otro) se elige durante el desarrollo; no se incluye un punto de entrada.
<!-- skeleton-overview:end -->

## Requisitos

- Ejecución: `PHP 8.3–8.6`.
- Comprobaciones completas: `PHP 8.5`, `Composer 2` y extensiones de desarrollo necesarias (`DOM`, `XML`, `XMLWriter`, `mbstring`, `tokenizer`, `ctype`, `filter` e `iconv`).
- La cobertura local requiere `Xdebug` o `PCOV`.

## Inicio rápido

<!-- skeleton-clone:start -->
**¿Va a crear un proyecto?** Siga la [guía paso a paso](getting-started.md): Local-first o GitHub-first, vista previa, aplicación, limpieza y configuración de GitHub. Los comandos siguientes solo comprueban la plantilla.

Clone la plantilla para comprobar su infraestructura.

```bash
# Clonar el repositorio
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# Entrar en el directorio del proyecto
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# Instalar las versiones fijadas
composer install

# Ejecutar todos los controles de calidad
composer check
```

## API de ejemplo

`Example::repeat()` repite una cadena entre 0 y 10 veces inclusive. Fuera del intervalo lanza `InvalidArgumentException`. Es un ejemplo reemplazable, no la lógica de dominio del futuro proyecto.

```bash
# Ejecutar el ejemplo mediante la carga automática de Composer
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

Salida esperada:

```text
ababab
```

## Documentación

- [Crear un proyecto](getting-started.md)
- [Desarrollo](development.md)
- [Contribuir](CONTRIBUTING.md)
- [Política de seguridad](SECURITY.md)

## Comentarios y soporte

- Errores reproducibles: [GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues).
- Preguntas e ideas: [GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions).

---

<p align="center">
  Si el proyecto le resultó útil, dele una estrella en GitHub para que otros desarrolladores lo encuentren más fácilmente. 🤘
</p>
