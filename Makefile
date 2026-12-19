###############################################################################
# Makefile — PHP Composer
# Управление локальным инструментарием PHP, Composer и Xdebug
###############################################################################

SHELL := /bin/bash
.DEFAULT_GOAL := help

# Публичные команды
targets := init check-env config build rebuild up up-legacy down restart \
           shell php composer versions modules ini doctor test logs ps \
           containers images resources clean

.PHONY: help $(targets)

# Передаём значения буквально, без повторного раскрытия функций Make.
override SELECTOR := $(value PHP)
override DEFAULT_SELECTION := $(filter undefined,$(origin PHP))
override TOOL_ARGS := $(value ARGS)
override CONFIRMATION := $(value CONFIRM)
export SELECTOR DEFAULT_SELECTION TOOL_ARGS CONFIRMATION
unexport PHP ARGS CONFIRM

# Краткая справка
help:
	@printf '%s\n' \
		'PHP Composer — Commands / Команды:' \
		'make help: Show commands / Список команд' \
		'make init: Create missing .env / Создать .env без перезаписи' \
		'make check-env: Verify local instance / Проверить локальный экземпляр' \
		'make config: Print resolved model / Показать конфигурацию Compose' \
		'make build: Refresh base and build PHP 8.3–8.5 / Обновить базы и собрать PHP 8.3–8.5' \
		'make build PHP=8.4: Build selected minor or patch from .env / Собрать выбранную линию или patch из .env' \
		'make build PHP=8.2: Refresh transitional line / Обновить переходную линию PHP' \
		'make rebuild PHP=8.4: Refresh base and build without cache / Обновить базу и пересобрать без кеша' \
		'make up: Build and start PHP 8.3–8.5 / Собрать и запустить PHP 8.3–8.5' \
		'make up PHP=8.4: Start selected PHP / Запустить выбранную версию PHP' \
		'make up-legacy PHP=8.2: Transitional PHP / Переходная версия PHP' \
		'make up-legacy PHP=8.1: Risk, EOL / Внимание, поддержка завершена' \
		'make down: Remove containers and network / Удалить контейнеры и сеть экземпляра' \
		'make restart: Restart selected PHP (default 8.5) / Перезапустить выбранную службу (по умолчанию 8.5)' \
		'make shell PHP=8.3: Open Bash / Открыть Bash' \
		'make php ARGS="-v": Run PHP (default 8.5) / Запустить PHP (по умолчанию 8.5)' \
		'make composer ARGS="--version": Run Composer / Запустить Composer' \
		'make versions: Show tool versions / Версии инструментов' \
		'make modules: List extensions / Список расширений' \
		'make ini: Show INI files / Список INI' \
		'make doctor: Verify runtime / Проверить среду' \
		'make test: Test modern lines and isolation / Проверить современные линии и изоляцию' \
		'make test PHP=8.4: Test one line / Проверить одну линию' \
		'make logs: Follow selected logs / Следить за журналом выбранной службы' \
		'make ps: List running services / Работающие службы' \
		'make containers: Include stopped containers / Все контейнеры экземпляра' \
		'make images: Show project images / Образы служб' \
		'make resources: List containers and images / Контейнеры и образы' \
		'make clean CONFIRM=project: Confirm down, keep cache / Подтвердить очистку с сохранением кеша'

# Проверка параметров и управление жизненным циклом
$(targets):
	@bash scripts/toolkit.sh $@
