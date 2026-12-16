#!/bin/bash
set -euo pipefail
export DEBIAN_FRONTEND=noninteractive
# Утилиты разработчика остаются в образе. Заголовки ниже нужны только для сборки.
apt-get update
apt-get install -y --no-install-recommends git openssh-client rsync unzip zip jq bzip2 7zip
# Сохраняем исходный набор пакетов перед установкой зависимостей расширений.
saved=$(apt-mark showmanual)
apt-get install -y --no-install-recommends libbz2-dev libpng-dev libjpeg-dev libfreetype-dev libgmp-dev libicu-dev libxslt1-dev libpq-dev libxml2-dev libzip-dev libmemcached-dev libsasl2-dev libmagickwand-dev libyaml-dev
docker-php-ext-configure gd --with-jpeg --with-freetype
docker-php-ext-install -j4 bcmath bz2 gd gmp intl xsl mysqli pdo_mysql pgsql pdo_pgsql soap sockets pcntl exif zip
# Архивы PECL привязаны к версии и SHA-256. Распаковываем только после проверки.
build_module() (
    package=$1
    hash=$2
    shift 2
    cd /tmp
    curl -fsS --retry 3 "https://pecl.php.net/get/$package.tgz" -o "$package.tgz"
    echo "$hash  $package.tgz" | sha256sum -c -
    tar xf "$package.tgz"
    cd "$package"
    phpize
    ./configure "$@"
    make -j4
    make install
    docker-php-ext-enable "${package%-*}"
    cd ..
    rm -rf "$package" "$package.tgz" package.xml
)
# Для PHP 8.5 нет совместимого стабильного igbinary. Отключаем обе интеграции явно.
if [[ $LINE == 8.5 ]]; then
    mode=disable
else
    mode=enable
    build_module igbinary-3.2.16 8bf25d465abc7973d9e2c9a3039a5f8eea635b23bc1477017ff3999ff95836da
fi
build_module redis-6.3.0 0d5141f634bd1db6c1ddcda053d25ecf2c4fc1c395430d534fd3f8d51dd7f0b5 "--${mode}-redis-igbinary"
build_module memcached-3.4.0 c163434eb0da97c8f45c7ad41d979d381f8b81c49402b1b90b063987fb37972e "--${mode}-memcached-igbinary"
build_module imagick-3.8.1 3a3587c0a524c17d0dad9673a160b90cd776e836838474e173b549ed864352ee
build_module yaml-2.3.0 bc8404807a3a4dc896b310af21a7f8063aa238424ff77f27eb6ffa88b5874b8a
build_module xdebug-3.5.3 f073de91bea046106abf4d6071c963ea71e58571df6ce58948ceca89d121cb2d
# Удерживаем библиотеки модулей, учитывая оба пути Debian до и после объединения /usr.
apt-mark auto '.*' >/dev/null
printf '%s\n' "$saved" | grep -vxF -f <(tr '[:space:]' '\n' <<<"$PHPIZE_DEPS" ) | xargs -r apt-mark manual
find /usr/local/lib/php/extensions -name '*.so' -exec ldd {} \; |
    awk '/=> \/(usr\/)?lib/ {print $(NF-1)}' | sort -u |
    sed -E 's;^(/usr)?/lib/;*/lib/;' | xargs -r dpkg-query -S | cut -d: -f1 | sort -u | xargs -r apt-mark manual
apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false
rm -rf /var/lib/apt/lists/*
