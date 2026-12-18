# Mitwirken

## Sprache auswählen

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/CONTRIBUTING.md) | **Ausgewählt** |

Änderungen an Make-Schnittstelle, PHP-Matrix, Abhängigkeiten, Mounts und Sicherheit vorab besprechen. Eigenen Branch erstellen, signierte Conventional Commits mit russischer Beschreibung verwenden. Gesamten Diff, relevante Tests in Wegwerfkopien, sechs Sprachen und Geheimnisfreiheit prüfen. Keine Tests an echten Projekten und kein Host-PHP für Tests installieren.

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [Sicherheitsrichtlinie](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## Prüfungen

Diese Befehle führen echte Tests in getrennten synthetischen Kopien aus; HOST_CALLBACK=yes prüft den Host-Gateway, DELETE_TEST_VOLUMES=yes erlaubt nur das Löschen nachweislich eigener Test-Volumes. Ohne Letzteres bleiben Kopien und Volumes erhalten. Kein globaler prune. CI prüft Statik, moderne und alte Smoke-Tests getrennt, Start aller drei Dienste, Isolation, Wechsel und IDE-CLI-Integration. GUI-Abnahme bleibt manuell.

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[Betrieb und Make-Befehle](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/guides/operations.md)
