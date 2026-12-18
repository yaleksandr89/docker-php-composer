# Участие в разработке

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Русский** | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/CONTRIBUTING.md) | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/CONTRIBUTING.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/CONTRIBUTING.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/CONTRIBUTING.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/CONTRIBUTING.md) |

Об ошибках сообщайте через [Issues](https://github.com/yaleksandr89/php-project-skeleton/issues); для уязвимостей используйте [политику безопасности](https://github.com/yaleksandr89/php-project-skeleton/security/policy).

## Перед открытием PR

- Перед изменением обсудите существенные изменения API, совместимости, зависимости и безопасность.
- Создайте ветку по задаче, используйте signed Conventional Commits с русским описанием.
- Перед PR проверьте полный diff, выполните `composer check` и `git diff --check`; перечислите реальные результаты и ограничения.
- Синхронизируйте шесть локалей; используйте только синтетические данные.
- Не раскрывайте секреты или детали уязвимости в открытых задачах.

Команды и требования к коду описаны в разделе [«Разработка»](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/ru/development.md).

```bash
# Установить версии из lockfile
composer install

# Выполнить полный набор проверок
composer check

# Проверить пробельные ошибки
git diff --check
```
