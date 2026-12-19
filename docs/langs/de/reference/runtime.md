# Matrix, Konfiguration und PhpStorm

## Kompatibilitätsmatrix

Verifiziert am 15.–18. Dezember 2026 unter Ubuntu 26.04, linux/amd64, Docker Engine 29.10.2, Compose v5.8.1 (v2-Schnittstelle). `compose.yaml` verwendet offizielle CLI/trixie-Tags für PHP 8.2–8.5 auf linux/amd64 gemäß lokaler `.env`: Minor oder exakter Patch derselben Linie; PHP 8.1.34 bleibt per Digest fixiert (CLI/bookworm). Vor Umstellung auf bewegliche Tags am 15.–18. Dezember 2026 verifizierte Patchversionen: 8.5.13, 8.4.28, 8.3.37, 8.2.36 und 8.1.34. Dies sind historische Ergebnisse, keine aktuellen Image-Versionen. Andere Architekturen und ältere Plugins sind nicht verifiziert.

| PHP CLI | Dienst | Debian | Stufe und Werkzeuge |
|---|---|---|---|
| 8.5.x | php85 | trixie | Modern; Deployer 8.0.5; ohne igbinary und zugehörige Redis-/memcached-Integrationen |
| 8.4.x | php84 | trixie | Modern; Deployer 8.0.5 |
| 8.3.x | php83 | trixie | Modern; Deployer 8.0.5 |
| 8.2.x | php82 | trixie | Übergangslinie; ohne Deployer; Sicherheitsunterstützung bis 31.12.2026 |
| 8.1.34 | php81 | bookworm | EOL; ohne Deployer oder Laravel Installer |

