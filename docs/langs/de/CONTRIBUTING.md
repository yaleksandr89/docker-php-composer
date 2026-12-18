# Mitwirken

## Sprache auswählen

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/CONTRIBUTING.md) | **Deutsch** |

Melden Sie Fehler über [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues); bei Schwachstellen gilt die [Sicherheitsrichtlinie](https://github.com/yaleksandr89/php-project-skeleton/security/policy).

## Vor dem Öffnen eines PR

- Wesentliche Änderungen an API, Kompatibilität, Abhängigkeiten und Sicherheit vorher besprechen.
- Task-Branch und signierte Conventional Commits mit russischer Beschreibung verwenden.
- Vor PR den gesamten Diff prüfen, `composer check` und `git diff --check` ausführen und reale Ergebnisse sowie Grenzen nennen.
- Sechs Sprachen synchron halten; nur synthetische Daten.
- Geheimnisse und Schwachstellendetails nicht öffentlich offenlegen.

Befehle und Codeanforderungen stehen unter [Entwicklung](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/development.md).

```bash
# Fixierte Versionen installieren
composer install

# Alle Qualitätsprüfungen ausführen
composer check

# Whitespace-Fehler prüfen
git diff --check
```
