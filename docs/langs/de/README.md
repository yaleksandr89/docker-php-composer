# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](../../../LICENSE)

![Titelseite der PHP-Projektvorlage](../../assets/php-project-skeleton-readme-cover.png)

## Sprache auswählen

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | [中文](../zh/README.md) | [Français](../fr/README.md) | **Deutsch** |

<!-- skeleton-overview:start -->
Vorlage für eigenständige `PHP`-Projekte mit `Composer`, `PSR-4`-Autoloading, `PHPUnit`, `PHPStan`, `PHP-CS-Fixer` und `GitHub Actions`. Der Projekttyp (`HTTP`, `CLI` oder ein anderer) wird bei der Entwicklung gewählt; ein Einstiegspunkt ist nicht vorgegeben.
<!-- skeleton-overview:end -->

## Voraussetzungen

- Laufzeit: `PHP 8.3–8.6`.
- Vollständige Prüfungen: `PHP 8.5`, `Composer 2` und benötigte Entwicklungs-Erweiterungen (`DOM`, `XML`, `XMLWriter`, `mbstring`, `tokenizer`, `ctype`, `filter` und `iconv`).
- Lokale Testabdeckung erfordert `Xdebug` oder `PCOV`.

## Schnellstart

<!-- skeleton-clone:start -->
**Neues Projekt erstellen?** Folgen Sie der [Schritt-für-Schritt-Anleitung](getting-started.md): Local-first oder GitHub-first, Vorschau, Anwenden, Bereinigung und GitHub-Einstellungen. Die folgenden Befehle prüfen nur die Vorlage selbst.

Klonen Sie die Vorlage, um ihre Infrastruktur zu prüfen.

```bash
# Repository klonen
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# Ins Projektverzeichnis wechseln
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# Fixierte Versionen installieren
composer install

# Alle Qualitätsprüfungen ausführen
composer check
```

## Beispiel-API

`Example::repeat()` wiederholt einen String 0 bis 10 Mal einschließlich. Werte außerhalb des Bereichs lösen `InvalidArgumentException` aus. Dies ist ein austauschbares Beispiel, keine Fachlogik des künftigen Projekts.

```bash
# Beispiel über Composer-Autoloading ausführen
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

Erwartete Ausgabe:

```text
ababab
```

## Dokumentation

- [Projekt erstellen](getting-started.md)
- [Entwicklung](development.md)
- [Mitwirken](CONTRIBUTING.md)
- [Sicherheitsrichtlinie](SECURITY.md)

## Feedback

- Reproduzierbare Fehler: [GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues).
- Fragen und Ideen: [GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions).

---

<p align="center">
  Wenn das Projekt hilfreich war, geben Sie ihm einen Stern auf GitHub, damit andere Entwickler es leichter finden. 🤘
</p>
