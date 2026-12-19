#!/bin/bash
set -euo pipefail
fail() { echo "$*" >&2; exit 1; }
# Разрешён только локальный системный сокет. Не обращаемся к удалённому демону.
[[ -z ${DOCKER_HOST-} && ${DOCKER_CONTEXT-default} == default && -z ${DOCKER_CONFIG-} && -z ${BUILDX_BUILDER-} ]] || fail 'Use local default Docker context without overrides'
[[ $(docker context show) == default && $(docker context inspect default --format '{{.Endpoints.docker.Host}}') == unix:///var/run/docker.sock ]] || fail 'Expected default Unix socket'
[[ -S /var/run/docker.sock && $(stat -Lc %u /var/run/docker.sock) == 0 ]] || fail 'Expected root-owned Docker socket'
command -v python3 >/dev/null || fail 'Python 3 required'

action=$1
# Старый файл даже в виде ссылки требует явного переноса владельцем.
if [[ $action != test && ( -e .docker.env || -L .docker.env ) ]]; then
    fail 'Legacy .docker.env: archive outside toolkit and migrate to .env before use'
fi
if [[ $DEFAULT_SELECTION == undefined ]]; then SELECTOR=8.5; fi
case "$SELECTOR" in
    8.1|8.2|8.3|8.4|8.5) line=$SELECTOR ;;
    7.4|8.0) fail 'Legacy EOL: disabled pending proof' ;;
    *) fail 'Invalid PHP selector' ;;
esac
service=php${line/./}
# После окончания поддержки не выдаём доступный исторический тег за security update.
warn82() {
    if [[ $(date -u +%Y%m%d) > 20261231 ]]; then
        echo 'WARNING: PHP 8.2 EOL; available tags do not imply security support; no automatic migration' >&2
    else
        echo 'WARNING: PHP 8.2 transitional; security support ends 2026-12-31; no automatic migration' >&2
    fi
}
case "$action" in
    init)
        [[ ! -L .env && ( ! -e .env || -f .env ) ]] || fail 'Expected regular .env'
        [[ ! -e .env ]] || exit 0
        root=$(pwd -P)
        [[ $root =~ ^/[[:alnum:]_./+@\ -]+$ && $root != *' ' && $(id -u) != 0 && $(id -g) != 0 ]] || fail 'Unsafe toolkit path or user'
        # PhpStorm использует имя каталога, когда в YAML нет поля name.
        project=${root##*/}
        project=${project,,}
        project=${project//[^a-z0-9_-]/}
        [[ $project =~ ^[a-z0-9] ]] || fail 'Use a toolkit directory beginning with a letter or digit'
        (umask 077; set -C; sed -e "s/^COMPOSE_PROJECT_NAME=.*/COMPOSE_PROJECT_NAME=$project/" \
            -e "s|^TOOLKIT_PATH=.*|TOOLKIT_PATH=$root|" \
            -e "s/^HOST_UID=.*/HOST_UID=$(id -u)/" -e "s/^HOST_GID=.*/HOST_GID=$(id -g)/" .env.example >.env)
        exit ;;
    test)
        bash tests/static.sh
        if [[ $DEFAULT_SELECTION == undefined ]]; then
            bash tests/smoke.sh
            exec bash tests/isolation.sh
        fi
        exec bash tests/smoke.sh "$line" ;;
    up-legacy)
        case "$line" in
            8.1) echo 'WARNING: PHP 8.1 EOL, unpatched GHSA-mmf9-xm3v-hg2x, avoid untrusted HTTP' >&2 ;;
            8.2) warn82 ;;
            *) fail 'Explicit transitional or legacy PHP required' ;;
        esac ;;
    up)
        [[ $line != 8.1 && $line != 8.2 ]] || fail 'Use up-legacy with explicit PHP' ;;
    build|rebuild)
        [[ $line != 8.1 ]] || fail 'PHP 8.1 EOL is frozen; use up-legacy with explicit PHP'
        if [[ $line == 8.2 ]]; then warn82; fi ;;

    clean) [[ $CONFIRMATION == project ]] || fail 'Require CONFIRM=project' ;;
esac

