# Sicherheitsrichtlinie

## Sprache auswählen

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/SECURITY.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/SECURITY.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/SECURITY.md) | **Ausgewählt** |

Bis zum ersten Release werden Meldungen für den aktuellen master angenommen. Moderne PHP 8.3–8.5 sind verifiziert; 8.2 ist Übergangslinie, 8.1 EOL, expliziter Start und keine Garantie für Upstream-Fixes. 8.6, 8.0 und 7.4 werden nicht unterstützt.

Ein Container mit schreibbarem Bind-Mount kann Code verändern; keinen nicht vertrauenswürdigen Code ausführen. Der Docker-Daemon verleiht Host-Rechte. Socket, HOME und Schlüssel nicht mounten; SSH/auth nur separat bewusst aktivieren. Xdebug verbindet sich ausgehend mit einem vertrauenswürdigen Client. Alte PHP- und OS-Pakete können ungepatchte Schwachstellen enthalten.

Sicherheitslücken über das private GitHub-Formular melden. Falls es fehlt, in einem Issue ohne technische Details einen privaten Kanal anfragen. SHA, PHP-Dienst, OS/Architektur, Docker/Compose, Auswirkung und minimale synthetische Reproduktion angeben. Keine echten .env, Schlüssel, Tokens, Anwendungslogs oder Exploits senden. Offenlegung abstimmen; keine feste SLA oder Prämie.

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[Matrix, Konfiguration und PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/reference/runtime.md)
