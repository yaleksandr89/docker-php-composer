# Entwicklung

## Entwicklungsumgebung

Führen Sie Befehle im Repository-Stamm aus.

- Versionieren Sie `composer.lock` in Git; erzeugen Sie die Datei unter `PHP 8.5`.
- CI löst aktuelle Abhängigkeiten unter `PHP 8.3–8.6` auf `Linux` und `Windows` auf.
- `PHPStan` zielt auf `PHP 8.3`; `PHPUnit 12` und `PHPUnit 13` nutzen denselben Testsatz.

> [!NOTE]
> Prüfen Sie vor Tool-Updates die [offizielle PHP-CS-Fixer-Unterstützung](https://cs.symfony.com/) der neuesten stabilen `PHP`-Version. Die vollständige Prüfung läuft derzeit unter `PHP 8.5`. Umgehen Sie die Versionsprüfung nicht und verwenden Sie kein `--ignore-platform-reqs`.

## Befehle

```bash
# Fixierte Versionen installieren
composer install

# PHPUnit ausführen
composer test

# PHPStan ausführen
composer analyse

# Codestil prüfen
composer cs:check

# Alle Qualitätsprüfungen ausführen
composer check
```

## Dateien und Prüfungen

- `composer cs:fix` ändert Quellen; `composer update` ändert `composer.lock` und `vendor/`.
- `composer coverage` benötigt einen Coverage-Treiber und schreibt den Bericht nach `.build/`. Nicht extern hochladen.
- Committen Sie weder `vendor/` noch `.build/` oder Geheimnisse.

Aktualisieren Sie beim Ersetzen von `Example` den Runtime-Smoke-Test in `.github/workflows/ci.yml`. Prüfen Sie bei neuen Laufzeitabhängigkeiten die Installation ohne Dev-Abhängigkeiten.

## Entwicklungsregeln

- Beachten Sie `PER-CS 3.1` und `PSR-1`; aktivieren Sie `strict_types`.
- Verwenden Sie native Typen, englische Bezeichner und explizite Fehlerbehandlung.
- Schreiben Sie sinnvolle Kommentare zuerst auf Russisch (`RU:`), dann gleichbedeutend auf Englisch (`EN:`).
- Halten Sie den Kern framework-unabhängig; ergänzen Sie Abhängigkeiten und Architektur nur bei Bedarf.
- Schreiben Sie deterministische Tests für normales Verhalten, Fehler und Regressionen.
