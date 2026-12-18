# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](../../../LICENSE.md)

![Docker PHP Composer — interpréteurs PHP CLI en conteneurs pour le développement local](../../assets/docker-php-composer-readme-cover.png)

## Choisissez une langue

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](../../../README.md) | [English](../en/README.md) | [Español](../es/README.md) | [中文](../zh/README.md) | **Sélectionné** | [Deutsch](../de/README.md) |

Environnement Docker Compose local pour le développement PHP : interpréteurs CLI indépendants, Composer, Xdebug et outils globaux dans les conteneurs. Les sources restent sur l’hôte et sont montées dans `/project`. PhpStorm peut utiliser l’interpréteur Compose correspondant.

Il s’agit d’un environnement CLI local pour des projets de confiance, pas d’un sandbox ni d’une stack de production. Le code et les scripts/plugins Composer peuvent modifier les fichiers montés de l’hôte.

## Fonctionnalités

- Démarrez PHP 8.3–8.5 ensemble ou sélectionnez une ligne ; PHP 8.2 et 8.1 nécessitent une commande explicite.
- Composer, extensions et outils CLI, répertoires home et caches séparés pour chaque ligne.
- Xdebug par déclencheur et connexion de PhpStorm aux conteneurs déjà actifs.
- Deployer 8.0.5 sur les lignes modernes, sans montage de clés SSH par défaut.
- Changement séquentiel de projets de confiance ou instances indépendantes en parallèle.

## Architecture

```mermaid
flowchart TD
    I["PhpStorm / terminal"] --> C["Docker Compose : PHP CLI"]
    P["Projet de confiance sur l’hôte"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("Home/caches séparés 8.3")]
    B --- V2[("Home/caches séparés 8.4")]
    D --- V3[("Home/caches séparés 8.5")]
```

## Prérequis

Environnement vérifié : Ubuntu 26.04, linux/amd64, Docker Engine local avec Compose (interface v2), GNU Make, Bash, Git, Python 3 et outils standard Ubuntu dont flock. Les tests statiques nécessitent aussi Zsh. PHP et Composer ne sont pas requis sur l’hôte. Les autres systèmes et architectures ne sont pas vérifiés.

## Démarrage rapide

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Modifiez le `.env` généré à côté de Compose. Définissez `HOST_PROJECT_PATH` avec le chemin absolu existant d’un projet de confiance distinct. N’exécutez pas source sur .env. Vérifiez le nom d’instance et la configuration avant le démarrage.

```bash
make check-env
make up
make ps
make versions
```

make up démarre les trois services modernes. Sans sélecteur, les commandes d’un service utilisent PHP 8.5 ; make down conserve les volumes et caches.

PHP 8.5 ne contient pas igbinary ni ses intégrations Redis/memcached. Choisissez 8.3 ou 8.4 pour ext-igbinary. PHP 8.2 est transitoire (support de sécurité jusqu’au 31/12/2026) ; PHP 8.1 est en fin de vie. Les versions anciennes exigent un démarrage explicite et ne sont pas sûres pour du code non fiable.

```bash
make down
```

## Documentation

- [Premiers pas](guides/getting-started.md)
- [Exploitation et commandes Make](guides/operations.md)
- [Dépannage](guides/troubleshooting.md)
- [Matrice, configuration et PhpStorm](reference/runtime.md)
- [Contribuer](CONTRIBUTING.md)

## Retours

- Bogues reproductibles — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- Questions et idées — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- Vulnérabilités — [Politique de sécurité](SECURITY.md).

---

<p align="center">
  Si ce projet vous est utile, attribuez-lui une étoile sur GitHub pour aider les autres développeurs à le trouver. 🤘
</p>
