# Создание проекта

<!-- skeleton-only:start -->
> [!IMPORTANT]
> Сохраните эту инструкцию вне новой копии или откройте её в исходном репозитории. При инициализации локальная инструкция будет заменена.

Выберите один сценарий создания и один режим инициализации. При ошибке остановитесь. Перед отправкой изменений проверьте адрес удалённого репозитория. Если выбрали другую основную ветку, согласуйте её имя в GitHub, `Git` и параметре `--branch`: initializer не переименовывает ветки.

## Local-first

> [!NOTE]
> Local-first предпочтителен: можно проверить и адаптировать проект до создания удалённого репозитория, а его история начинается с вашего подписанного коммита.

Скачайте [ZIP ветки master](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip), распакуйте в новый каталог `my-project`. Не используйте Fork: проекту нужна независимая история.

Из родительского каталога выполните команды ниже. Initializer работает и без `.git`, но исходные файлы в индексе позволят сравнить изменения. Не запускайте эти команды внутри исходного шаблона.

```bash
# Перейти в каталог проекта
cd my-project &&
# Создать независимый Git-репозиторий
git init -b master &&
# Сохранить исходные файлы в индексе для сравнения
git add -- .
```

## GitHub-first

На [странице шаблона](https://github.com/yaleksandr89/php-project-skeleton/generate) выберите **Use this template → Create a new repository**.

- **Owner:** владелец нового репозитория.
- **Repository name:** `my-project`.
- **Visibility:** выберите подходящую видимость.
- **Include all branches:** `Off`.

Клонируйте новый репозиторий. Убедитесь, что рабочее дерево чистое, а текущая ветка — `master`.

```bash
# Скачать репозиторий
git clone -o github git@github.com:example-owner/my-project.git &&
# Перейти в каталог проекта
cd my-project &&
# Проверить рабочее дерево
git status &&
# Проверить текущую ветку
git branch --show-current
```

```bash
# Создать ветку для инициализации
git switch -c chore/initialize-project
```

## Инициализация

Из корня новой копии, до установки зависимостей, замените в примерах `example-owner` и `my-project` фактическими значениями.

Обязательные параметры командного режима:

- `--repo` — имя нового репозитория;
- `--description` — описание проекта на английском.

Необязательные параметры:

- `--owner` — GitHub owner (по умолчанию `yaleksandr89`);
- `--package` — имя пакета в `Composer` (по умолчанию `owner/repo` в нижнем регистре);
- `--namespace` — корневое пространство имён `PHP` (вычисляется по owner/repo);
- `--display` — отображаемое название (вычисляется из имени репозитория);
- `--branch` — основная ветка (по умолчанию `master`).

Initializer не вызывает `Git`, `Composer` или сеть.

> [!WARNING]
> При частичной ошибке записи проверьте перечисленные изменённые файлы. Не повторяйте инициализацию поверх частичного результата.

### Предварительная проверка

```bash
# Показать параметры и режимы работы
php tools/initialize.php --help

# Просмотреть план без изменения файлов
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### Применение плана

```bash
# Применить проверенный план
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### Интерактивный режим

Вместо предварительной проверки и отдельного применения можно запустить интерактивный режим. Запись произойдёт только после ответа `yes`.

```bash
# Запустить интерактивный режим
php tools/initialize.php
```

## После инициализации

После сообщения `Initialization applied.` проверьте изменения. Initializer уже заменил идентификаторы, удалил ссылки на обложку шаблона (если они есть) и проверки инициализации из `CI`.

> [!WARNING]
> Удаляйте одноразовые файлы только в производном проекте. При смене владельца проверьте авторство, лицензионную атрибуцию и ссылки funding; не присваивайте чужие ссылки.

```bash
# Посмотреть сводку изменений
git diff --stat

# Проверить пробельные ошибки
git diff --check

# Просмотреть полный diff
git diff
```

### Удаление файлов шаблона

```bash
# Удалить одноразовые файлы шаблона
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# Удалить обложку шаблона, если она присутствует
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

Перед использованием реального проекта:

- замените `Example` предметной логикой, добавьте нужную точку входа и обновите тесты и runtime smoke test;
- уточните метаданные проекта;
- адаптируйте документацию на шести языках и политику безопасности;
- подготовьте обложки.

### Проверки проекта

На `PHP 8.5` обновите lockfile и выполните полный набор проверок. Предупреждение `PHP-CS-Fixer` о более новой версии `PHP` не отменяет проверку совместимости в CI.

```bash
# Проверить версию PHP
php -v

# Обновить зависимости и lockfile
composer update --prefer-dist &&
# Выполнить полный набор проверок
composer check &&
# Проверить пробельные ошибки
git diff --check
```

### Подготовка коммита

```bash
# Добавить изменения отслеживаемых файлов в индекс
git add -u

# Посмотреть сводку staged-изменений
git diff --cached --stat

# Проверить staged diff на пробельные ошибки
git diff --cached --check

# Просмотреть полный staged diff
git diff --cached
```

## Первый commit и push

Local-first: создайте пустой репозиторий на GitHub без README, .gitignore и LICENSE, затем подключите проверенный remote и отправьте подписанный первый commit.

GitHub-first: remote уже есть, отправьте ветку и создайте PR в master; после зелёного `CI` выполните merge и проверьте master.

Не переписывайте историю начального коммита GitHub.

Не публикуйте шаблон или временный smoke-проект.

### Local-first

После создания пустого GitHub-репозитория настройте доступные General, Actions и Security до первого push; затем проверьте `CI` и rulesets.

```bash
# Создать подписанный коммит
git commit -S -m "feat: инициализировать PHP-проект"

# Подключить удалённый репозиторий
git remote add github git@github.com:example-owner/my-project.git

# Проверить адрес remote
git remote -v
```

```bash
# Отправить ветку на GitHub
git push -u github master
```

### GitHub-first

```bash
# Создать подписанный коммит
git commit -S -m "feat: инициализировать PHP-проект"

# Проверить адрес remote
git remote -v
```

```bash
# Отправить ветку на GitHub
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## Настройки GitHub и первый CI

`GitHub Template Repository` копирует файлы, но не настройки репозитория. Вручную задайте правила веток и тегов, разрешения Actions, параметры Advanced Security, Topics и Social preview. Secrets и Variables также не наследуются; не копируйте секреты без необходимости.

Доступность параметров зависит от тарифа, видимости и ваших прав. Настройте General, Actions и Security до первого push. Защиту основной ветки добавьте после первого успешного CI, когда появятся фактические имена проверок.

### General

| Настройка | Значение |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (при настроенном funding) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (производный проект); ON (только шаблон) |
| Topics | По проекту |
| Social preview | По проекту |

### Actions → General

| Настройка | Значение |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (текущий `CI`):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

В Settings → Rulesets выберите New branch ruleset для default branch и New tag ruleset для `v*` (если используете релизные теги). В Actions выберите вариант с именем фактического владельца; приведённые значения относятся к текущему `CI`, а не произвольным новым actions.

| Настройка | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | Пустой | Пустой |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (один владелец) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | Фактические успешные checks | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

Для текущего `CI` добавьте следующие checks из успешного запуска `GitHub Actions`.

Для тегов выберите Add target → Include by pattern → `v*`.

```text
ubuntu-latest / PHP 8.3 / Fresh dependencies
ubuntu-latest / PHP 8.4 / Fresh dependencies
ubuntu-latest / PHP 8.5 / Fresh dependencies
ubuntu-latest / PHP 8.6 / Fresh dependencies
windows-latest / PHP 8.3 / Fresh dependencies
windows-latest / PHP 8.4 / Fresh dependencies
windows-latest / PHP 8.5 / Fresh dependencies
windows-latest / PHP 8.6 / Fresh dependencies
Linux / PHP 8.5 / Locked dependencies
Linux / PHP 8.3 / Runtime install
```

Сам шаблон также требует эти две проверки:

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| Настройка | Значение |
| --- | --- |
| Private vulnerability reporting | ON |
| Dependency graph | ON |
| Dependabot alerts | ON |
| Secret Protection | ON |
| Push protection | ON |
| Automatic dependency submission | Disabled |
| Dependabot security updates | OFF |
| Grouped security updates | OFF |
| Malware alerts | OFF |
| AI Scan for repositories | OFF |
| AI Scan for pull requests | OFF |
| Scan for AI applications | OFF |
| Copilot Autofix | OFF |
| Agentic autofix | OFF |
| CodeQL analysis | Не настроено |
| Dependabot version updates | Не настроено |
| Check runs failure threshold | High or higher / Only errors |

### Проверка CI

После настройки Actions выполните **Actions → CI → Run workflow**. Проверьте также CI при создании PR и отправке изменений в основную ветку.

В производном проекте ожидается 10 jobs:

- 8 — `Fresh dependencies` (совместимость `PHP` и ОС);
- 1 — `Locked dependencies` (установка из lockfile);
- 1 — `Runtime install` (установка проекта без dev-зависимостей и проверка автозагрузки).

Не делайте обязательными отсутствующие проверки. Теги и Releases создавайте только по решению владельца: для настоящего релиза используйте подписанный аннотированный тег на проверенном SHA и immutable Release.

Сам шаблон дополнительно выполняет две проверки `Template initialization`; для временного smoke-проекта не создавайте теги или релизы и не публикуйте его.
