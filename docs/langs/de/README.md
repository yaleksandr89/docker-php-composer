# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](../../../LICENSE.md)

![Docker PHP Composer — containerisierte PHP-CLI-Interpreter für die lokale Entwicklung](../../assets/docker-php-composer-readme-cover.png)

## Sprache auswählen

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | [中文](../zh/README.md) | [Français](../fr/README.md) | **Ausgewählt** |

Lokales Docker-Compose-Toolkit für PHP-Entwicklung: unabhängige CLI-Interpreter, Composer, Xdebug und globale Werkzeuge in Containern. Der Quellcode bleibt auf dem Host und wird unter `/project` eingebunden. PhpStorm kann den passenden Compose-Interpreter verwenden.

Dies ist eine lokale CLI-Umgebung für vertrauenswürdige Projekte, keine Sandbox und kein Produktionsstack. Projektcode und Composer-Skripte/Plugins können eingebundene Host-Dateien ändern.

## Funktionen

- PHP 8.3–8.5 gemeinsam starten oder eine Linie wählen; PHP 8.2 und 8.1 nur per explizitem Befehl.
- Composer, Erweiterungen und CLI-Werkzeuge mit getrennten Home-Verzeichnissen und Caches je Linie.
- Triggerbasiertes Xdebug und PhpStorm-Verbindung zu bestehenden Containern.
- Deployer 8.0.5 auf modernen Linien, standardmäßig ohne SSH-Key-Mounts.
- Vertrauenswürdige Projekte nacheinander wechseln oder unabhängige Instanzen parallel betreiben.

## Architektur

```mermaid
flowchart TD
    I["PhpStorm / Terminal"] --> C["Docker Compose: PHP CLI"]
    P["Vertrauenswürdiges Host-Projekt"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("Getrennte Home-/Cache-Volumes 8.3")]
    B --- V2[("Getrennte Home-/Cache-Volumes 8.4")]
    D --- V3[("Getrennte Home-/Cache-Volumes 8.5")]
```

## Voraussetzungen

Verifizierte Umgebung: Ubuntu 26.04, linux/amd64, lokales Docker Engine mit Compose (v2-Schnittstelle), GNU Make, Bash, Git, Python 3 und Ubuntu-Standardtools einschließlich flock. Statische Tests benötigen zusätzlich Zsh. PHP und Composer auf dem Host sind nicht erforderlich. Andere Betriebssysteme und Architekturen sind nicht verifiziert.

## Schnellstart

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Bearbeiten Sie die erzeugte `.env` neben Compose. Setzen Sie `HOST_PROJECT_PATH` auf einen vorhandenen absoluten Pfad zu einem separaten vertrauenswürdigen Projekt. Führen Sie .env nicht mit source aus. Prüfen Sie Instanzname und Konfiguration vor dem Start.

```bash
make check-env
make up
make ps
make versions
```

make up startet die drei modernen Dienste. Einzeldienstbefehle ohne Auswahl verwenden PHP 8.5; make down behält Volumes und Caches.

PHP 8.5 enthält weder igbinary noch dessen Redis-/memcached-Integrationen. Für ext-igbinary 8.3 oder 8.4 wählen. PHP 8.2 ist eine Übergangslinie (Sicherheitsunterstützung bis 31.12.2026), PHP 8.1 EOL. Ältere Linien erfordern einen expliziten Start und sind für nicht vertrauenswürdigen Code nicht sicher.

```bash
make down
```

## Dokumentation

- [Erste Schritte](guides/getting-started.md)
- [Betrieb und Make-Befehle](guides/operations.md)
- [Fehlersuche](guides/troubleshooting.md)
- [Matrix, Konfiguration und PhpStorm](reference/runtime.md)
- [Mitwirken](CONTRIBUTING.md)

## Feedback

- Reproduzierbare Fehler — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- Fragen und Ideen — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- Sicherheitslücken — [Sicherheitsrichtlinie](SECURITY.md).

---

<p align="center">
  Wenn das Projekt hilfreich ist, geben Sie ihm einen Stern auf GitHub, damit andere Entwickler es leichter finden. 🤘
</p>
