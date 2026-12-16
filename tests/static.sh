#!/bin/bash
# Проверяем отказы на отдельной копии и сверяем отсутствие побочных эффектов.
set -euo pipefail
unset MAKEFLAGS MFLAGS MAKEOVERRIDES PHP
source tests/smoke.sh
for script in scripts/*.sh tests/*.sh docker-configs/*.sh; do
    bash -n "$script"
done
make help > /dev/null
grep -Fxq "ARG BASE=$(awk '/BASE: php:8.5/{print $2}' docker-compose.yml)" docker-configs/Dockerfile
tmp=$(mktemp -d /tmp/phpkit_static_XXXXXXXXXXXX)
project=${tmp##*/}
project=${project,,}
trap 'rm -r -- "$tmp"' EXIT
cp --parents Makefile .env.example docker-compose.yml scripts/{toolkit.sh,validate-compose.py} "$tmp"
cd "$tmp"
reject() {
    local expected=$1
    shift
    if "$@" >result 2>&1; then
        echo "Unexpected success: $*" >&2
        exit 1
    fi
    grep -Eq "$expected" result || { cat result; exit 1; }
}
reject 'make init' make check-env
echo sentinel >.docker.env
reject 'Legacy' make init
[[ ! -e .env ]]
cp .env.example .env
reject 'Legacy' make up
reject 'Legacy' make init
cmp .env.example .env
grep -qx sentinel .docker.env
rm .env .docker.env
ln -s .env.example .env
reject 'regular' make init
reject 'make init' make check-env
unlink .env
make init
grep -Fx "COMPOSE_PROJECT_NAME=$project" .env
grep -Fx "TOOLKIT_PATH=$tmp" .env
if grep -Eq '^name[[:space:]]*:' docker-compose.yml; then
    echo 'PhpStorm needs directory-based Compose lookup' >&2
    exit 1
fi
grep -Fx "HOST_UID=$(id -u)" .env
grep -Fx "HOST_GID=$(id -g)" .env
reject 'directory' make check-env
echo '# sentinel' >>.env
make init
grep -qx '# sentinel' .env
mkdir 'project fixture'
ln -s / unsafe
touch file
write_env() {
    printf '%s\n' "HOST_PROJECT_PATH=$1" "HOST_UID=${2-$(id -u)}" "HOST_GID=${3-$(id -g)}" "TOOLKIT_PATH=$tmp" "COMPOSE_PROJECT_NAME=$project" >.env
}
fresh() {
    DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fresh
}
write_env "$tmp/project fixture"
fresh
for value in '' relative / "$HOME" /tmp "$tmp/unsafe" "$tmp/missing" "$tmp/file" '$(touch injected)'; do
    write_env "$value"
    reject 'Invalid .env|directory|path' make up
done
for bad in 0 abc 0001 4294967296; do
    write_env "$tmp/project fixture" "$bad"
    reject 'non-root' make up
    write_env "$tmp/project fixture" "$(id -u)" "$bad"
    reject 'non-root' make up
done
write_env "$tmp/project fixture"
echo HOST_UID=1 >>.env
reject Duplicate make up
write_env "$tmp/project fixture"
for line in '' 9.0 8.6 8.0 7.4 '$(shell touch injected)' '8.4;touch injected'; do
    reject 'Invalid PHP|disabled' make up "PHP=$line"
done
reject Explicit make up-legacy
reject up-legacy make up PHP=8.1
reject up-legacy make up PHP=8.2
reject Explicit make up-legacy PHP=8.4
reject Require make clean
for shell in bash zsh; do
    HOST_UID=0 TOOLKIT_PATH=/ HOST_PROJECT_PATH=/ COMPOSE_PROJECT_NAME=wrong "$shell" -c 'make config' >ambient
    make config | cmp - ambient
done
reject 'local default' env DOCKER_HOST=tcp://invalid.invalid:2375 make up
make config >model
cp docker-compose.yml original
# Меняем тома местами без изменения числа служб, имён и числа монтирований.
changes=(
    's|home83:/home|swap:/home|;s|home84:/home|home83:/home|;s|swap:/home|home84:/home|'
    's/init: true/privileged: true/'
    's/init: true/network_mode: host/'
    's/LINE: "8.5"/LINE: "8.4"/'
    's/^  php85:/  php86:/'
    's/^  local.php.instance:.*/  local.php.instance: unknown/'
    '/^  home85:$/a\    name: wrong'
    '/^  init: true$/a\  ports: ["127.0.0.1:19003:9003"]'
)
for change in "${changes[@]}"; do
    sed "$change" original >docker-compose.yml
    reject 'Unsafe model' make check-env
done
cp original docker-compose.yml
fresh
[[ ! -e injected && ! -e missing && -z $(ls -A 'project fixture') ]]
init_docker_scope
printf 'services:\n  decoy:\n    image: scratch\n' >decoy.yml
services=$(COMPOSE_FILE="$PWD/decoy.yml" COMPOSE_PROFILES=legacy COMPOSE_PROJECT_NAME=decoy \
    profiles=modern dc config --services | sort)
[[ $services == $'php83\nphp84\nphp85' ]]
rmdir "/tmp/php-composer-$project.lock"
echo 'Static checks OK'
