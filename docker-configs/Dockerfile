# Официальный CLI amd64. Compose передаёт точный манифест выбранной линии.
ARG BASE=php:8.5.13-cli-trixie@sha256:feab1da432e89e2de60c795400be1f4b00d6bc76f50c79c0692c186fa3cce0b1
FROM ${BASE}
ARG LINE
RUN case "$LINE" in 8.1|8.2|8.3|8.4|8.5) test "$LINE" = "${PHP_VERSION%.*}";; *) echo "Blocked extension matrix for $LINE" >&2; exit 1;; esac
# Модули собираются заново под ABI этой версии PHP.
COPY docker-configs/install-extensions.sh /opt/
RUN bash /opt/install-extensions.sh
COPY docker-configs/php/ /usr/local/etc/php/conf.d/
# Инструменты в /opt не скрываются томом домашнего каталога.
COPY docker-configs/tools/laravel/8.2/ /opt/laravel/
COPY docker-configs/install-tools.sh /opt/
ENV TZ=UTC DEBUG_HOST=host.docker.internal DEBUG_PORT=9003 COMPOSER_PROCESS_TIMEOUT=1200
RUN --mount=type=bind,source=tools/deployer,target=/mnt/deployer bash /opt/install-tools.sh
# Коллизия UID или GID останавливает сборку. Права bind-каталога не меняем.
ARG HOST_UID
ARG HOST_GID
RUN test "$HOST_UID" -gt 0 && test "$HOST_GID" -gt 0 \
    && groupadd -g "$HOST_GID" project \
    && useradd -m -u "$HOST_UID" -g project -s /bin/bash project \
    && install -d -o project -g project -m 700 /home/project/.composer /home/project/.cache/composer
ENV HOME=/home/project COMPOSER_HOME=/home/project/.composer COMPOSER_CACHE_DIR=/home/project/.cache/composer
USER project
WORKDIR /project
CMD ["sleep", "infinity"]
