# Contribuir

## Elige un idioma

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/CONTRIBUTING.md) | **Seleccionado** | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/CONTRIBUTING.md) |

Discute antes los cambios de interfaz Make, matriz PHP, dependencias, montajes y seguridad. Crea una rama separada; usa Conventional Commits firmados con descripción en ruso. Revisa el diff completo, pruebas pertinentes en copias desechables, seis idiomas y ausencia de secretos. No pruebes proyectos reales ni instales PHP en el host para las pruebas.

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [Política de seguridad](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## Pruebas

Estos comandos ejecutan pruebas reales en copias sintéticas independientes; HOST_CALLBACK=yes verifica la conexión por la puerta de enlace, DELETE_TEST_VOLUMES=yes permite borrar únicamente volúmenes de prueba cuya propiedad se ha comprobado. Sin este último, se conservan copias y volúmenes. Sin prune global. CI comprueba estática, smoke modern y legacy separados, arranque de las tres líneas, aislamiento, cambio de proyecto e integración CLI del IDE. La aceptación GUI es manual.

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[Operaciones y comandos Make](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/guides/operations.md)
