# Contribuer

## Choisissez une langue

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/CONTRIBUTING.md) | **Sélectionné** | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/CONTRIBUTING.md) |

Discutez avant les changements de Make CLI, matrice PHP, dépendances, montages et sécurité. Créez une branche distincte ; utilisez des Conventional Commits signés, descriptions russes. Vérifiez le diff complet, les tests jetables pertinents, les six langues et l’absence de secrets. Ne testez pas les projets réels et n’installez pas PHP sur l’hôte pour les tests.

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [Politique de sécurité](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## Vérifications

Ces commandes exécutent de vrais tests sur des copies synthétiques distinctes ; HOST_CALLBACK=yes vérifie la connexion via la passerelle, DELETE_TEST_VOLUMES=yes autorise uniquement la suppression de volumes de test identifiés. Sans ce dernier, copies et volumes sont conservés. Pas de prune global. CI teste la statique, les smoke modernes et anciens séparés, le démarrage des trois services, l’isolation, le changement de projet et l’intégration CLI IDE. La validation GUI est manuelle.

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[Exploitation et commandes Make](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/guides/operations.md)
