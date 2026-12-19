# Официальный CLI amd64. Compose передаёт выбранный minor или patch; PHP 8.1 закреплён по digest.
ARG BASE=php:8.5-cli-trixie
FROM ${BASE}
ARG LINE
ARG PHP_RELEASE
# Сверяем нативный CLI, стабильный patch и выбранную версию до установки расширений.
RUN case "$LINE" in 8.1|8.2|8.3|8.4|8.5) ;; *) echo "Blocked extension matrix for $LINE" >&2; exit 1;; esac \
    && php -n -r 'if (PHP_SAPI !== "cli" || !preg_match("/^8\.[1-5]\.[0-9]+$/D", PHP_VERSION) || PHP_VERSION !== getenv("PHP_VERSION") || PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION !== $argv[1] || ($argv[2] !== $argv[1] && $argv[2] !== PHP_VERSION)) { fwrite(STDERR, "Unexpected PHP CLI version\n"); exit(1); } echo "Base PHP CLI ", PHP_VERSION, PHP_EOL;' "$LINE" "$PHP_RELEASE" \
    && . /etc/os-release \
    && case "$LINE:$ID:$VERSION_CODENAME" in 8.1:debian:bookworm|8.2:debian:trixie|8.3:debian:trixie|8.4:debian:trixie|8.5:debian:trixie) ;; *) echo "Unexpected PHP base distribution" >&2; exit 1;; esac
# Метка хранит запрошенную версию, не выдавая moving-тег за фактический patch.
LABEL local.php.release="$PHP_RELEASE"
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
