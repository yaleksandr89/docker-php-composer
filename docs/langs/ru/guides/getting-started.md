# Начало работы

## Подготовка

Проверенная среда — Ubuntu 26.04, linux/amd64, локальный Docker Engine с Compose (интерфейс v2), GNU Make, Bash, Git, Python 3 и стандартные утилиты Ubuntu (включая flock). Для статических тестов нужен Zsh. PHP и Composer на хосте не требуются. Другие ОС и архитектуры не проверены.

Выполняйте Make-команды из корня набора обычным пользователем с доступом к системному сокету Docker. Контекст default должен указывать на unix:///var/run/docker.sock (владелец сокета root); rootless и удалённые контексты не поддерживаются. Для первой сборки нужен доступ к официальным источникам образов и пакетов.

```bash
docker context show
docker context inspect default --format '{{.Endpoints.docker.Host}}'
git clone https://github.com/yaleksandr89/docker-php-composer.git
cd docker-php-composer
make init
```

Откройте созданный `.env` рядом с Compose и укажите в `HOST_PROJECT_PATH` существующий абсолютный путь к отдельному доверенному проекту. Не подключайте .env через source. Перед запуском проверьте свободное имя экземпляра и конфигурацию.

```bash
make check-env
make config
make up
make ps
make doctor
```

make up запускает все три современные службы. Команды для одной службы без селектора используют PHP 8.5; после работы make down сохраняет тома и кеши.

PHP 8.5 не поддерживает igbinary и его интеграции с Redis/memcached. Для ext-igbinary выберите 8.3 или 8.4. PHP 8.2 — переходная линия (security support до 31.12.2026), PHP 8.1 — EOL. Старые линии запускаются явно и не являются безопасными для недоверенного кода.

```bash
make up PHP=8.4
make versions PHP=8.4
```

## PhpStorm

В Settings → PHP → CLI Interpreter добавьте Docker Compose, выберите тот же compose.yaml и службу php85, бинарник php, Lifecycle: Connect to existing container (exec). Оставьте Environment variables пустым, сопоставьте корень приложения с /project. Запустите нужную службу через Make до запуска IDE; прямые команды IDE обходят защиту Make.

Если используете прежнюю копию с docker-compose.yml, после обновления укажите `compose.yaml` в интерпретаторах PhpStorm. Имена Compose, служб, томов и путь /project не меняются. Запустите нужную службу через Make; образ без метки выбора PHP будет пересобран при необходимости. Не создавайте второй Compose-файл и не удаляйте существующие тома.

[Матрица, конфигурация и PhpStorm](../reference/runtime.md)

## Миграция со старой конфигурации

В старой копии со старым .docker.env проверьте и остановите её собственные ресурсы, сохраните данные. Перенесите .docker.env в приватное место вне набора, вручную перенесите значения в новый .env после make init. Не заменяйте обычный существующий .env; уберите только старую ссылку, если она была. PHP_VERSION и COMPOSER_VERSION больше не используются. Выберите новые сервисы в IDE. При коллизии сохраните чужие объекты, не подменяйте метки.

[Эксплуатация и Make-команды](operations.md) · [Диагностика](troubleshooting.md)
