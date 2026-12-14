# syntax=docker/dockerfile:1

ARG PHP_VERSION
ARG COMPOSER_VERSION

FROM composer/composer:${COMPOSER_VERSION} AS composer

FROM php:${PHP_VERSION}-cli

ARG HOST_UID
ARG HOST_GID

ENV DEBIAN_FRONTEND=noninteractive \
    COMPOSER_HOME=/tmp/composer \
    COMPOSER_ALLOW_SUPERUSER=0

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        bash \
        ca-certificates \
        git \
        openssh-client \
        rsync \
        passwd \
        unzip \
        zip \
    && rm -rf /var/lib/apt/lists/* \
    && groupadd --gid "$HOST_GID" project \
    && useradd --uid "$HOST_UID" --gid "$HOST_GID" --home-dir /tmp --shell /bin/sh project \
    && install -d -o project -g project -m 0700 /tmp/.ssh

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

RUN COMPOSER_HOME=/opt/deployer COMPOSER_ALLOW_SUPERUSER=1 \
    composer global require 'deployer/deployer:8.0.5' \
    && ln -s /opt/deployer/vendor/bin/dep /usr/local/bin/dep

WORKDIR /project

CMD ["sleep", "infinity"]
