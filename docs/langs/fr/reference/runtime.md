# Matrice, configuration et PhpStorm

## Matrice de compatibilité

Vérifié du 15 au 18 décembre 2026 sur Ubuntu 26.04, linux/amd64, Docker Engine 29.10.2, Compose v5.8.1 (interface v2). `compose.yaml` sélectionne les tags officiels CLI/trixie de PHP 8.2–8.5 pour linux/amd64 selon le `.env` local : minor ou correctif exact de la même ligne ; PHP 8.1.34 reste fixé par digest (CLI/bookworm). Correctifs vérifiés du 15 au 18 décembre 2026 avant le passage aux tags évolutifs : 8.5.13, 8.4.28, 8.3.37, 8.2.36 et 8.1.34. Ces résultats sont historiques et non les versions actuelles des images. Autres architectures et plugins anciens non vérifiés.

| PHP CLI | Service | Debian | Niveau et outils |
|---|---|---|---|
| 8.5.x | php85 | trixie | Moderne ; Deployer 8.0.5; sans igbinary ni intégrations Redis/memcached correspondantes |
| 8.4.x | php84 | trixie | Moderne ; Deployer 8.0.5 |
| 8.3.x | php83 | trixie | Moderne ; Deployer 8.0.5 |
| 8.2.x | php82 | trixie | Transitoire ; sans Deployer ; support de sécurité jusqu’au 31/12/2026 |
| 8.1.34 | php81 | bookworm | EOL ; sans Deployer ni Laravel Installer |

