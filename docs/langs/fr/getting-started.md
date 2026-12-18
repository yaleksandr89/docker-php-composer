# Créer un projet

<!-- skeleton-only:start -->
> [!IMPORTANT]
> Conservez ce guide hors de la nouvelle copie ou ouvrez-le dans le dépôt d’origine. L’initialisation remplace le guide local.

Choisissez un mode de création et un mode d’initialisation. Arrêtez-vous à la moindre erreur et vérifiez l’URL distante avant le push. Si vous choisissez une autre branche par défaut, alignez son nom dans GitHub, `Git` et `--branch` : l’initialiseur ne renomme pas les branches.

## Local-first

> [!NOTE]
> Local-first est préférable : vous pouvez vérifier et adapter le projet avant de créer le dépôt distant. Son historique commence par votre propre commit signé.

Téléchargez le [ZIP de master](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip) et extrayez-le dans un nouveau répertoire `my-project`. Ne faites pas de fork : le projet doit avoir un historique indépendant.

Exécutez les commandes depuis le répertoire parent. L’initialiseur fonctionne sans `.git`, mais indexer les fichiers d’origine permet de comparer les changements. Ne lancez jamais ces commandes dans le modèle d’origine.

```bash
# Entrer dans le répertoire du projet
cd my-project &&
# Initialiser un dépôt Git indépendant
git init -b master &&
# Indexer les fichiers d’origine pour la comparaison
git add -- .
```

## GitHub-first

