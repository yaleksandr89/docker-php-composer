# Участие в разработке

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Выбран** | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/CONTRIBUTING.md) |

Обсудите изменения интерфейса Make, матрицы PHP, зависимостей, mounts и безопасности до реализации. Создайте отдельную ветку, используйте подписанные Conventional Commits с русским описанием. Проверьте полный diff, релевантные проверки в одноразовых копиях, шесть локалей и отсутствие секретов. Не запускайте тесты на живых проектах; не устанавливайте PHP на хост для проверок.

- [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues)
- [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
- [Политика безопасности](https://github.com/yaleksandr89/docker-php-composer/security/policy)

## Проверки

Команды выполняют реальные проверки на отдельных синтетических копиях; HOST_CALLBACK=yes проверяет подключение через шлюз хоста, DELETE_TEST_VOLUMES=yes разрешает удаление только проверенных тестовых томов. Без последней переменной тесты сохраняют копии и тома. Глобальный prune не используется. CI выполняет статику, отдельные smoke modern и legacy, запуск всех современных линий, изоляцию, переключение и IDE CLI integration. GUI проверяется вручную отдельно.

```bash
git diff --check
make help
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
```

[Эксплуатация и Make-команды](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/ru/guides/operations.md)
