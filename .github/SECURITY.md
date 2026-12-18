# Политика безопасности

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Выбран** | [English](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/en/SECURITY.md) | [Español](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/de/SECURITY.md) |

До первого Release сообщения принимаются по актуальному master. Современные линии PHP 8.3–8.5 проверяются; 8.2 переходная, 8.1 EOL с явным запуском и без гарантий исправлений upstream. 8.6, 8.0 и 7.4 не поддерживаются.

Контейнер с writable bind может изменять исходники; не выполняйте чужой код. Docker daemon предоставляет полномочия хоста. Не монтируйте сокет, HOME или ключи; SSH/auth только отдельным осознанным способом. Xdebug — исходящее соединение к доверенному клиенту. Устаревшие версии PHP и пакеты ОС могут содержать неисправленные уязвимости.

Сообщайте об уязвимости через приватную форму GitHub. Если она недоступна, запросите приватный канал в Issue без технических деталей. Укажите SHA, PHP-службу, ОС/архитектуру, Docker/Compose, влияние и минимальные шаги на синтетических данных. Не отправляйте реальные .env, ключи, токены, логи приложений или эксплойты. Согласуйте раскрытие с сопровождающим; фиксированный SLA и bounty не обещаются.

[GitHub private vulnerability reporting](https://github.com/yaleksandr89/docker-php-composer/security/advisories/new)

[Матрица, конфигурация и PhpStorm](https://github.com/yaleksandr89/docker-php-composer/blob/master/docs/langs/ru/reference/runtime.md)
