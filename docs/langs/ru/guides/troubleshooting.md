# Диагностика

Это локальная CLI-среда для доверенных проектов, не sandbox и не production stack. Код и Composer scripts/plugins могут изменять подключённые файлы хоста.

```bash
make check-env
make config
make containers
make images
make resources
make doctor PHP=8.5
```

## Если что-то не работает

- Если ошибку выдал check-env, проверьте локальный контекст, имя Compose, абсолютные канонические пути и ненулевой UID/GID. Не удаляйте чужие тома; коллизии возможны даже после down.
- Если служба не работает, запустите выбранную линию и проверьте make ps, versions и doctor с тем же PHP. Не выбирайте другой интерпретатор как скрытый fallback.
- Если Xdebug не подключается, проверьте доверенный DEBUG_HOST, DEBUG_PORT (9003), слушатель IDE, firewall и path mappings. Xdebug инициирует исходящее соединение; контейнер не публикует порт.
- Если мешает PhpStorm helper, оставьте неизвестный или занятый том нетронутым. Для диагностики фикстуры используйте выведенный ID и точный cleanup; при отсутствии доказательства принадлежности не удаляйте том по префиксу.

Сообщайте об уязвимости через приватную форму GitHub. Если она недоступна, запросите приватный канал в Issue без технических деталей. Укажите SHA, PHP-службу, ОС/архитектуру, Docker/Compose, влияние и минимальные шаги на синтетических данных. Не отправляйте реальные .env, ключи, токены, логи приложений или эксплойты. Согласуйте раскрытие с сопровождающим; фиксированный SLA и bounty не обещаются.

[Матрица, конфигурация и PhpStorm](../reference/runtime.md) · [GitHub Issues](https://github.com/yaleksandr89/docker-php-composer/issues) · [GitHub Discussions](https://github.com/yaleksandr89/docker-php-composer/discussions)
