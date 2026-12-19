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

## PHP aktualisieren

Alle modernen Linien mit `make build && make up` aktualisieren. Für eine Linie:

```bash
make build PHP=8.4
make up PHP=8.4
make versions PHP=8.4
```

`make build` fordert das offizielle Image zum Minor- oder exakten Patch-Tag aus der lokalen `.env` an; `make rebuild` deaktiviert zusätzlich den Build-Cache. Ist das Docker-Tag nicht verfügbar, schlägt der Build fehl; ein PHP-Sicherheitsrelease kann vor seinem Docker-Image erscheinen. `make up` erzwingt nicht bei jedem Start einen Pull der Basis. Der Build startet Container nicht neu; anschließendes up übernimmt das neue Image unter Erhalt von Quellcode, Home und Cache. `make versions PHP=8.4` zeigt die tatsächliche Version; das Build-Protokoll enthält den aufgelösten Digest. Bewegliche Tags sind nicht bytegenau reproduzierbar; Composer-, Xdebug-, PECL- und Tool-Versionen sowie Locks werden nicht automatisch aktualisiert.

Die lokale `.env` neben `compose.yaml` akzeptiert `PHP83_VERSION=8.3`, `PHP84_VERSION=8.4`, `PHP85_VERSION=8.5` und `PHP82_VERSION=8.2`. Fehlen die Angaben, gelten diese Minor-Standardwerte. Für einen exakten Patch z. B. `PHP84_VERSION=8.4.28` setzen und dieselben Befehle ausführen. Andere Linien, RC, beliebige Tags und leere Werte werden abgelehnt. Passt der laufende Container nicht zur neuen Auswahl, verweigert Make Exec-Befehle, Diagnose und Restart bis `make up PHP=8.4` (Logs bleiben verfügbar). `PHP84_VERSION=8.4` wiederherstellen und build und up wiederholen, um den aktuellen Patch abzurufen. Alte Patches können bekannte Schwachstellen enthalten; auch ein exaktes Patch-Tag fixiert den Image-Digest nicht. Keine Änderung versionierter Dateien oder .env-Commit nötig.

Für die Übergangslinie 8.2 `make build PHP=8.2 && make up-legacy PHP=8.2` ausführen. Nach dem 31.12.2026 sind Korrekturen für PHP 8.2 nicht garantiert; ein verfügbares Tag bedeutet keine Unterstützung. Das Fixieren des letzten Digests oder Entfernen der Linie erfordert eine Entscheidung des Maintainers. PHP 8.1 bleibt fixiert und erfordert einen expliziten Legacy-Start; es gibt keinen automatischen Minor-Wechsel.

## Stoppen und Projektwechsel

Für den sequenziellen Wechsel ändern Sie nur HOST_PROJECT_PATH in .env und führen die folgenden Befehle aus. Das alte Verzeichnis muss nicht mehr existieren. Home und Caches bleiben erhalten, das Image wird nur bei gleicher PHP-Auswahl wiederverwendet; zum Aktualisieren ausdrücklich make build ausführen. Neue IDE-Pfadzuordnung prüfen. Für parallele Arbeit getrennte Kopien mit eindeutigen Namen und verschiedenen Anwendungsordnern verwenden.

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
