#!/bin/bash
# Одноразовая копия для PhpStorm. Регистрация хранится вне доступного PHP каталога.
set -euo pipefail
cd "$(dirname "$0")/.."
root=$(pwd -P)
source tests/smoke.sh
umask 077
fail() { echo "$*" >&2; exit 1; }
case "${1-}:$#" in
    prepare:1)
        parent=$(mktemp -d /tmp/phpstorm_XXXXXXXXXXXX)
        id=${parent##*/}
        ;;
    cleanup:2)
        id=$2
        [[ $id =~ ^phpstorm_[a-zA-Z0-9]{12}$ ]] || fail 'Invalid fixture ID'
        parent=/tmp/$id
        if [[ ! -e $parent && ! -L $parent ]]; then
            echo "Fixture directory absent: $parent. No Docker resources touched."
            exit 0
        fi
        ;;
    *) fail 'Usage: bash scripts/ide-fixture.sh prepare | cleanup phpstorm_ID' ;;
esac
[[ -d $parent && ! -L $parent && -O $parent && $(stat -c %a "$parent") == 700 ]] || fail "Unsafe directory $parent"
exec 8<"$parent"
flock -w 10 8 || fail "Fixture busy: $id"
project=ide_${id,,}
kit=$parent/$project
# Старые зарегистрированные копии оставляем на исходном пути для проверки и очистки.
if [[ $1 == cleanup && ! -e $kit && ! -L $kit ]]; then
    kit=$parent/toolkit
fi
fixture="$parent/project fixture"
owner="$project|$kit|$fixture|$(id -u):$(id -g)"
echo "Cleanup from $root: bash scripts/ide-fixture.sh cleanup $id"
trap 'echo "Failed at line $LINENO. Inspect $parent and the named resources before retrying." >&2' ERR
compose_file=compose.yaml
# Только очистка ранее зарегистрированной копии: её файлы и хеши не переименовываем.
# Команды самой копии всё равно проверяются её исходным валидатором.
if [[ $1 == cleanup && ! -e $kit/compose.yaml && ! -L $kit/compose.yaml &&
    -f $kit/docker-compose.yml && ! -L $kit/docker-compose.yml ]]; then
    compose_file=docker-compose.yml
fi
files=(Makefile .dockerignore .env.example "$compose_file" scripts/{toolkit.sh,validate-compose.py}
    tools/deployer/composer.{json,lock}
    docker-configs/{Dockerfile,install-{extensions,tools}.sh,php/99-{development,jit,xdebug}.ini,tools/laravel/8.2/composer.{json,lock}} tests/runtime.php)
config() {
    printf '%s\n' "HOST_PROJECT_PATH=$fixture" "TOOLKIT_PATH=$kit" "HOST_UID=$(id -u)" "HOST_GID=$(id -g)" \
        "COMPOSE_PROJECT_NAME=$project" TZ=UTC DEBUG_HOST=host.docker.internal DEBUG_PORT=9003
}
identity() {
    printf '%s\n' "$owner"
    stat -c '%d:%i:%u' "$parent" "$kit" "$fixture"
    sha256sum "${files[@]}" .env
}
fresh() {
    DEFAULT_SELECTION=undefined timeout 90 bash scripts/toolkit.sh fresh
}
if [[ $1 == prepare ]]; then
    rollback() {
        local rc=$?
        trap - EXIT
        cd "$root"
        exec 8<&-
        if [[ -f $parent/registered ]]; then
            bash scripts/ide-fixture.sh cleanup "$id"
        else
            # До регистрации запуск Docker запрещён, каталог создан этим процессом.
            rm -r --one-file-system -- "$parent"
        fi
        exit "$rc"
    }
    trap rollback EXIT
    trap 'exit 130' INT TERM
    mkdir "$kit" "$fixture"
    cp --preserve=mode --parents "${files[@]}" "$kit"
    cp tests/{debug-target,dbgp-listener}.php "$fixture/"
    cd "$kit"
    config >.env
    # До регистрации ничего не создаём на демоне, в том числе при коллизии имени.
    fresh
    identity >"$parent/pending"
    mv "$parent/pending" "$parent/registered"
    timeout 1200 make -f Makefile up PHP=8.5
    timeout 90 make -f Makefile check-env doctor
    trap - EXIT INT TERM
    printf 'Config: %s/.env\n' "$kit"
    printf 'Toolkit: %s\nProject: %s\nCompose: %s\nName: %s\nService: php85\n' "$kit" "$fixture" "$kit/compose.yaml" "$project"
    exit 0
fi

# Проверяем прежние пути и файлы до выполнения команд из копии.
for dir in "$kit" "$fixture"; do
    [[ -d $dir && ! -L $dir && -O $dir ]] || fail "Unsafe directory $dir"
done
# Вложенное монтирование может указывать за пределы временной копии.
awk -v prefix="$parent/" 'index($5,prefix)==1 {exit 1}' /proc/self/mountinfo || fail "Nested mount under $parent"
cd "$kit"
[[ -f $parent/registered && ! -L $parent/registered ]] || fail "No registration for $parent. No automatic deletion."
for file in "${files[@]}" .env; do
    [[ -f $file && ! -L $file && $(realpath -e "$file") == "$kit/$file" ]] || fail "Unsafe file $file"
done
config | cmp - .env
identity | cmp - "$parent/registered"
tmp=$(mktemp -d)
trap 'rm -r -- "$tmp"' EXIT
init_docker_scope
DELETE_TEST_VOLUMES=yes cleanup_resources
cd "$root"
rm -r --one-file-system -- "$parent"
echo "Removed $parent"
