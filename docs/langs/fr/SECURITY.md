# Politique de sécurité

## Choisissez une langue

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/SECURITY.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/SECURITY.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/SECURITY.md) | **Sélectionné** | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/SECURITY.md) |

Avant le premier Release, les signalements concernent master actuel. PHP 8.3–8.5 modernes sont vérifiés ; 8.2 est transitoire, 8.1 EOL avec démarrage explicite et sans garantie de correctifs upstream. 8.6, 8.0 et 7.4 ne sont pas pris en charge.

Un conteneur avec bind inscriptible peut modifier le code ; n’exécutez pas de code non fiable. Le démon Docker confère des pouvoirs sur l’hôte. Ne montez pas socket, HOME ou clés ; SSH/auth uniquement sur choix explicite séparé. Xdebug se connecte vers un client de confiance. PHP ancien et paquets système peuvent contenir des vulnérabilités non corrigées.

Signalez via le formulaire privé GitHub. S’il est indisponible, demandez un canal privé dans une Issue sans détails techniques. Indiquez SHA, service PHP, OS/architecture, Docker/Compose, impact et reproduction synthétique minimale. Ne transmettez pas de vrais .env, clés, jetons, journaux applicatifs ou exploits. Coordonnez la divulgation ; aucun SLA ni prime fixe.

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[Matrice, configuration et PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/reference/runtime.md)
