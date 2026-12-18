# Docker PHP Composer

[![Source Code](https://img.shields.io/badge/source-yaleksandr89%2Fdocker--php--composer-blue.svg?style=flat-square)](https://github.com/yaleksandr89/docker-php-composer)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5-777BB4.svg?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Composer](https://img.shields.io/badge/Composer-2.11.4-885630.svg?style=flat-square&logo=composer&logoColor=white)](https://getcomposer.org/)
[![Xdebug](https://img.shields.io/badge/Xdebug-3.5.3-6E85B7.svg?style=flat-square)](https://xdebug.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED.svg?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![CI](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/docker-php-composer/actions/workflows/ci.yml)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)

![Docker PHP Composer — контейнерные CLI-интерпретаторы PHP для локальной разработки](docs/assets/docker-php-composer-readme-cover.png)

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Выбран** | [English](docs/langs/en/README.md) | [Español](docs/langs/es/README.md) | [中文](docs/langs/zh/README.md) | [Français](docs/langs/fr/README.md) | [Deutsch](docs/langs/de/README.md) |

Локальный Docker Compose toolkit для PHP-разработки: независимые CLI-интерпретаторы, Composer, Xdebug и глобальные инструменты в контейнерах. Исходники остаются на хосте по пути, который подключается в контейнер как `/project`. В PhpStorm можно выбрать нужный Compose interpreter.

Это локальная CLI-среда для доверенных проектов, не sandbox и не production stack. Код и Composer scripts/plugins могут изменять подключённые файлы хоста.

## Возможности

- Одновременный запуск PHP 8.3–8.5 или выбор одной линии; PHP 8.2 и 8.1 только по явной команде.
- Composer, расширения и CLI-инструменты, отдельные домашние каталоги и кеши для каждой линии.
- Xdebug по триггеру, подключение PhpStorm к уже работающему контейнеру.
- Deployer 8.0.5 в современных линиях, без подключения SSH-ключей по умолчанию.
- Последовательная смена доверенного проекта и параллельная работа независимых экземпляров.

## Архитектура

```mermaid
flowchart TD
    I["PhpStorm / терминал"] --> C["Docker Compose: PHP CLI"]
    P["Доверенный проект на хосте"] <-->|/project| C
    C --> A["php83"]
    C --> B["php84"]
    C --> D["php85"]
    A --- V1[("Отдельные home/cache 8.3")]
    B --- V2[("Отдельные home/cache 8.4")]
    D --- V3[("Отдельные home/cache 8.5")]
```

## Требования

Проверенная среда — Ubuntu 26.04, linux/amd64, локальный Docker Engine с Compose (интерфейс v2), GNU Make, Bash, Git, Python 3 и стандартные утилиты Ubuntu (включая flock). Для статических тестов нужен Zsh. PHP и Composer на хосте не требуются. Другие ОС и архитектуры не проверены.

## Быстрый старт

```bash
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Откройте созданный `.env` рядом с Compose и укажите в `HOST_PROJECT_PATH` существующий абсолютный путь к отдельному доверенному проекту. Не подключайте .env через source. Перед запуском проверьте свободное имя экземпляра и конфигурацию.

```bash
make check-env
make up
make ps
make versions
```

make up запускает все три современные службы. Команды для одной службы без селектора используют PHP 8.5; после работы make down сохраняет тома и кеши.

PHP 8.5 не поддерживает igbinary и его интеграции с Redis/memcached. Для ext-igbinary выберите 8.3 или 8.4. PHP 8.2 — переходная линия (security support до 31.12.2026), PHP 8.1 — EOL. Старые линии запускаются явно и не являются безопасными для недоверенного кода.

```bash
make down
```

## Документация

- [Начало работы](docs/langs/ru/guides/getting-started.md)
- [Эксплуатация и Make-команды](docs/langs/ru/guides/operations.md)
- [Диагностика](docs/langs/ru/guides/troubleshooting.md)
- [Матрица, конфигурация и PhpStorm](docs/langs/ru/reference/runtime.md)
- [Участие в разработке](.github/CONTRIBUTING.md)

## Обратная связь

- Воспроизводимые ошибки — [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues).
- Вопросы и идеи — [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions).
- Уязвимости — [Политика безопасности](.github/SECURITY.md).

---

<p align="center">
  Если проект оказался полезен, поставьте звезду на GitHub — так его будет проще найти другим разработчикам. 🤘
</p>
