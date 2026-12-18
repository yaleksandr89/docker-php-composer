# Fehlersuche

Dies ist eine lokale CLI-Umgebung für vertrauenswürdige Projekte, keine Sandbox und kein Produktionsstack. Projektcode und Composer-Skripte/Plugins können eingebundene Host-Dateien ändern.

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## Bei Problemen

- Wenn check-env fehlschlägt, lokalen Kontext, Compose-Namen, kanonische absolute Pfade und UID/GID ungleich null prüfen. Keine fremden Volumes entfernen; Kollisionen sind auch nach down möglich.
- Ist ein Dienst inaktiv, die gewählte Linie starten und make ps, versions sowie doctor mit derselben PHP-Auswahl prüfen. Nicht still auf einen anderen Interpreter wechseln.
- Wenn Xdebug nicht verbindet, vertrauenswürdigen DEBUG_HOST, DEBUG_PORT (9003), IDE-Listener, Firewall und Pfadzuordnung prüfen. Xdebug verbindet sich ausgehend; kein Container-Port veröffentlicht.
- Bei einem verweigerten PhpStorm-Helper unbekannte oder benutzte Volumes unangetastet lassen. Für Fixtures den ausgegebenen ID und exakten cleanup-Befehl verwenden; nicht per Präfix ohne Eigentumsnachweis löschen.

Sicherheitslücken über das private GitHub-Formular melden. Falls es fehlt, in einem Issue ohne technische Details einen privaten Kanal anfragen. SHA, PHP-Dienst, OS/Architektur, Docker/Compose, Auswirkung und minimale synthetische Reproduktion angeben. Keine echten .env, Schlüssel, Tokens, Anwendungslogs oder Exploits senden. Offenlegung abstimmen; keine feste SLA oder Prämie.

[Matrix, Konfiguration und PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