# Буквальный поднабор dotenv без подстановок, повторов и неизвестных ключей.
[[ -f .env && ! -L .env ]] || fail 'Run make init and edit .env'
if IFS= read -r -d '' _ <.env; then fail "Binary dotenv"; fi
declare -A cfg
while IFS= read -r row || [[ -n $row ]]; do
    [[ -z $row || $row == '#'* ]] && continue
    [[ $row =~ ^(COMPOSE_PROJECT_NAME|TOOLKIT_PATH|HOST_PROJECT_PATH|HOST_UID|HOST_GID|TZ|DEBUG_HOST|DEBUG_PORT|PHP8[2345]_VERSION)=(.+)$ ]] || fail 'Invalid .env entry'
    key=${BASH_REMATCH[1]}
    [[ ! -v cfg[$key] ]] || fail "Duplicate $key"
    cfg[$key]=${BASH_REMATCH[2]}
done <.env
# Селектор PHP по-прежнему выбирает службу. .env меняет только patch этой линии.
# Отсутствующие параметры сохраняют совместимость со старым .env, пустые запрещены.
declare -A releases=([php81]=8.1.34)
for minor in 2 3 4 5; do
    key=PHP8${minor}_VERSION
    release=${cfg[$key]-8.$minor}
    [[ $release =~ ^8\.$minor(\.(0|[1-9][0-9]*))?$ ]] || fail "Invalid $key: expected 8.$minor or a stable patch of that line"
    releases[php8$minor]=$release
done
project=${cfg[COMPOSE_PROJECT_NAME]:-}
[[ $project =~ ^[a-z0-9][a-z0-9_-]*$ ]] || fail 'Invalid project name'
[[ ${cfg[TOOLKIT_PATH]:-} == "$(pwd -P)" && $PWD == "$(pwd -P)" && $PWD =~ ^/[[:alnum:]_./+@\ -]+$ ]] || fail 'Set TOOLKIT_PATH to pwd -P'
uid=$(id -u)
gid=$(id -g)
[[ $uid != 0 && $gid != 0 && ${cfg[HOST_UID]:-} == "$uid" && ${cfg[HOST_GID]:-} == "$gid" ]] || fail 'Use non-root id -u / id -g'
path=${cfg[HOST_PROJECT_PATH]:-}
[[ $path =~ ^/[[:alnum:]_./+@\ -]+$ && -d $path && -w $path ]] || fail 'Expected writable absolute project directory'
[[ $(realpath -e -- "$path") == "$path" && $path != */ && $path == /*/*/* ]] || fail 'Use canonical narrow path'
home=$(getent passwd "$uid" | cut -d: -f6)
[[ $path != "$home" && $path != "$HOME" && $home != "$path/"* && $HOME != "$path/"* && $(stat -c %u "$path") == "$uid" ]] || fail 'Unsafe project path or owner'
case "$path/" in
    /root/*|/etc/*|/proc/*|/sys/*|/dev/*|/run/*|/usr/*|/var/lib/* ) fail 'Unsafe mount' ;;
esac
[[ $path != */.* && $path != *' ' && $path != *'__SET_'* ]] || fail 'Unsafe mount'
port=${cfg[DEBUG_PORT]:-9003}
zone=${cfg[TZ]:-UTC}
[[ $port =~ ^[1-9][0-9]{0,4}$ && $port -le 65535 && ${cfg[DEBUG_HOST]:-host.docker.internal} =~ ^[a-zA-Z0-9][a-zA-Z0-9.-]*$ ]] || fail 'Invalid debugger endpoint'
[[ $zone =~ ^[A-Za-z0-9_+/-]+$ && -f /usr/share/zoneinfo/$zone ]] || fail 'Invalid timezone'

# Изолируем Compose от значений оболочки. Имя проекта блокируем до конца операции.
lock="/tmp/php-composer-$project.lock"
mkdir -p -m 755 -- "$lock"
[[ -d $lock && ! -L $lock && -O $lock ]] || fail 'Unsafe project lock'
exec 9<"$lock"
flock -w 60 9 || fail 'Project busy'
# Пустая запись публичного реестра исключает автообнаружение помощника паролей.
anonymous=$(mktemp -d)
trap 'rm -r -- "$anonymous"' EXIT
echo '{"auths":{"https://index.docker.io/v1/":{}}}' >"$anonymous/config.json"
engine() {
    env -i PATH="$PATH" HOME="$HOME" DOCKER_CONFIG="$anonymous" docker --context default "$@"
}
dc() {
    engine compose --project-directory "$PWD" --profile '*' -f compose.yaml --env-file .env -p "$project" "$@"
}
model=$(dc config --format json)
inventory=$(env -i PATH="$PATH" HOME="$HOME" DOCKER_CONFIG="$anonymous" python3 -I scripts/validate-compose.py "$project" "$path" "${cfg[DEBUG_HOST]:-host.docker.internal}" "$port" "$zone" "$action" \
    "${releases[php82]}" "${releases[php83]}" "${releases[php84]}" "${releases[php85]}" <<<"$model")