Sur la [page du modèle](https://github.com/yaleksandr89/php-project-skeleton/generate), choisissez **Use this template → Create a new repository**.

- **Owner :** propriétaire du nouveau dépôt.
- **Repository name :** `my-project`.
- **Visibility :** choisissez la visibilité adaptée.
- **Include all branches :** `Off`.

Clonez le nouveau dépôt. Vérifiez que l’arbre de travail est propre et que la branche actuelle est `master`.

```bash
# Cloner le dépôt
git clone -o github git@github.com:example-owner/my-project.git &&
# Entrer dans le répertoire du projet
cd my-project &&
# Vérifier l’arbre de travail
git status &&
# Vérifier la branche actuelle
git branch --show-current
```

```bash
# Créer une branche d’initialisation
git switch -c chore/initialize-project
```

## Initialisation

Depuis la racine de la nouvelle copie, avant d’installer les dépendances, remplacez `example-owner` et `my-project` par vos valeurs.

Options obligatoires en ligne de commande :

- `--repo` : nom du nouveau dépôt ;
- `--description` : description du projet en anglais.

Options facultatives :

- `--owner` : propriétaire GitHub (par défaut `yaleksandr89`) ;
- `--package` : nom du paquet `Composer` (par défaut `owner/repo` en minuscules) ;
- `--namespace` : namespace racine `PHP` (déduit de owner/repo) ;
- `--display` : nom affiché (déduit du nom du dépôt) ;
- `--branch` : branche par défaut (`master` par défaut).

L’initialiseur n’appelle ni `Git`, ni `Composer`, ni le réseau.

> [!WARNING]
> En cas d’écriture partielle, examinez les fichiers modifiés signalés. Ne réinitialisez pas un résultat partiel.

### Prévisualisation

```bash
# Afficher les options et les modes
php tools/initialize.php --help

# Examiner le plan sans modifier de fichier
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### Appliquer le plan

```bash
# Appliquer le plan vérifié
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### Mode interactif

À la place de la prévisualisation et de l’application séparée, utilisez le mode interactif. Il n’écrit qu’après la saisie de `yes`.

```bash
# Démarrer le mode interactif
php tools/initialize.php
```

## Après initialisation

Après `Initialization applied.`, examinez les changements. L’initialiseur a remplacé les identifiants, supprimé les liens vers la couverture du modèle (s’ils existent) et les contrôles d’initialisation du CI.

> [!WARNING]
> Supprimez les fichiers à usage unique uniquement dans le projet dérivé. En cas de changement de propriétaire, vérifiez les auteurs, l’attribution de licence et les liens de financement ; ne vous attribuez pas les liens d’autrui.

```bash
# Afficher le résumé des changements
git diff --stat

# Vérifier les erreurs d’espacement
git diff --check

# Examiner le diff complet
git diff
```

### Supprimer les fichiers du modèle

```bash
# Supprimer les fichiers du modèle à usage unique
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# Supprimer la couverture du modèle si elle existe
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

Avant d’utiliser un projet réel :

- remplacez `Example` par la logique métier, ajoutez le point d’entrée nécessaire et actualisez les tests et le test d’exécution ;
- précisez les métadonnées du projet ;
- adaptez les six langues de documentation et la politique de sécurité ;
- préparez les couvertures.

### Contrôles du projet

Sous `PHP 8.5`, actualisez le lockfile et lancez tous les contrôles de qualité. L’avertissement de `PHP-CS-Fixer` sur une version `PHP` plus récente ne remplace pas le CI de compatibilité.

```bash
# Vérifier la version de PHP
php -v

# Actualiser les dépendances et le lockfile
composer update --prefer-dist &&
# Exécuter tous les contrôles de qualité
composer check &&
# Vérifier les erreurs d’espacement
git diff --check
```

### Préparer le commit

```bash
# Indexer les modifications des fichiers suivis
git add -u

# Résumer les changements indexés
git diff --cached --stat

# Vérifier les espacements dans le diff indexé
git diff --cached --check

# Examiner le diff indexé complet
git diff --cached
```

## Premier commit et push

Local-first : créez un dépôt GitHub vide sans README, .gitignore ni LICENSE, connectez le remote vérifié et poussez le premier commit signé.

GitHub-first : le remote existe ; poussez la branche, ouvrez un PR vers master, fusionnez après `CI` vert et vérifiez master.

Ne réécrivez pas le commit initial GitHub.

Ne publiez ni modèle ni projet smoke.

### Local-first

Après création du dépôt vide, configurez General, Actions et Security disponibles avant le premier push ; vérifiez ensuite `CI` et rulesets.

```bash
# Créer un commit signé
git commit -S -m "feat: инициализировать PHP-проект"

# Connecter le dépôt distant
git remote add github git@github.com:example-owner/my-project.git

# Vérifier l’URL du dépôt distant
git remote -v
```

```bash
# Pousser la branche sur GitHub
git push -u github master
```

### GitHub-first

```bash
# Créer un commit signé
git commit -S -m "feat: инициализировать PHP-проект"

# Vérifier l’URL du dépôt distant
git remote -v
```

```bash
# Pousser la branche sur GitHub
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## Réglages GitHub et premier CI

`GitHub Template Repository` copie les fichiers, pas les réglages du dépôt. Configurez les règles de branches et tags, les permissions Actions, Advanced Security, Topics et Social preview. Secrets et Variables ne sont pas hérités non plus ; ne copiez pas de secrets inutilement.

Les réglages disponibles dépendent du forfait, de la visibilité et des droits. Configurez General, Actions et Security avant le premier push. Protégez la branche par défaut après le premier CI réussi, avec les noms réels des contrôles.

### General

| Réglage | Valeur |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (si financement configuré) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (projet dérivé); ON (modèle uniquement) |
| Topics | Selon le projet |
| Social preview | Selon le projet |

### Actions → General

| Réglage | Valeur |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (`CI` actuel):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

Dans Settings → Rulesets, choisissez New branch ruleset pour la branche par défaut et New tag ruleset pour `v*` si vous utilisez des tags de release. Dans Actions choisissez l’option nommant le propriétaire réel ; les valeurs concernent le `CI` actuel, pas de nouvelles actions quelconques.

| Réglage | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | Vide | Vide |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (mainteneur seul) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | Checks réels réussis | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

Pour le `CI` actuel sélectionnez les checks suivants dans un run `GitHub Actions` réussi.

Pour les tags choisissez Add target → Include by pattern → `v*`.

```text
ubuntu-latest / PHP 8.3 / Fresh dependencies
ubuntu-latest / PHP 8.4 / Fresh dependencies
ubuntu-latest / PHP 8.5 / Fresh dependencies
ubuntu-latest / PHP 8.6 / Fresh dependencies
windows-latest / PHP 8.3 / Fresh dependencies
windows-latest / PHP 8.4 / Fresh dependencies
windows-latest / PHP 8.5 / Fresh dependencies
windows-latest / PHP 8.6 / Fresh dependencies
Linux / PHP 8.5 / Locked dependencies
Linux / PHP 8.3 / Runtime install
```

Le modèle exige également ces deux contrôles :

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| Réglage | Valeur |
| --- | --- |
| Private vulnerability reporting | ON |
| Dependency graph | ON |
| Dependabot alerts | ON |
| Secret Protection | ON |
| Push protection | ON |
| Automatic dependency submission | Disabled |
| Dependabot security updates | OFF |
| Grouped security updates | OFF |
| Malware alerts | OFF |
| AI Scan for repositories | OFF |
| AI Scan for pull requests | OFF |
| Scan for AI applications | OFF |
| Copilot Autofix | OFF |
| Agentic autofix | OFF |
| CodeQL analysis | Non configuré |
| Dependabot version updates | Non configuré |
| Check runs failure threshold | High or higher / Only errors |

### Vérifier le CI

Après configuration d’Actions, lancez **Actions → CI → Run workflow**. Vérifiez aussi le CI du PR et du push sur la branche par défaut.

Le projet dérivé comporte 10 jobs :

- 8 — `Fresh dependencies` (compatibilité `PHP` et OS) ;
- 1 — `Locked dependencies` (installation depuis le lockfile) ;
- 1 — `Runtime install` (installation du projet sans dépendances de développement et contrôle du chargement automatique).

N’exigez pas de jobs absents. Tags et Releases relèvent du propriétaire : pour une version réelle, utilisez un tag annoté signé sur un SHA vérifié et une Release immuable.

Le modèle exécute deux jobs `Template initialization` supplémentaires. Ne créez ni tag ni Release et ne publiez pas de projet smoke.
