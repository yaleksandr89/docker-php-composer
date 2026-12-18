# Contribuer

## Choisissez une langue

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/php-project-skeleton/blob/master/.github/CONTRIBUTING.md) | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/CONTRIBUTING.md) | **Français** | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/CONTRIBUTING.md) |

Signalez les anomalies dans [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues) ; pour les vulnérabilités, suivez la [politique de sécurité](https://github.com/yaleksandr89/php-project-skeleton/security/policy).

## Avant d’ouvrir un PR

- Discutez d’abord les changements importants d’API, compatibilité, dépendances et sécurité.
- Créez une branche par tâche et utilisez des Conventional Commits signés avec description russe.
- Avant PR, relisez tout le diff, lancez `composer check` et `git diff --check`, indiquez résultats réels et limites.
- Synchronisez six langues ; données synthétiques uniquement.
- Ne divulguez pas de secrets ou de détails de vulnérabilité publiquement.

Les commandes et règles de code figurent dans [Développement](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/development.md).

```bash
# Installer les versions verrouillées
composer install

# Exécuter tous les contrôles de qualité
composer check

# Vérifier les erreurs d’espacement
git diff --check
```
