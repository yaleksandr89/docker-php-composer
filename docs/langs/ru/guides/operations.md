# Эксплуатация и Make-команды

Это локальная CLI-среда для доверенных проектов, не sandbox и не production stack. Код и Composer scripts/plugins могут изменять подключённые файлы хоста.

```bash
make help
make ps
make versions
make modules
make ini
make doctor
```

## Остановка и смена проекта

Для последовательной смены проекта измените только HOST_PROJECT_PATH в .env, затем выполните команды ниже. Старый каталог может уже отсутствовать. Домашние каталоги и кеши сохраняются, образ переиспользуется; для его обновления явно выполните make build. Перед запуском из IDE проверьте новое сопоставление путей. Для одновременной работы используйте отдельные копии с уникальными именами и разными каталогами приложений.

```bash
make down && make up
```

PHP 8.5 не поддерживает igbinary и его интеграции с Redis/memcached. Для ext-igbinary выберите 8.3 или 8.4. PHP 8.2 — переходная линия (security support до 31.12.2026), PHP 8.1 — EOL. Старые линии запускаются явно и не являются безопасными для недоверенного кода.

```bash
make up-legacy PHP=8.2
make up-legacy PHP=8.1
```

## Проверки

Команды выполняют реальные проверки на отдельных синтетических копиях; HOST_CALLBACK=yes проверяет подключение через шлюз хоста, DELETE_TEST_VOLUMES=yes разрешает удаление только проверенных тестовых томов. Без последней переменной тесты сохраняют копии и тома. Глобальный prune не используется. CI выполняет статику, отдельные smoke modern и legacy, запуск всех современных линий, изоляцию, переключение и IDE CLI integration. GUI проверяется вручную отдельно.

```bash
bash tests/static.sh
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.4
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.2
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes make test PHP=8.1
HOST_CALLBACK=yes DELETE_TEST_VOLUMES=yes bash tests/isolation.sh switch
bash tests/ide-integration.sh
```

[Матрица, конфигурация и PhpStorm](../reference/runtime.md) · [Диагностика](troubleshooting.md)
