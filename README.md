# PHP Project Skeleton

[![Source](https://img.shields.io/badge/source-GitHub-blue?style=flat-square)](https://github.com/yaleksandr89/php-project-skeleton)
[![PHP](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?style=flat-square)](https://www.php.net/)
[![CI](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml/badge.svg)](https://github.com/yaleksandr89/php-project-skeleton/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-brightgreen?style=flat-square)](LICENSE)

![Обложка шаблона PHP-проекта](docs/assets/php-project-skeleton-readme-cover.png)

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Русский** | [English](docs/langs/en/README.md) | [Español](docs/langs/es/README.md) | [中文](docs/langs/zh/README.md) | [Français](docs/langs/fr/README.md) | [Deutsch](docs/langs/de/README.md) |

<!-- skeleton-overview:start -->
Шаблон самостоятельного `PHP`-проекта с `Composer`, автозагрузкой `PSR-4`, тестами `PHPUnit`, статическим анализом `PHPStan`, форматтером `PHP-CS-Fixer` и `GitHub Actions`. Тип проекта (`HTTP`, `CLI` или другой) выбирается при разработке. Готовой точки входа нет.
<!-- skeleton-overview:end -->

## Требования

- Для выполнения кода: `PHP 8.3–8.6`.
- Для полного набора проверок: `PHP 8.5`, `Composer 2` и необходимые расширения dev-инструментов (`DOM`, `XML`, `XMLWriter`, `mbstring`, `tokenizer`, `ctype`, `filter` и `iconv`).
- Для локального покрытия нужен `Xdebug` или `PCOV`.

## Быстрый старт

<!-- skeleton-clone:start -->
**Создаёте новый проект?** Перейдите к [пошаговой инструкции](docs/langs/ru/getting-started.md): Local-first или GitHub-first, preview, применение, очистка и настройки GitHub. Команды ниже предназначены только для проверки самого шаблона.

Клонируйте шаблон, чтобы проверить его инфраструктуру.

```bash
# Скачать репозиторий
git clone https://github.com/yaleksandr89/php-project-skeleton.git

# Перейти в каталог проекта
cd php-project-skeleton
```
<!-- skeleton-clone:end -->

```bash
# Установить версии из lockfile
composer install

# Выполнить полный набор проверок
composer check
```

## Демонстрационный API

`Example::repeat()` повторяет строку от 0 до 10 раз включительно. При числе вне диапазона выбрасывает `InvalidArgumentException`. Это заменяемый пример, а не предметная логика будущего проекта.

```bash
# Проверить пример через автозагрузку Composer
php -r 'require "vendor/autoload.php"; echo (new Yaleksandr\PhpProjectSkeleton\Example())->repeat("ab", 3), PHP_EOL;'
```

Ожидаемый результат:

```text
ababab
```

## Документация

- [Создание проекта](docs/langs/ru/getting-started.md)
- [Разработка](docs/langs/ru/development.md)
- [Участие в разработке](.github/CONTRIBUTING.md)
- [Политика безопасности](.github/SECURITY.md)

## Обратная связь

- Воспроизводимые ошибки — [GitHub Issues](https://github.com/yaleksandr89/php-project-skeleton/issues).
- Вопросы и идеи — [GitHub Discussions](https://github.com/yaleksandr89/php-project-skeleton/discussions).

---

<p align="center">
  Если проект оказался полезен, поставьте звезду на GitHub — так его будет проще найти другим разработчикам. 🤘
</p>
