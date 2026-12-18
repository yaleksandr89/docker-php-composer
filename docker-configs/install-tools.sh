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

# Deployer 8 требует PHP 8.3+. На 8.1 установка завершилась до Laravel.
case "$LINE" in
    8.2) exit 0 ;;
    8.3|8.4|8.5) ;;
    *) echo "Unsupported Deployer line: $LINE" >&2; exit 1 ;;
esac
# Composer пишет только во временный каталог. В образ переносим копию от root.
build=$(mktemp -d)
trap 'rm -r -- "$build"' EXIT
chown nobody "$build"
install -d -o nobody "$build/deployer"
install -m 644 /mnt/deployer/composer.{json,lock} "$build/deployer/"
cd "$build/deployer"
jq -e '[.packages[] | select(.name == "deployer/deployer").version] == ["v8.0.5"]' composer.lock >/dev/null
runuser -u nobody -- env HOME="$build" COMPOSER_HOME="$build/home" COMPOSER_CACHE_DIR="$build/cache" \
    composer install --no-dev --no-interaction --no-plugins --no-scripts --prefer-dist --no-progress
runuser -u nobody -- env HOME="$build" COMPOSER_HOME="$build/home" COMPOSER_CACHE_DIR="$build/cache" \
    composer check-platform-reqs --no-dev --no-plugins --no-scripts
jq -e '[.packages[] | select(.name == "deployer/deployer").version] == ["v8.0.5"]' vendor/composer/installed.json >/dev/null
install -d /opt/tools
cp -R "$build/deployer" /opt/tools/
cd /opt/tools/deployer
ln -s /opt/tools/deployer/vendor/bin/dep /usr/local/bin/dep
version=$(runuser -u nobody -- dep --version)
test "$version" = 'Deployer 8.0.5'
