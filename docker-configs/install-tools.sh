#!/bin/bash
set -euo pipefail
cd /usr/local/bin
# Проверяем опубликованные суммы PHAR и архива amd64 до запуска или распаковки.
fetch() {
    curl -fsSL --retry 3 "$1" -o "$2"
    echo "$3  $2" | sha256sum -c -
}
fetch https://getcomposer.org/download/2.11.4/composer.phar composer 564e8ef1c09f08d3e3244b652e61379ee5153a8ea014debce0490ac9f81ec8de
fetch https://github.com/wp-cli/wp-cli/releases/download/v3.0.1/wp-cli-3.0.1.phar wp 9fa301a5a49818abc77f5a0c70656978487cefc53150c1abc3ac2562d733a161
fetch https://github.com/symfony-cli/symfony-cli/releases/download/v5.23.0/symfony-cli_linux_amd64.tar.gz symfony.tar.gz c6680aa22d1e15b4f742fd95b4e6af3e28d3e611d364b4bba3ec24dbfa6f3d0c
tar xf symfony.tar.gz symfony
rm symfony.tar.gz
chmod 755 composer wp symfony
# Laravel Installer 5.33 требует PHP от 8.2.
if [[ $LINE == 8.1 ]]; then
    exit 0
fi
cd /opt/laravel
# Только проверенный lock без плагинов и скриптов. Временный кеш удаляем в том же слое.
export COMPOSER_HOME=/tmp/installer
composer install --no-scripts --no-plugins --no-interaction --no-dev --prefer-dist
composer check-platform-reqs --no-plugins --no-dev
ln -s /opt/laravel/vendor/bin/laravel /usr/local/bin/laravel
rm -rf /tmp/installer
