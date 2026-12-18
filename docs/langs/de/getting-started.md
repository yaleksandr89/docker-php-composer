# Projekt erstellen

<!-- skeleton-only:start -->
> [!IMPORTANT]
> Bewahren Sie diese Anleitung außerhalb der neuen Kopie auf oder öffnen Sie sie im ursprünglichen Repository. Die Initialisierung ersetzt die lokale Anleitung.

Wählen Sie einen Erstellungsweg und einen Initialisierungsmodus. Bei Fehlern stoppen und vor dem Push die Remote-URL prüfen. Bei einem anderen Standardbranch den Namen in GitHub, `Git` und `--branch` abstimmen: Der Initialisierer benennt keine Branches um.

## Local-first

> [!NOTE]
> Local-first ist vorzuziehen: Das Projekt lässt sich vor dem Anlegen des Remote-Repositorys prüfen und anpassen. Seine Historie beginnt mit Ihrem signierten Commit.

Laden Sie das [master-ZIP](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip) herunter und entpacken Sie es in ein neues Verzeichnis `my-project`. Kein Fork: Das Projekt benötigt eine unabhängige Historie.

Führen Sie die folgenden Befehle im Elternverzeichnis aus. Der Initialisierer funktioniert ohne `.git`; die Ausgangsdateien im Index ermöglichen jedoch den Vergleich. Führen Sie die Befehle nie in der ursprünglichen Vorlage aus.

```bash
# Ins Projektverzeichnis wechseln
cd my-project &&
# Unabhängiges Git-Repository initialisieren
git init -b master &&
# Ausgangsdateien zum Vergleich in den Index aufnehmen
git add -- .
```

## GitHub-first

