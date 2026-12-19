# Premiers pas

## Préparation

Environnement vérifié : Ubuntu 26.04, linux/amd64, Docker Engine local avec Compose (interface v2), GNU Make, Bash, Git, Python 3 et outils standard Ubuntu dont flock. Les tests statiques nécessitent aussi Zsh. PHP et Composer ne sont pas requis sur l’hôte. Les autres systèmes et architectures ne sont pas vérifiés.

Exécutez Make à la racine en tant qu’utilisateur normal ayant accès au socket Docker système. Le contexte default doit pointer vers unix:///var/run/docker.sock (appartenant à root) ; les contextes rootless ou distants ne sont pas pris en charge. La première construction nécessite les sources officielles d’images et de paquets.

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Modifiez le `.env` généré à côté de Compose. Définissez `HOST_PROJECT_PATH` avec le chemin absolu existant d’un projet de confiance distinct. N’exécutez pas source sur .env. Vérifiez le nom d’instance et la configuration avant le démarrage.

```bash
make check-env
make config
make up
make ps
make doctor
```

make up démarre les trois services modernes. Sans sélecteur, les commandes d’un service utilisent PHP 8.5 ; make down conserve les volumes et caches.

PHP 8.5 ne contient pas igbinary ni ses intégrations Redis/memcached. Choisissez 8.3 ou 8.4 pour ext-igbinary. PHP 8.2 est transitoire (support de sécurité jusqu’au 31/12/2026) ; PHP 8.1 est en fin de vie. Les versions anciennes exigent un démarrage explicite et ne sont pas sûres pour du code non fiable.

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

Dans Settings → PHP → CLI Interpreter, ajoutez Docker Compose avec le même compose.yaml, le service php85, le binaire php et Lifecycle: Connect to existing container (exec). Laissez Environment variables vide et associez la racine de l’application à /project. Démarrez le service via Make ; les appels directs de l’IDE contournent ses protections.

Lors de la mise à jour d’une copie utilisant docker-compose.yml, sélectionnez `compose.yaml` dans les interpréteurs PhpStorm. Les noms du projet Compose, des services, volumes et /project sont conservés. Démarrez via Make ; une image sans label de choix PHP est reconstruite si nécessaire. Ne conservez pas un deuxième fichier Compose et ne supprimez pas les volumes existants.

[Matrice, configuration et PhpStorm](../reference/runtime.md)

## Migration de l’ancienne configuration

Dans l’ancienne copie et son .docker.env, inspectez et arrêtez ses propres ressources, sauvegardez les données. Déplacez .docker.env vers un emplacement privé hors du toolkit, puis migrez manuellement les valeurs vers .env après make init. N’écrasez pas un .env ordinaire existant ; retirez seulement l’ancien lien symbolique éventuel. PHP_VERSION et COMPOSER_VERSION ne sont plus utilisés. Sélectionnez les nouveaux services dans l’IDE. En cas de collision, préservez les ressources étrangères et ne falsifiez pas les labels.

[Exploitation et commandes Make](operations.md) · [Dépannage](troubleshooting.md)
