# Desarrollo

## Entorno de desarrollo

Ejecute los comandos desde la raíz del repositorio.

- Versione `composer.lock` en Git; genérelo con `PHP 8.5`.
- CI resuelve dependencias recientes en `PHP 8.3–8.6` en `Linux` y `Windows`.
- `PHPStan` apunta a `PHP 8.3`; `PHPUnit 12` y `PHPUnit 13` comparten las pruebas.

> [!NOTE]
> Antes de actualizar las herramientas, compruebe la [compatibilidad oficial de PHP-CS-Fixer](https://cs.symfony.com/) con la última versión estable de `PHP`. Los controles completos se ejecutan por ahora con `PHP 8.5`. No omita la comprobación de versión ni use `--ignore-platform-reqs`.

## Comandos

```bash
# Instalar las versiones fijadas
composer install

# Ejecutar PHPUnit
composer test

# Ejecutar PHPStan
composer analyse

# Comprobar el estilo del código
composer cs:check

# Ejecutar todos los controles de calidad
composer check
```

## Archivos y comprobaciones

- `composer cs:fix` modifica el código; `composer update` cambia `composer.lock` y `vendor/`.
- `composer coverage` requiere un controlador de cobertura y escribe el informe en `.build/`. No lo envíe a servicios externos.
- No incluya `vendor/`, `.build/` ni secretos en commits.

Al reemplazar `Example`, actualice la prueba de ejecución en `.github/workflows/ci.yml`. Si añade dependencias de ejecución, compruebe la instalación sin dependencias de desarrollo.

## Reglas de desarrollo

- Siga `PER-CS 3.1` y `PSR-1`; active `strict_types`.
- Use tipos nativos, identificadores en inglés y tratamiento explícito de errores.
- Escriba comentarios útiles en ruso (`RU:`), seguidos del equivalente en inglés (`EN:`).
- Mantenga el núcleo independiente de frameworks; añada dependencias y arquitectura solo si son necesarias.
- Escriba pruebas deterministas del comportamiento normal, errores y regresiones.