Wählen Sie auf der [Vorlagenseite](https://github.com/yaleksandr89/php-project-skeleton/generate) **Use this template → Create a new repository**.

- **Owner:** Eigentümer des neuen Repositorys.
- **Repository name:** `my-project`.
- **Visibility:** passende Sichtbarkeit auswählen.
- **Include all branches:** `Off`.

Klonen Sie das neue Repository. Arbeitsverzeichnis und Index müssen sauber sein; der aktuelle Branch muss `master` sein.

```bash
# Repository klonen
git clone -o github git@github.com:example-owner/my-project.git &&
# Ins Projektverzeichnis wechseln
cd my-project &&
# Arbeitsverzeichnis prüfen
git status &&
# Aktuellen Branch prüfen
git branch --show-current
```

```bash
# Branch für die Initialisierung erstellen
git switch -c chore/initialize-project
```

## Initialisierung

Ersetzen Sie im Stamm der neuen Kopie vor der Installation der Abhängigkeiten `example-owner` und `my-project` durch Ihre Werte.

Erforderliche Befehlszeilenoptionen:

- `--repo`: Name des neuen Repositorys;
- `--description`: englische Projektbeschreibung.

Optionale Angaben:

- `--owner`: GitHub-Eigentümer (Standard `yaleksandr89`);
- `--package`: `Composer`-Paketname (Standard `owner/repo` in Kleinbuchstaben);
- `--namespace`: `PHP`-Stammnamespace (aus owner/repo abgeleitet);
- `--display`: Anzeigename (aus dem Repositorynamen abgeleitet);
- `--branch`: Standardbranch (Standard `master`).

Der Initialisierer ruft weder `Git` noch `Composer` oder das Netzwerk auf.

> [!WARNING]
> Prüfen Sie bei teilweise fehlgeschlagenem Schreiben die gemeldeten Änderungen. Initialisieren Sie nicht erneut auf einem Teilergebnis.

### Vorschau

```bash
# Optionen und Modi anzeigen
php tools/initialize.php --help

# Plan ohne Dateiänderungen prüfen
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### Plan anwenden

```bash
# Geprüften Plan anwenden
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### Interaktiver Modus

Statt Vorschau und separatem Anwenden können Sie den interaktiven Modus verwenden. Er schreibt erst nach Eingabe von `yes`.

```bash
# Interaktiven Modus starten
php tools/initialize.php
```

## Nach der Initialisierung

Prüfen Sie nach `Initialization applied.` die Änderungen. Der Initialisierer hat Kennungen ersetzt, Links zum Vorlagencover (falls vorhanden) und die Initialisierungsprüfungen aus CI entfernt.

> [!WARNING]
> Entfernen Sie die einmaligen Dateien nur im abgeleiteten Projekt. Bei Eigentümerwechsel Urheberschaft, Lizenznennung und Funding-Links prüfen; keine fremden Links übernehmen.

```bash
# Änderungsübersicht anzeigen
git diff --stat

# Whitespace-Fehler prüfen
git diff --check

# Vollständigen Diff prüfen
git diff
```

### Vorlagendateien entfernen

```bash
# Einmalige Vorlagendateien entfernen
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# Vorlagencover entfernen, falls vorhanden
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

Vor dem Einsatz eines echten Projekts:

- `Example` durch die Fachlogik ersetzen, den benötigten Einstiegspunkt ergänzen und Tests sowie Runtime-Smoke-Test aktualisieren;
- Projektmetadaten präzisieren;
- sechs Dokumentationssprachen und Sicherheitsrichtlinie anpassen;
- Titelbilder vorbereiten.

### Projektprüfungen

Aktualisieren Sie unter `PHP 8.5` das Lockfile und führen Sie alle Qualitätsprüfungen aus. Die Warnung von `PHP-CS-Fixer` zur neueren `PHP`-Version ersetzt nicht den Kompatibilitäts-CI.

```bash
# PHP-Version prüfen
php -v

# Abhängigkeiten und Lockfile aktualisieren
composer update --prefer-dist &&
# Alle Qualitätsprüfungen ausführen
composer check &&
# Whitespace-Fehler prüfen
git diff --check
```

### Commit vorbereiten

```bash
# Änderungen verfolgter Dateien stagen
git add -u

# Übersicht gestagter Änderungen anzeigen
git diff --cached --stat

# Gestagten Diff auf Whitespace-Fehler prüfen
git diff --cached --check

# Vollständigen gestagten Diff prüfen
git diff --cached
```

## Erster Commit und Push

Local-first: leeres GitHub-Repository ohne README, .gitignore oder LICENSE erstellen, geprüften Remote verbinden und ersten signierten Commit pushen.

GitHub-first: Remote existiert; Branch pushen, PR nach master öffnen, nach grünem `CI` mergen und master prüfen.

Initialen GitHub-Commit nicht umschreiben.

Vorlage und Smoke-Projekt nicht veröffentlichen.

### Local-first

Nach Erstellung des leeren GitHub-Repositorys verfügbare General-, Actions- und Security-Einstellungen vor dem ersten Push konfigurieren; danach `CI` und Rulesets prüfen.

```bash
# Signierten Commit erstellen
git commit -S -m "feat: инициализировать PHP-проект"

# Remote-Repository verbinden
git remote add github git@github.com:example-owner/my-project.git

# Remote-URL prüfen
git remote -v
```

```bash
# Branch zu GitHub pushen
git push -u github master
```

### GitHub-first

```bash
# Signierten Commit erstellen
git commit -S -m "feat: инициализировать PHP-проект"

# Remote-URL prüfen
git remote -v
```

```bash
# Branch zu GitHub pushen
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## GitHub-Einstellungen und erster CI-Lauf

`GitHub Template Repository` kopiert Dateien, keine Repository-Einstellungen. Branch- und Tag-Regeln, Actions-Berechtigungen, Advanced Security, Topics und Social preview selbst konfigurieren. Secrets und Variables werden ebenfalls nicht übernommen; keine Geheimnisse unnötig kopieren.

Die verfügbaren Einstellungen hängen von Tarif, Sichtbarkeit und Rechten ab. General, Actions und Security vor dem ersten Push konfigurieren. Schutz des Standardbranches nach dem ersten erfolgreichen CI mit den tatsächlichen Check-Namen hinzufügen.

### General

| Einstellung | Wert |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (bei konfiguriertem Funding) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (abgeleitetes Projekt); ON (nur Vorlage) |
| Topics | Projektbezogen |
| Social preview | Projektbezogen |

### Actions → General

| Einstellung | Wert |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (aktueller `CI`):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

Unter Settings → Rulesets New branch ruleset für den Standardbranch und bei Release-Tags New tag ruleset für `v*` wählen. In Actions die Option mit tatsächlichem Eigentümer wählen; die Werte gelten für den aktuellen `CI`, nicht beliebige neue Actions.

| Einstellung | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | Leer | Leer |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (ein Maintainer) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | Tatsächliche erfolgreiche Checks | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

Für den aktuellen `CI` die folgenden Checks aus einem erfolgreichen GitHub-Actions-Lauf auswählen.

Für Tags Add target → Include by pattern → `v*` wählen.

```text
ubuntu-latest / PHP 8.3 / Fresh dependencies
ubuntu-latest / PHP 8.4 / Fresh dependencies
ubuntu-latest / PHP 8.5 / Fresh dependencies
ubuntu-latest / PHP 8.6 / Fresh dependencies
windows-latest / PHP 8.3 / Fresh dependencies
windows-latest / PHP 8.4 / Fresh dependencies
windows-latest / PHP 8.5 / Fresh dependencies
windows-latest / PHP 8.6 / Fresh dependencies
Linux / PHP 8.5 / Locked dependencies
Linux / PHP 8.3 / Runtime install
```

Die Vorlage selbst benötigt zusätzlich diese beiden Checks:

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| Einstellung | Wert |
| --- | --- |
| Private vulnerability reporting | ON |
| Dependency graph | ON |
| Dependabot alerts | ON |
| Secret Protection | ON |
| Push protection | ON |
| Automatic dependency submission | Disabled |
| Dependabot security updates | OFF |
| Grouped security updates | OFF |
| Malware alerts | OFF |
| AI Scan for repositories | OFF |
| AI Scan for pull requests | OFF |
| Scan for AI applications | OFF |
| Copilot Autofix | OFF |
| Agentic autofix | OFF |
| CodeQL analysis | Nicht eingerichtet |
| Dependabot version updates | Nicht eingerichtet |
| Check runs failure threshold | High or higher / Only errors |

### CI prüfen

Nach der Actions-Konfiguration **Actions → CI → Run workflow** starten. Auch PR- und Push-CI des Standardbranches prüfen.

Das abgeleitete Projekt hat 10 Jobs:

- 8 — `Fresh dependencies` (`PHP`- und OS-Kompatibilität);
- 1 — `Locked dependencies` (Installation aus dem Lockfile);
- 1 — `Runtime install` (Projekt ohne Dev-Abhängigkeiten installieren und Autoloading prüfen).

Keine fehlenden Jobs verlangen. Tags und Releases sind Eigentümerentscheidung: Für eine echte Version einen signierten annotierten Tag auf verifiziertem SHA und ein unveränderliches Release verwenden.

Die Vorlage selbst führt zwei zusätzliche `Template initialization`-Jobs aus. Smoke-Projekte nicht taggen oder veröffentlichen.
