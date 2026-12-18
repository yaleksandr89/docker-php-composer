# Contributing

## Choose a language

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| [Русский](https://github.com/yaleksandr89/docker-php-composer/blob/master/.github/CONTRIBUTING.md) | **Selected** | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/CONTRIBUTING.md) |

Discuss changes to the Make interface, PHP matrix, dependencies, mounts and security before implementation. Create a separate branch; use signed Conventional Commits with Russian descriptions. Review the full diff, relevant disposable checks, six locales and absence of secrets. Do not run tests against live projects or install host PHP to run them.

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [Security policy](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## Checks

These commands run actual tests in separate synthetic copies; HOST_CALLBACK=yes tests the host gateway, and DELETE_TEST_VOLUMES=yes permits removal only of proven test volumes. Without the latter, tests retain copies and volumes. No global prune. CI runs static checks, separate modern and legacy smoke tests, three-service startup, isolation, switching and IDE CLI integration. GUI acceptance remains manual.

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[Operations and Make commands](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/guides/operations.md)
