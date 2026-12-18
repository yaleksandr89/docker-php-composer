# Политика безопасности

## Выберите язык

| Русский | English | Español | 中文 | Français | Deutsch |
| --- | --- | --- | --- | --- | --- |
| **Русский** | [English](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/en/SECURITY.md) | [Español](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/es/SECURITY.md) | [中文](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/zh/SECURITY.md) | [Français](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/fr/SECURITY.md) | [Deutsch](https://github.com/yaleksandr89/php-project-skeleton/blob/master/docs/langs/de/SECURITY.md) |

<!-- skeleton-security:start -->
Стабильные релизы пока не опубликованы; сообщения принимаются для актуального default branch.

Реальная граница безопасности шаблона — локальная инициализация файлов и цепочка поставки (`Composer`, `CI`, исходники).

Запускайте initializer только в доверенной, ещё не инициализированной копии шаблона.

## Как сообщить об уязвимости

Используйте форму [приватного сообщения об уязвимости](https://github.com/yaleksandr89/php-project-skeleton/security/advisories/new), если она доступна.

Если форма недоступна, запросите приватный канал в публичном Issue без технических деталей.

Подготовьте сообщение:

- SHA коммита;
- версия `PHP` и операционная система;
- влияние уязвимости;
- минимальные шаги воспроизведения на синтетических данных;
- ожидаемое и фактическое поведение.

Не отправляйте токены, приватные файлы или эксплойты.

Согласуйте раскрытие с сопровождающим; фиксированный SLA и bounty не обещаются.
<!-- skeleton-security:end -->
