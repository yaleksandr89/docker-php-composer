# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](../../../LICENSE)

![Couverture du modèle de projet PHP](../../assets/php-project-skeleton-readme-cover.png)

## Choisissez une langue

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | [中文](../zh/README.md) | **Français** | [Deutsch](../de/README.md) |

<!-- skeleton-overview:start -->
Modèle de projet `PHP` autonome avec `Composer`, chargement automatique `PSR-4`, `PHPUnit`, `PHPStan`, `PHP-CS-Fixer` et `GitHub Actions`. Le type de projet (`HTTP`, `CLI` ou autre) est choisi pendant le développement ; aucun point d’entrée applicatif n’est fourni.
<!-- skeleton-overview:end -->

## Prérequis

- Exécution : `PHP 8.3–8.6`.
- Vérifications complètes : `PHP 8.5`, `Composer 2` et extensions de développement requises (`DOM`, `XML`, `XMLWriter`, `mbstring`, `tokenizer`, `ctype`, `filter` et `iconv`).
- La couverture locale nécessite `Xdebug` ou `PCOV`.

## Démarrage rapide

<!-- skeleton-clone:start -->
**Vous créez un projet ?** Suivez le [guide pas à pas](getting-started.md) : Local-first ou GitHub-first, prévisualisation, application, nettoyage et réglages GitHub. Les commandes suivantes vérifient uniquement le modèle.

Clonez le modèle pour vérifier son infrastructure.

```bash
# Cloner le dépôt
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# Entrer dans le répertoire du projet
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# Installer les versions verrouillées
composer install

# Exécuter tous les contrôles de qualité
composer check
```

## API exemple

`Example::repeat()` répète une chaîne de 0 à 10 fois incluses. Une valeur hors intervalle déclenche `InvalidArgumentException`. Cet exemple est remplaçable et ne constitue pas la logique métier du futur projet.

```bash
# Exécuter l’exemple avec le chargement automatique de Composer
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

Résultat attendu :

```text
ababab
```

## Documentation

- [Créer un projet](getting-started.md)
- [Développement](development.md)
- [Contribuer](CONTRIBUTING.md)
- [Politique de sécurité](SECURITY.md)

## Retours

- Bugs reproductibles : [GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues).
- Questions et idées : [GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions).

---

<p align="center">
  Si le projet vous a été utile, attribuez-lui une étoile sur GitHub pour aider les autres développeurs à le trouver. 🤘
</p>