PHP 8.6 est différé jusqu’à Xdebug stable et compatible et une validation complète. PHP 7.4 et 8.0 sont désactivés. PHP 8.1 comporte une vulnérabilité connue non corrigée des réponses HTTP ([avis](https://github.com/php/php-src/security/advisories/GHSA-mmf9-xm3v-hg2x)) ; ne traitez pas de réponses non fiables. Tester EOL ne garantit pas la sécurité.

igbinary 3.2.16 nécessite un en-tête supprimé dans PHP 8.5 ; 3.2.17RC1 est une préversion. Redis et memcached conservent la sérialisation PHP normale. Pour ext-igbinary ou données encodées igbinary, choisir une ligne compatible, séparer les espaces de clés ou prévoir une conversion ; ne pas les lire comme sérialisation PHP ordinaire.

Composer 2.11.4, Symfony CLI 5.23.0, WP-CLI 3.0.1 ; Laravel Installer 5.33.0 sauf PHP 8.1. Laravel est installé depuis son lock dans /opt/laravel, scripts/plugins désactivés. Utilisez vendor/bin de l’application pour ses outils. Deployer 8.0.5 fixé dans tools/deployer/composer.lock (manifest ~8.0.5), outil immuable appartenant à root dans /opt/tools/deployer ; /usr/local/bin/dep est un lien. Absent de 8.1–8.2. versions/doctor diagnostiquent depuis /opt. Dans make shell, dep list ou même version/help peuvent charger la recette ; PHP/YAML peuvent modifier les fichiers hôte et accéder au réseau, y compris mises à jour et télémétrie. Un déploiement réel exige des identifiants séparés et ne fait pas partie des tests.

Pour revoir le lock Deployer, utilisez une copie du manifeste sous PHP 8.3.37, Composer 2.11.4 et un état temporaire vide. Le build fait seulement install sans plugins/scripts. Vérifiez versions, sources, support, licences, validation stricte et audit locked ; reconstruisez puis testez les cinq lignes. Révisions source/dist fixées, pas de checksums dist fournis. Le lock actuel utilise MIT.

```bash
composer --no-plugins --no-scripts update --with deployer/deployer:8.0.5 --no-install --prefer-dist
composer --no-plugins --no-scripts validate --strict
composer --no-plugins --no-scripts audit --locked --abandoned=fail
```

Modules requis et assertions dans tests/runtime.php. Redis 6.3.0, memcached 3.4.0, igbinary 3.2.16 sauf 8.5, Imagick 3.8.1, YAML 2.3.0, Xdebug 3.5.3. GD JPEG/PNG ; PDO MySQL/PostgreSQL/SQLite vérifiés. Autres extensions nécessitent un besoin et une preuve de compatibilité.

## Migration de l’ancienne configuration

Dans l’ancienne copie et son .docker.env, inspectez et arrêtez ses propres ressources, sauvegardez les données. Déplacez .docker.env vers un emplacement privé hors du toolkit, puis migrez manuellement les valeurs vers .env après make init. N’écrasez pas un .env ordinaire existant ; retirez seulement l’ancien lien symbolique éventuel. PHP_VERSION et COMPOSER_VERSION ne sont plus utilisés. Sélectionnez les nouveaux services dans l’IDE. En cas de collision, préservez les ressources étrangères et ne falsifiez pas les labels.

## Configuration et limites de confiance

Utilisez le .env ordinaire local créé sans écrasement par make init depuis .env.example. Ne pas source ni utiliser le dotenv applicatif. KEY=value sans guillemets, lignes vides, commentaires # entiers ; doublons, champs inconnus, interpolation refusés. make init dérive le nom Compose minuscule du dossier, TOOLKIT_PATH canonique, HOST_UID et HOST_GID. Chemin de projet existant, inscriptible, propriété de l’utilisateur, au moins trois composants, sans lien symbolique, dossier caché/système ni HOME complet. Espaces internes autorisés. UID/GID non nuls ; collisions de compte font échouer le build. Socket Unix local default uniquement, pas de DOCKER_HOST/DOCKER_CONFIG/builder alternatifs. Configuration registre anonyme temporaire ; accès réseau aux sources officielles, ni clés hôte ni auth.json par défaut.

Il s’agit d’un environnement CLI local pour des projets de confiance, pas d’un sandbox ni d’une stack de production. Le code et les scripts/plugins Composer peuvent modifier les fichiers montés de l’hôte.

Les labels local.php.instance identifient les ressources réutilisables par nom Compose, chemin canonique du toolkit et UID/GID. Le chemin de projet de l’image/réseau/volume est historique ; celui du conteneur doit correspondre au bind /project effectif. Après changement, avant down/up, Make autorise inspection/build mais bloque l’exécution sur l’ancien bind. Refus des collisions y compris volumes conservés après down ; flock sérialise par nom. Compose et IDE directs contournent les protections Make ; vérifiez contexte, env, nom, modèle et absence de surcharges. Ne changez pas la configuration pendant une opération.

Pour changer de projet séquentiellement, modifiez seulement HOST_PROJECT_PATH dans .env puis exécutez les commandes ci-dessous. L’ancien dossier peut ne plus exister. Home et caches sont conservés, l’image est réutilisée ; exécutez make build explicitement pour la mettre à jour. Vérifiez le nouveau mapping IDE. En parallèle, utilisez des copies distinctes avec noms uniques et dossiers d’application différents.

```bash
make down && make up
```

## Commandes Make

| Make | Effet |
|---|---|
| `help, init, check-env, config` | Aide, création env manquant, validation configuration/ressources, JSON résolu. |
| `build, rebuild, up` | Sans sélecteur, build/start des lignes modernes ; PHP=8.4 sélectionne uniquement php84. build actualise la base (--pull) ; rebuild désactive aussi le cache. up construit si nécessaire sans pull forcé et peut réutiliser une image vérifiée au changement de projet. build/rebuild PHP=8.2 explicites sont permis ; 8.1 reste fixé. |
| `up-legacy PHP=8.2, up-legacy PHP=8.1` | Une ancienne ligne explicite ; même sélecteur pour exécution et diagnostic. |
| `restart, logs, shell` | Redémarrer service, suivre logs jusqu’à Ctrl+C, ouvrir Bash. |
| `php, composer` | PHP/Composer dans /project avec ARGS. |
| `versions, modules, ini, doctor` | Versions des outils/PHP, extensions, INI et vérification réelle. |
| `ps, containers, images, resources` | Services actifs, conteneurs même arrêtés, images, résumé. |
| `down, clean CONFIRM=project` | Supprime conteneurs et réseau de l’instance y compris legacy, conserve sources, images et volumes. |
| `test, test PHP=8.4` | Test moderne complet avec isolation ou statique et smoke sélectionné. |

Les commandes d’un service sélectionnent php85 actif par défaut, sans démarrage ou fallback automatique. Chaque instance/ligne a un volume /home/project, avec .composer et .cache/composer ; les outils /opt ne sont pas masqués. ARGS se divise aux espaces/tabulations ; guillemets intérieurs ne groupent pas les arguments. Pour les arguments complexes, validez puis utilisez Compose direct.

```bash
make check-env && docker --context default compose --env-file .env -f compose.yaml exec php84 php -r 'echo PHP_VERSION, PHP_EOL;'
```

## Configuration PHP et débogage

Le PHP natif /usr/local/bin/php correspond à PHP_BINARY. CLI max_execution_time=0 et max_input_time=-1 ; memory_limit=2048M par script, pas une réservation Docker. Les limites de requêtes/uploads ne créent pas HTTP. COMPOSER_PROCESS_TIMEOUT=1200 secondes pour sous-processus ; TZ UTC. Après INI/env, up pour la ligne. Les erreurs locales peuvent révéler des données. Avant 8.5 OPcache charge avant Xdebug, intégré en 8.5. OPcache CLI et JIT désactivés. Xdebug develop,debug par déclencheur, découverte/log désactivés. DEBUG_HOST=host.docker.internal via host-gateway Linux, DEBUG_PORT=9003 ; aucun port publié. Client fiable uniquement ; temporairement -d xdebug.log=/tmp/xdebug.log puis retirer le log.

```bash
make php ARGS="-d max_execution_time=17 -i"
```

### Vérification manuelle PhpStorm

```bash
bash scripts/ide-fixture.sh prepare
```

Depuis la racine en Bash/Zsh lancez la fixture ci-dessous. Elle crée deux dossiers privés voisins, démarre php85 et exécute check-env et doctor ; conservez la ligne Cleanup exacte. Ouvrez Project imprimé dans PhpStorm, Docker default local, fichier Compose imprimé, service php85, php, exec existant. Environment variables vide, Project → /project. Name doit correspondre ; n’importez pas dotenv applicatif ni lancez de build/run indépendant dans IDE. Run debug-target.php donne 42 et sortie 0. Breakpoint ligne 8, fichier local, pile, $probe = 21 ; ligne 9 $result = 42, reprendre. PhpStorm 2026.3.1 (263.8311.189) vérifié pour php85 et quatre autres lignes, Run/Debug et valeurs.

### Débogage depuis le terminal

Pour une session CLI entrante, Settings → PHP → Servers : Name phpkit-cli, Host localhost, Port 80, Debugger Xdebug, Project → /project. Fiche de mapping, pas de serveur HTTP. Écoute IDE sur 9003, breakpoint ligne 8 ; depuis Toolkit imprimé exécutez la commande ci-dessous. Vérifiez pause et pile, reprenez vers 42/sortie 0. php83/php84 via make up sélectionné ; php82/php81 via make up-legacy et --profile legacy avant exec. Sélecteur, mapping et serverName exacts.

```bash
make check-env && docker --context default compose -f compose.yaml exec -T -e PHP_IDE_CONFIG=serverName=phpkit-cli -e XDEBUG_TRIGGER=1 php85 php /project/debug-target.php
```

Pour réutiliser fixture, make down conserve les volumes. Pour suppression fermez IDE et exécutez cleanup avec ID imprimé exact depuis la racine originale. prepare tente un nettoyage en cas d’échec ; gardez la fixture et l’erreur si refus. Helper externe inactif laissé intact uniquement s’il est absent du modèle, nom exact <project>_phpstorm_helpers_PS-N.N.N, driver/scope local, sans options, labels Compose correspondants, sans label instance ni consommateurs même arrêtés. Nouvelle fixture refuse ressources existantes. Nettoyage exige événements de montage ou reçu privé .phpstorm-proof-* correspondant et métadonnées complètes dont création ; ne pas copier/falsifier reçu. Sans historique, inspectez volume exact et consommateurs, conservez sans preuve indépendante. Noms uniques ne doivent pas différer uniquement par casse, tiret ou underscore ; préserver chemins/noms existants.

## Vérifications

Ces commandes exécutent de vrais tests sur des copies synthétiques distinctes ; HOST_CALLBACK=yes vérifie la connexion via la passerelle, DELETE_TEST_VOLUMES=yes autorise uniquement la suppression de volumes de test identifiés. Sans ce dernier, copies et volumes sont conservés. Pas de prune global. CI teste la statique, les smoke modernes et anciens séparés, le démarrage des trois services, l’isolation, le changement de projet et l’intégration CLI IDE. La validation GUI est manuelle.

```bash
bash tests/static.sh
bash tests/ide-integration.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
```

## Sources et licences

Liens ci-dessous : images PHP officielles, durée de support PHP, Debian, compatibilité Xdebug. PHP 8.1–8.5 PHP License 3.01 ; PHP 8.6 BSD-3-Clause. Paquets Debian de dépôts signés, versions variables. Checksums des archives PECL exactes ; Xdebug comparé au checksum publié. Redis/memcached/Imagick PHP License, igbinary BSD-3-Clause, YAML MIT, Xdebug Xdebug 1.03. Composer et WP-CLI MIT ; Symfony CLI AGPL-3.0 ; Laravel Installer et bibliothèques lock MIT. Téléchargements à la construction, signatures dist individuelles non vérifiées indépendamment. Audit sans avis ne garantit pas la sécurité globale.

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

[Premiers pas](../guides/getting-started.md) · [Exploitation et commandes Make](../guides/operations.md) · [Dépannage](../guides/troubleshooting.md)
