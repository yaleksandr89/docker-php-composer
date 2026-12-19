# Exploitation et commandes Make

Il s’agit d’un environnement CLI local pour des projets de confiance, pas d’un sandbox ni d’une stack de production. Le code et les scripts/plugins Composer peuvent modifier les fichiers montés de l’hôte.

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## Mettre PHP à jour

Pour actualiser toutes les lignes modernes, exécutez `make build && make up`. Pour une ligne :

```bash
make build PHP=8.4
make up PHP=8.4
make versions PHP=8.4
```

`make build` demande l’image officielle du tag minor ou du correctif exact choisi dans le `.env` local ; `make rebuild` désactive aussi le cache de build. Si le tag Docker est indisponible, la construction échoue ; un correctif de sécurité PHP peut précéder son image Docker. `make up` ne force pas le pull de la base à chaque démarrage. La construction ne redémarre pas les conteneurs ; le up suivant applique la nouvelle image en conservant sources, home et cache. `make versions PHP=8.4` affiche la version réelle ; le journal de build indique le digest résolu. Les tags évolutifs ne garantissent pas la reproductibilité octet par octet ; les versions et locks de Composer, Xdebug, PECL et des outils ne sont pas actualisés automatiquement.

Le `.env` local à côté de `compose.yaml` accepte `PHP83_VERSION=8.3`, `PHP84_VERSION=8.4`, `PHP85_VERSION=8.5` et `PHP82_VERSION=8.2`. En leur absence, ces valeurs minor s’appliquent. Pour tester un correctif exact, définissez par exemple `PHP84_VERSION=8.4.28` et exécutez les mêmes commandes. Une autre ligne, RC, tag arbitraire ou valeur vide sont refusés. Si le conteneur lancé ne correspond pas au nouveau choix, Make refuse les commandes exec, le diagnostic et restart jusqu’à `make up PHP=8.4` (les logs restent accessibles). Rétablissez `PHP84_VERSION=8.4` et répétez build et up pour actualiser le correctif. Un ancien correctif peut contenir des vulnérabilités connues ; même un tag de correctif exact ne fixe pas le digest. Aucun changement de fichier suivi ni commit de .env nécessaire.

Pour la ligne transitoire 8.2, exécutez `make build PHP=8.2 && make up-legacy PHP=8.2`. Après le 31/12/2026, les correctifs de PHP 8.2 ne sont pas garantis ; un tag disponible ne signifie pas que la version est maintenue. Fixer le digest final ou retirer la ligne exige une décision du mainteneur. PHP 8.1 reste fixé et exige un démarrage legacy explicite ; pas de migration automatique entre lignes minor.

## Arrêt et changement de projet

Pour changer de projet séquentiellement, modifiez seulement HOST_PROJECT_PATH dans .env puis exécutez les commandes ci-dessous. L’ancien dossier peut ne plus exister. Home et caches sont conservés, l’image est réutilisée uniquement pour le même choix PHP ; exécutez make build explicitement pour la mettre à jour. Vérifiez le nouveau mapping IDE. En parallèle, utilisez des copies distinctes avec noms uniques et dossiers d’application différents.

```bash
make down && make up
```

PHP 8.5 ne contient pas igbinary ni ses intégrations Redis/memcached. Choisissez 8.3 ou 8.4 pour ext-igbinary. PHP 8.2 est transitoire (support de sécurité jusqu’au 31/12/2026) ; PHP 8.1 est en fin de vie. Les versions anciennes exigent un démarrage explicite et ne sont pas sûres pour du code non fiable.

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## Vérifications

Ces commandes exécutent de vrais tests sur des copies synthétiques distinctes ; HOST_CALLBACK=yes vérifie la connexion via la passerelle, DELETE_TEST_VOLUMES=yes autorise uniquement la suppression de volumes de test identifiés. Sans ce dernier, copies et volumes sont conservés. Pas de prune global. CI teste la statique, les smoke modernes et anciens séparés, le démarrage des trois services, l’isolation, le changement de projet et l’intégration CLI IDE. La validation GUI est manuelle.

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[Matrice, configuration et PhpStorm](../reference/runtime.md) · [Dépannage](troubleshooting.md)
