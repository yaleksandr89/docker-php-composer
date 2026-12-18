# Troubleshooting

This is a local CLI environment for trusted projects, not a sandbox or production stack. Project code and Composer scripts/plugins can change mounted host files.

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## When something goes wrong

- If check-env fails, check the local context, Compose name, absolute canonical paths and nonzero UID/GID. Do not remove foreign volumes; collisions can remain after down.
- If a service is inactive, start the selected line and inspect make ps, versions and doctor with the same PHP selection. Do not silently fall back to another interpreter.
- If Xdebug cannot connect, check trusted DEBUG_HOST, DEBUG_PORT (9003), the IDE listener, firewall and path mappings. Xdebug connects outbound; the container publishes no port.
- If a PhpStorm helper causes a refusal, leave unknown or in-use volumes untouched. For fixture diagnostics use the printed ID and exact cleanup command; never delete a volume by prefix without ownership evidence.

Report vulnerabilities through the private GitHub form. If unavailable, request a private channel in an Issue without technical details. Include SHA, PHP service, OS/architecture, Docker/Compose, impact and minimal synthetic reproduction. Do not submit real .env files, keys, tokens, application logs or exploits. Coordinate disclosure with the maintainer; no fixed SLA or bounty is promised.

[Matrix, configuration and PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
