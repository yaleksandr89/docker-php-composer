# Contribuir

## Elija un idioma

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/CONTRIBUTING.md) | **Español** | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/CONTRIBUTING.md) |

Informe de errores en [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues); para vulnerabilidades siga la [política de seguridad](https://github.com/yaleksandr89/php-project-skeleton/security/policy).

## Antes de abrir un PR

- Discuta primero cambios sustanciales de API, compatibilidad, dependencias y seguridad.
- Cree una rama por tarea y Conventional Commits firmados con descripción rusa.
- Antes del PR revise todo el diff, ejecute `composer check` y `git diff --check` y declare resultados y limitaciones reales.
- Sincronice seis idiomas; use datos sintéticos.
- No divulgue secretos ni vulnerabilidades en incidencias públicas.

Consulte [Desarrollo](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/development.md) para los comandos y requisitos del código.

```bash
# Instalar las versiones fijadas
composer install

# Ejecutar todos los controles de calidad
composer check

# Comprobar errores de espacios
git diff --check
```
