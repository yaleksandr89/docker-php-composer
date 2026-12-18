# Dépannage

Il s’agit d’un environnement CLI local pour des projets de confiance, pas d’un sandbox ni d’une stack de production. Le code et les scripts/plugins Composer peuvent modifier les fichiers montés de l’hôte.

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## En cas de problème

- Si check-env échoue, vérifiez le contexte local, nom Compose, chemins absolus canoniques et UID/GID non nuls. Ne supprimez pas les volumes étrangers ; des collisions subsistent après down.
- Si un service est inactif, démarrez la ligne choisie et consultez make ps, versions et doctor avec le même PHP. Ne basculez pas silencieusement vers un autre interpréteur.
- Si Xdebug ne se connecte pas, vérifiez DEBUG_HOST de confiance, DEBUG_PORT (9003), écoute IDE, firewall et mappings. Xdebug se connecte vers l’extérieur ; aucun port publié.
- Si un helper PhpStorm provoque un refus, laissez les volumes inconnus ou utilisés intacts. Pour la fixture, utilisez l’ID affiché et la commande cleanup exacte ; jamais de suppression par préfixe sans preuve de propriété.

Signalez via le formulaire privé GitHub. S’il est indisponible, demandez un canal privé dans une Issue sans détails techniques. Indiquez SHA, service PHP, OS/architecture, Docker/Compose, impact et reproduction synthétique minimale. Ne transmettez pas de vrais .env, clés, jetons, journaux applicatifs ou exploits. Coordonnez la divulgation ; aucun SLA ni prime fixe.

[Matrice, configuration et PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
