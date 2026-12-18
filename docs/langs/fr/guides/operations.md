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

## Arrêt et changement de projet

Pour changer de projet séquentiellement, modifiez seulement HOST_PROJECT_PATH dans .env puis exécutez les commandes ci-dessous. L’ancien dossier peut ne plus exister. Home et caches sont conservés, l’image est réutilisée ; exécutez make build explicitement pour la mettre à jour. Vérifiez le nouveau mapping IDE. En parallèle, utilisez des copies distinctes avec noms uniques et dossiers d’application différents.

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