PHP 8.6 ist bis zu stabilem kompatiblem Xdebug und vollständiger Prüfung zurückgestellt. PHP 7.4 und 8.0 sind deaktiviert. PHP 8.1 enthält eine bekannte ungepatchte Schwachstelle bei HTTP-Antworten ([Hinweis](https://github.com/php/php-src/security/advisories/GHSA-mmf9-xm3v-hg2x)); keine nicht vertrauenswürdigen Antworten verarbeiten. Ein EOL-Test garantiert keine Sicherheit.

igbinary 3.2.16 benötigt einen in PHP 8.5 entfernten Header; 3.2.17RC1 ist eine Vorabversion. Redis und memcached unterstützen normale PHP-Serialisierung weiter. Bei ext-igbinary oder igbinary-Daten kompatible Linie wählen und Keyspaces trennen oder Konvertierung planen. Solche Werte nicht als normale PHP-Serialisierung lesen.

Composer 2.11.4, Symfony CLI 5.23.0, WP-CLI 3.0.1; Laravel Installer 5.33.0 außer PHP 8.1. Laravel aus geprüftem Lock in /opt/laravel, Skripte/Plugins deaktiviert. Für Projekttools dessen vendor/bin verwenden. Deployer 8.0.5 in tools/deployer/composer.lock fixiert (Manifest ~8.0.5), unveränderliches Root-eigenes Tool unter /opt/tools/deployer; /usr/local/bin/dep ist Symlink. Fehlt bei 8.1–8.2. versions/doctor diagnostizieren aus /opt. In make shell können dep list oder version/help ein Rezept laden; PHP-/YAML-Aufgaben können Hostdateien verändern und Netzwerk nutzen, einschließlich Updateprüfung und Telemetrie. Echter Deploy braucht separat eingerichtete Zugangsdaten und ist nicht Teil der Tests.

Deployer-Lock nur mit separater Manifestkopie in PHP 8.3.37, Composer 2.11.4, leerem temporären Composer-Zustand prüfen/ändern. Build führt install aus, ohne Plugins/Skripte. Versionen, Quellen, Wartung, Lizenzen, strict validate und locked audit prüfen, dann alle fünf Linien neu bauen und testen. Source/dist-Refs fixiert, keine separaten dist-Prüfsummen. Aktueller Lock nutzt MIT.

```bash
composer --no-plugins --no-scripts update --with deployer/deployer:8.0.5 --no-install --prefer-dist
composer --no-plugins --no-scripts validate --strict
composer --no-plugins --no-scripts audit --locked --abandoned=fail
```

Pflichtmodule und Assertions in tests/runtime.php. Redis 6.3.0, memcached 3.4.0, igbinary 3.2.16 außer 8.5, Imagick 3.8.1, YAML 2.3.0, Xdebug 3.5.3. GD JPEG/PNG, PDO MySQL/PostgreSQL/SQLite geprüft. Weitere Erweiterungen für Datenbanken, Broker, LDAP, Mail, IPC brauchen Bedarf und Kompatibilitätsnachweis.

## Migration der alten Konfiguration

In der alten Kopie mit ihrer .docker.env die eigenen Ressourcen prüfen und stoppen, Daten sichern. .docker.env an einen privaten Ort außerhalb des Toolkits verschieben und Werte nach make init manuell in die neue .env übertragen. Eine vorhandene reguläre .env nicht überschreiben; gegebenenfalls nur den alten Symlink entfernen. PHP_VERSION und COMPOSER_VERSION werden nicht mehr verwendet. Neue IDE-Dienste auswählen. Bei Kollision fremde Ressourcen bewahren und Labels nicht fälschen.

## Konfiguration und Vertrauensgrenzen

Reguläre lokale .env, ohne Überschreiben von make init aus .env.example erstellt. Kein source und kein App-dotenv. KEY=value ohne Anführungszeichen, Leerzeilen und ganze #-Kommentarzeilen; doppelte/unbekannte Felder und Interpolation werden abgelehnt. make init leitet Compose-Namen klein geschrieben aus Verzeichnis ab, TOOLKIT_PATH kanonisch, HOST_UID und HOST_GID. Vorhandener schreibbarer Projektpfad im Besitz des Benutzers, mindestens drei Pfadkomponenten, keine Symlinks, versteckten/Systemverzeichnisse oder ganzes HOME. Interne Leerzeichen zulässig. UID/GID ungleich null; Kontokollision stoppt Build. Nur lokaler Unix-Socket default, keine DOCKER_HOST/DOCKER_CONFIG/builder-Overrides. Temporäre anonyme Registry-Konfiguration. Netzwerk für offizielle Downloads; keine Host-Schlüssel oder auth.json standardmäßig.

Dies ist eine lokale CLI-Umgebung für vertrauenswürdige Projekte, keine Sandbox und kein Produktionsstack. Projektcode und Composer-Skripte/Plugins können eingebundene Host-Dateien ändern.

local.php.instance-Labels identifizieren wiederverwendbare Ressourcen durch Compose-Namen, kanonischen Toolkit-Pfad und UID/GID. Projektpfad bei Image/Netz/Volume ist historisch; Containerpfad muss zum tatsächlichen /project-Bind passen. Nach Wechsel vor down/up erlaubt Make Inspektion/Build, verweigert Ausführung auf altem Bind. Namenskollisionen, auch nach down verbleibende Volumes, werden abgelehnt. flock serialisiert nach Name. Direkte Compose-/IDE-Aufrufe umgehen Make-Schutz; Kontext, env, Name, Modell und Overrides prüfen. Konfiguration während Operation nicht ändern.

Für den sequenziellen Wechsel ändern Sie nur HOST_PROJECT_PATH in .env und führen die folgenden Befehle aus. Das alte Verzeichnis muss nicht mehr existieren. Home und Caches bleiben erhalten, das Image wird wiederverwendet; zum Aktualisieren ausdrücklich make build ausführen. Neue IDE-Pfadzuordnung prüfen. Für parallele Arbeit getrennte Kopien mit eindeutigen Namen und verschiedenen Anwendungsordnern verwenden.

```bash
make down && make up
```

## Make-Befehle

| Make | Wirkung |
|---|---|
| `help, init, check-env, config` | Hilfe, fehlende env erstellen, Konfiguration/Ressourcen prüfen, aufgelöstes JSON ausgeben. |
| `build, rebuild, up` | Ohne Auswahl moderne Linien bauen/starten; PHP=8.4 wählt nur php84. build aktualisiert die Basis (--pull); rebuild deaktiviert zusätzlich den Cache. up baut bei Bedarf ohne erzwungenen Pull und kann beim Wechsel ein geprüftes Image wiederverwenden. Explizites build/rebuild PHP=8.2 ist erlaubt; 8.1 bleibt fixiert. |
| `up-legacy PHP=8.2, up-legacy PHP=8.1` | Einzelne alte Linie explizit starten; gleiche Auswahl für Ausführung/Diagnose. |
| `restart, logs, shell` | Dienst neu starten, Logs bis Ctrl+C verfolgen, Bash öffnen. |
| `php, composer` | PHP/Composer in /project mit ARGS ausführen. |
| `versions, modules, ini, doctor` | PHP-/Tool-Versionen, Erweiterungen, INI, reale Prüfung. |
| `ps, containers, images, resources` | Laufende Dienste, alle Container auch gestoppte, Images und Zusammenfassung. |
| `down, clean CONFIRM=project` | Entfernt Container und Netz der Instanz einschließlich legacy; Quellen, Images und Volumes bleiben. |
| `test, test PHP=8.4` | Vollständiger moderner Test mit Isolation oder Statik und Smoke einer Linie. |

Einzeldienstbefehle wählen standardmäßig laufenden php85; kein automatischer Start oder Fallback. Pro Instanz/Linie ein /home/project-Volume mit .composer und .cache/composer; /opt-Tools bleiben sichtbar. ARGS teilt an Leerzeichen/Tabulatoren; innere Anführungszeichen gruppieren nicht. Für komplexe Argumente Instanz prüfen und direkten Compose-Aufruf verwenden.

```bash
make check-env && docker --context default compose --env-file .env -f compose.yaml exec php84 php -r 'echo PHP_VERSION, PHP_EOL;'
```

## PHP-Konfiguration und Debugging

Natives /usr/local/bin/php entspricht PHP_BINARY. CLI max_execution_time=0, max_input_time=-1; memory_limit=2048M pro Skript, keine Docker-Reservierung. Request-/Upload-Grenzen schaffen keinen HTTP-Dienst. COMPOSER_PROCESS_TIMEOUT=1200 Sekunden für Unterprozesse, TZ UTC. Nach INI/env-Änderung up für Linie ausführen. Lokale Fehler können Appdaten enthalten. Bis 8.5 OPcache vor Xdebug, in 8.5 eingebaut. CLI-OPcache und JIT aus. Xdebug develop,debug per Trigger, Discovery/Logging aus. DEBUG_HOST=host.docker.internal via Linux host-gateway, DEBUG_PORT=9003, kein veröffentlichter Port. Nur vertrauenswürdige Clients. Temporär -d xdebug.log=/tmp/xdebug.log, danach Log entfernen.

```bash
make php ARGS="-d max_execution_time=17 -i"
```

### Manuelle PhpStorm-Prüfung

```bash
bash scripts/ide-fixture.sh prepare
```

Aus der Wurzel in Bash/Zsh den Fixture-Befehl unten ausführen. Erstellt private Nachbarverzeichnisse, startet php85, prüft check-env und doctor; exakte Cleanup-Zeile sichern. Ausgegebenes Project in PhpStorm öffnen, lokales Docker default, ausgegebene Compose-Datei, php85, php, bestehender Container exec. Environment variables leer; Project auf /project abbilden. Name muss übereinstimmen, kein App-dotenv und kein unabhängiger IDE-Build/Run. Run debug-target.php: 42, Exit 0. Breakpoint Zeile 8, lokale Datei, Stack, $probe = 21; Zeile 9 $result = 42, fortsetzen. PhpStorm 2026.3.1 (263.8311.189) für php85 und vier weitere Linien mit Run/Debug und Werten verifiziert.

### Debugging vom Terminal

Für eingehende CLI-Session Settings → PHP → Servers: Name phpkit-cli, Host localhost, Port 80, Debugger Xdebug, Project → /project. Nur Mapping-Eintrag, kein HTTP-Dienst. IDE-Listener 9003, Breakpoint Zeile 8; aus ausgegebenem Toolkit Befehl unten ausführen. Breakpoint/Stack prüfen, fortsetzen bis 42, Exit 0. php83/php84 mit ausgewähltem make up; php82/php81 mit make up-legacy und --profile legacy vor exec. Selector, Mapping und serverName müssen passen.

```bash
make check-env && docker --context default compose -f compose.yaml exec -T -e PHP_IDE_CONFIG=serverName=phpkit-cli -e XDEBUG_TRIGGER=1 php85 php /project/debug-target.php
```

Fixture erneut nutzen: make down behält Volumes. Zur Entfernung IDE-Projekt schließen, exakten ausgegebenen cleanup ID aus Originalwurzel nutzen. prepare versucht bei Fehlern Cleanup; bei Verweigerung Fixture und Fehler erhalten. Normale Befehle lassen externen unbenutzten Helper nur unangetastet, wenn er nicht im Modell steht, exakten Namen <project>_phpstorm_helpers_PS-N.N.N, lokalen Driver/Scope, keine Optionen, passende Compose-Labels, kein Instanzlabel und keine Verbraucher auch gestoppte hat. Neue Fixture verweigert vorhandene Ressourcen. Cleanup verlangt Mount-Events oder passenden privaten .phpstorm-proof-* Beleg und vollständige Metadaten einschließlich Erstellung; keine Belege kopieren/fälschen. Ohne Historie exaktes Volume/Verbraucher prüfen, ohne unabhängigen Nachweis erhalten. Eindeutige Namen nicht nur durch Groß-/Kleinschreibung, Bindestrich/Unterstrich unterscheiden; bestehende Pfade/Namen erhalten.

## Prüfungen

Diese Befehle führen echte Tests in getrennten synthetischen Kopien aus; HOST_CALLBACK=yes prüft den Host-Gateway, DELETE_TEST_VOLUMES=yes erlaubt nur das Löschen nachweislich eigener Test-Volumes. Ohne Letzteres bleiben Kopien und Volumes erhalten. Kein globaler prune. CI prüft Statik, moderne und alte Smoke-Tests getrennt, Start aller drei Dienste, Isolation, Wechsel und IDE-CLI-Integration. GUI-Abnahme bleibt manuell.

```bash
bash tests/static.sh
bash tests/ide-integration.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
```

## Quellen und Lizenzen

Offizielle PHP-Images, PHP-Lebenszyklus, Debian und Xdebug-Kompatibilität unten. PHP 8.1–8.5 PHP License 3.01, PHP 8.6 BSD-3-Clause. Debian-Pakete aus signierten Repositories, Versionen variabel. Prüfsummen exakter PECL-Archive; Xdebug mit veröffentlichter Prüfsumme geprüft. Redis/memcached/Imagick PHP License, igbinary BSD-3-Clause, YAML MIT, Xdebug Xdebug 1.03. Composer/WP-CLI MIT, Symfony CLI AGPL-3.0, Laravel Installer/Lock-Bibliotheken MIT. Downloads beim Build, individuelle Dist-Archivsignaturen nicht unabhängig verifiziert. Audit ohne Advisories garantiert keine Gesamtsicherheit.

- [Official PHP images](https://github.com/docker-library/official-images/blob/master/library/php)
- [PHP supported versions](https://www.php.net/supported-versions.php)
- [Debian](https://www.debian.org/releases/)
- [Xdebug compatibility](https://xdebug.org/docs/compat)
- [PECL](https://pecl.php.net/)
- [Composer](https://getcomposer.org/download/)
- [Symfony CLI](https://github.com/symfony-cli/symfony-cli/releases/tag/v5.23.0)
- [WP-CLI](https://github.com/wp-cli/wp-cli/releases/tag/v3.0.1)
- [Laravel Installer](https://packagist.org/packages/laravel/installer)
- [Deployer](https://deployer.org/docs/8.x/installation)

[Erste Schritte](../guides/getting-started.md) · [Betrieb und Make-Befehle](../guides/operations.md) · [Fehlersuche](../guides/troubleshooting.md)