case "$action" in
    config) printf '%s\n' "$model"; exit ;;
    check-env|fresh) exit ;;
    fixture-volumes) [[ -z $inventory ]] || printf '%s\n' "$inventory"; exit ;;
esac
selected=("$service")
if [[ $DEFAULT_SELECTION == undefined ]]; then selected=(php83 php84 php85); fi
# После проверки принадлежности сверяем выбранный тег и реальный PHP в контейнере.
# -n и /opt исключают пользовательские INI и рабочий каталог приложения.
check_running_release() {
    local candidate=$1 actual configured expected
    expected=${releases[$candidate]}
    configured=$(engine container inspect -f '{{index .Config.Labels "local.php.release"}}' "$project-$candidate-1")
    [[ $configured == "$expected" ]] || fail "PHP selection changed for $candidate (expected $expected). Run make up or make up-legacy for that line."
    actual=$(dc exec -T -w /opt "$candidate" php -n -r 'echo PHP_VERSION;')
    [[ $actual =~ ^8\.[1-5]\.(0|[1-9][0-9]*)$ && ${actual%.*} == "8.${candidate: -1}" &&
        ( $expected == "${actual%.*}" || $expected == "$actual" ) ]] ||
        fail "Unexpected PHP runtime for $candidate (expected $expected)"
}
case "$action" in
    up-legacy|up)
        # Не заменяем проверенный образ только из-за смены каталога проекта.
        # Валидатор разрешает reuse лишь при совпадении выбранного PHP.
        if [[ -z $inventory ]]; then
            dc --progress plain up -d --build "${selected[@]}"
        else
            override=${inventory%%$'\n'*}
            build=()
            for candidate in "${selected[@]}"; do
                if ! grep -Fxq "$candidate" <<<"$inventory"; then
                    build+=("$candidate")
                fi
            done
            if (( ${#build[@]} )); then dc --progress plain build "${build[@]}"; fi
            if [[ -n $override ]]; then
                dc -f - up -d --no-build "${selected[@]}" <<<"$override"
            else
                dc up -d --no-build "${selected[@]}"
            fi
        fi
        for candidate in "${selected[@]}"; do check_running_release "$candidate"; done ;;
    # Явное обновление базы в пределах выбранной линии. Plain вывод сохраняет resolved digest.
    build) dc --progress plain build --pull "${selected[@]}" ;;
    rebuild) dc --progress plain build --pull --no-cache "${selected[@]}" ;;
    down|clean) dc down ;;
    ps|images) dc "$action" ;;
    containers) dc ps -a ;;
    resources) dc ps -a; dc images ;;
    *)
        running=$(dc ps --status running --services)
        start=up
        if [[ $line == 8.1 || $line == 8.2 ]]; then start=up-legacy; fi
        grep -Fxq "$service" <<<"$running" || fail "Run make $start PHP=$line"
        # Логи остаются доступными для диагностики старого контейнера.
        if [[ $action != logs ]]; then check_running_release "$service"; fi
        case "$action" in
            restart) dc restart "$service" ;;
            logs) flock -u 9; dc logs -f "$service" ;;
            shell) dc exec "$service" bash ;;
            php|composer)
                [[ $TOOL_ARGS != *$'\n'* ]] || fail 'Single-line ARGS required'
                read -r -a args <<<"$TOOL_ARGS" || fail 'Invalid arguments'
                dc exec "$service" "$action" "${args[@]}" ;;
            modules) dc exec "$service" php -m ;;
            ini) dc exec "$service" php --ini ;;
            versions)
                # Deployer ищет рецепт даже при запросе версии.
                dc exec -w /opt "$service" bash -ec '
                    php -v
                    composer --version
                    case "$PHP_VERSION" in 8.1.*) ;; *) laravel --version ;; esac
                    symfony version
                    wp --version
                    case "$PHP_VERSION" in
                        8.1.*|8.2.*)
                            echo "Deployer unavailable (requires PHP 8.3+)" ;;
                        *)
                            version=$(dep --version)
                            echo "$version"
                            test "$version" = "Deployer 8.0.5" ;;
                    esac
                ' ;;
            doctor) dc exec -T "$service" php /dev/stdin "$line" <tests/runtime.php ;;
            *) fail 'Unknown action' ;;
        esac ;;
esac
