# Développement

## Environnement de développement

Exécutez les commandes depuis la racine du dépôt.

- Versionnez `composer.lock` dans Git ; générez-le sous `PHP 8.5`.
- CI résout les dépendances récentes sous `PHP 8.3–8.6` sur `Linux` et `Windows`.
- `PHPStan` cible `PHP 8.3` ; `PHPUnit 12` et `PHPUnit 13` partagent les tests.

> [!NOTE]
> Avant de mettre à jour les outils, vérifiez la [prise en charge officielle par PHP-CS-Fixer](https://cs.symfony.com/) du dernier `PHP` stable. Le contrôle complet tourne actuellement sous `PHP 8.5`. Ne contournez pas le contrôle de version et n’utilisez pas `--ignore-platform-reqs`.

## Commandes

```bash
# Installer les versions verrouillées
composer install

# Exécuter PHPUnit
composer test

# Exécuter PHPStan
composer analyse

# Vérifier le style du code
composer cs:check

# Exécuter tous les contrôles de qualité
composer check
```

## Fichiers et contrôles

- `composer cs:fix` modifie les sources ; `composer update` modifie `composer.lock` et `vendor/`.
- `composer coverage` exige un pilote de couverture et écrit le rapport dans `.build/`. Ne le transmettez pas à un service externe.
- Ne commitez ni `vendor/`, ni `.build/`, ni secrets.

Au remplacement de `Example`, actualisez le test d’exécution dans `.github/workflows/ci.yml`. Si vous ajoutez des dépendances d’exécution, vérifiez l’installation sans dépendances de développement.

## Règles de développement

- Respectez `PER-CS 3.1` et `PSR-1` ; activez `strict_types`.
- Utilisez les types natifs, des identifiants anglais et une gestion explicite des erreurs.
- Rédigez les commentaires utiles en russe (`RU:`), puis leur équivalent anglais (`EN:`).
- Gardez le cœur indépendant des frameworks ; ajoutez dépendances et architecture uniquement si nécessaire.
- Écrivez des tests déterministes des comportements normaux, erreurs et régressions.
