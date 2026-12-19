# Erste Schritte

## Vorbereitung

Verifizierte Umgebung: Ubuntu 26.04, linux/amd64, lokales Docker Engine mit Compose (v2-Schnittstelle), GNU Make, Bash, Git, Python 3 und Ubuntu-Standardtools einschließlich flock. Statische Tests benötigen zusätzlich Zsh. PHP und Composer auf dem Host sind nicht erforderlich. Andere Betriebssysteme und Architekturen sind nicht verifiziert.

Führen Sie Make im Toolkit-Wurzelverzeichnis als normaler Benutzer mit Zugriff auf den System-Docker-Socket aus. Der Kontext default muss auf unix:///var/run/docker.sock (Besitzer root) zeigen; rootless und entfernte Kontexte werden nicht unterstützt. Der erste Build braucht Zugriff auf offizielle Image- und Paketquellen.

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Bearbeiten Sie die erzeugte `.env` neben Compose. Setzen Sie `HOST_PROJECT_PATH` auf einen vorhandenen absoluten Pfad zu einem separaten vertrauenswürdigen Projekt. Führen Sie .env nicht mit source aus. Prüfen Sie Instanzname und Konfiguration vor dem Start.

```bash
make check-env
make config
make up
make ps
make doctor
```

make up startet die drei modernen Dienste. Einzeldienstbefehle ohne Auswahl verwenden PHP 8.5; make down behält Volumes und Caches.

PHP 8.5 enthält weder igbinary noch dessen Redis-/memcached-Integrationen. Für ext-igbinary 8.3 oder 8.4 wählen. PHP 8.2 ist eine Übergangslinie (Sicherheitsunterstützung bis 31.12.2026), PHP 8.1 EOL. Ältere Linien erfordern einen expliziten Start und sind für nicht vertrauenswürdigen Code nicht sicher.

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

Unter Settings → PHP → CLI Interpreter Docker Compose mit derselben compose.yaml, Dienst php85, Binärdatei php und Lifecycle: Connect to existing container (exec) hinzufügen. Environment variables leer lassen und den Anwendungsordner auf /project abbilden. Den Dienst zuerst mit Make starten; direkte IDE-Aufrufe umgehen Make-Schutzprüfungen.

Beim Aktualisieren einer Kopie mit docker-compose.yml in PhpStorm `compose.yaml` als Interpreter-Datei wählen. Compose-Projekt-, Dienst- und Volume-Namen sowie /project bleiben erhalten. Den Dienst mit Make starten; ein Image ohne PHP-Auswahllabel wird bei Bedarf neu gebaut. Keine zweite Compose-Datei behalten oder vorhandene Volumes löschen.

[Matrix, Konfiguration und PhpStorm](../reference/runtime.md)

## Migration der alten Konfiguration

In der alten Kopie mit ihrer .docker.env die eigenen Ressourcen prüfen und stoppen, Daten sichern. .docker.env an einen privaten Ort außerhalb des Toolkits verschieben und Werte nach make init manuell in die neue .env übertragen. Eine vorhandene reguläre .env nicht überschreiben; gegebenenfalls nur den alten Symlink entfernen. PHP_VERSION und COMPOSER_VERSION werden nicht mehr verwendet. Neue IDE-Dienste auswählen. Bei Kollision fremde Ressourcen bewahren und Labels nicht fälschen.

[Betrieb und Make-Befehle](operations.md) · [Fehlersuche](troubleshooting.md)
