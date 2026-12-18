# Betrieb und Make-Befehle

Dies ist eine lokale CLI-Umgebung für vertrauenswürdige Projekte, keine Sandbox und kein Produktionsstack. Projektcode und Composer-Skripte/Plugins können eingebundene Host-Dateien ändern.

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## Stoppen und Projektwechsel

Für den sequenziellen Wechsel ändern Sie nur HOST_PROJECT_PATH in .env und führen die folgenden Befehle aus. Das alte Verzeichnis muss nicht mehr existieren. Home und Caches bleiben erhalten, das Image wird wiederverwendet; zum Aktualisieren ausdrücklich make build ausführen. Neue IDE-Pfadzuordnung prüfen. Für parallele Arbeit getrennte Kopien mit eindeutigen Namen und verschiedenen Anwendungsordnern verwenden.

```bash
make down && make up
```

PHP 8.5 enthält weder igbinary noch dessen Redis-/memcached-Integrationen. Für ext-igbinary 8.3 oder 8.4 wählen. PHP 8.2 ist eine Übergangslinie (Sicherheitsunterstützung bis 31.12.2026), PHP 8.1 EOL. Ältere Linien erfordern einen expliziten Start und sind für nicht vertrauenswürdigen Code nicht sicher.

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## Prüfungen

Diese Befehle führen echte Tests in getrennten synthetischen Kopien aus; HOST_CALLBACK=yes prüft den Host-Gateway, DELETE_TEST_VOLUMES=yes erlaubt nur das Löschen nachweislich eigener Test-Volumes. Ohne Letzteres bleiben Kopien und Volumes erhalten. Kein globaler prune. CI prüft Statik, moderne und alte Smoke-Tests getrennt, Start aller drei Dienste, Isolation, Wechsel und IDE-CLI-Integration. GUI-Abnahme bleibt manuell.

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[Matrix, Konfiguration und PhpStorm](../reference/runtime.md) · [Fehlersuche](troubleshooting.md)
