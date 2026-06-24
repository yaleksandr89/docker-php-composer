SHELL := /bin/bash
.DEFAULT_GOAL := help

DOCKER_COMPOSE ?= docker compose
ENV_FILE := .docker.env
ENV_FILE_EXAMPLE := .docker.env.example
COMPOSE_COMMAND := $(DOCKER_COMPOSE) --env-file $(ENV_FILE)

.PHONY: \
	help init check-env-file check-env check-running \
	config build rebuild up down restart \
	shell php composer versions logs ps containers images resources clean

help:
	@printf '%s\n' \
		'Available commands:' \
		'  make init                              Create .docker.env from the example.' \
		'  make config                            Validate the Docker Compose configuration.' \
		'  make build                             Build the PHP + Composer image.' \
		'  make rebuild                           Rebuild the image without Docker cache.' \
		'  make up                                Start or recreate the PHP container; does not force a build.' \
		'  make down                              Stop and remove this project container and network.' \
		'  make restart                           Restart the existing PHP container.' \
		'  make shell                             Open Bash inside the running PHP container.' \
		'  make php ARGS="-v"                     Run PHP inside the running container.' \
		'  make composer ARGS="install"           Run Composer inside the running container.' \
		'  make versions                          Show installed PHP and Composer versions.' \
		'  make logs                              Follow PHP service logs.' \
		'  make ps                                Show running Compose services.' \
		'  make containers                        Show this project containers, including stopped ones.' \
		'  make images                            Show images used by this Compose project.' \
		'  make resources                         Show this project containers and images.' \
		'  make clean                             Remove this project containers, network, and service image.'

init:
	@if [ -f "$(ENV_FILE)" ]; then \
		echo "$(ENV_FILE) already exists; nothing changed."; \
	else \
		cp "$(ENV_FILE_EXAMPLE)" "$(ENV_FILE)"; \
		echo "Created $(ENV_FILE). Set PHP_VERSION, COMPOSER_VERSION, HOST_PROJECT_PATH, HOST_UID, and HOST_GID."; \
	fi

check-env-file:
	@test -f "$(ENV_FILE)" || (echo "Missing $(ENV_FILE). Run: make init" && exit 1)

check-env: check-env-file
	@for key in PHP_VERSION COMPOSER_VERSION HOST_UID HOST_GID; do \
		value="$$(sed -n "s/^$${key}=//p" "$(ENV_FILE)" | tail -n 1)"; \
		if [ -z "$$value" ]; then \
			echo "Set $$key in $(ENV_FILE)."; \
			exit 1; \
		fi; \
	done
	@host_path="$$(sed -n 's/^HOST_PROJECT_PATH=//p' "$(ENV_FILE)" | tail -n 1)"; \
	case "$$host_path" in \
		'') \
			echo "Set HOST_PROJECT_PATH in $(ENV_FILE)."; \
			exit 1 ;; \
		__SET_ABSOLUTE_PATH_TO_YOUR_PHP_PROJECT__) \
			echo "Set an absolute HOST_PROJECT_PATH in $(ENV_FILE)."; \
			exit 1 ;; \
		/*) ;; \
		*) \
			echo "HOST_PROJECT_PATH must be an absolute path."; \
			exit 1 ;; \
	esac; \
	test -d "$$host_path" || \
		(echo "HOST_PROJECT_PATH does not exist or is not a directory: $$host_path" && exit 1)

check-running: check-env
	@$(COMPOSE_COMMAND) ps --status running --services | grep -qx 'php' || \
		(echo "PHP service is not running. Run: make up" && exit 1)

config: check-env
	$(COMPOSE_COMMAND) config

build: check-env
	$(COMPOSE_COMMAND) build

rebuild: check-env
	$(COMPOSE_COMMAND) build --no-cache

up: check-env
	$(COMPOSE_COMMAND) up -d

down: check-env-file
	$(COMPOSE_COMMAND) down --remove-orphans

restart: check-env-file
	$(COMPOSE_COMMAND) restart php

shell: check-running
	$(COMPOSE_COMMAND) exec php bash

php: check-running
	$(COMPOSE_COMMAND) exec php php $(ARGS)

composer: check-running
	$(COMPOSE_COMMAND) exec php composer $(ARGS)

versions: check-running
	$(COMPOSE_COMMAND) exec php sh -lc 'php -v && composer --version'

logs: check-env-file
	$(COMPOSE_COMMAND) logs -f php

ps: check-env-file
	$(COMPOSE_COMMAND) ps

containers: check-env-file
	$(COMPOSE_COMMAND) ps -a

images: check-env-file
	$(COMPOSE_COMMAND) images

resources: check-env-file
	@echo 'Containers:'
	$(COMPOSE_COMMAND) ps -a
	@printf '\n%s\n' 'Service images:'
	$(COMPOSE_COMMAND) images

clean: check-env-file
	$(COMPOSE_COMMAND) down --remove-orphans --rmi all