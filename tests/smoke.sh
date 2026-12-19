#!/bin/bash
# Проверяем реальные образы в одноразовых копиях, включая пересоздание и сеанс DBGp.
set -euo pipefail
unset PHP SELECTOR MAKEFLAGS MFLAGS MAKEOVERRIDES
init_docker_scope() {
    # Сверяем локальный контекст, затем запускаем клиентов с отдельным анонимным конфигом.
    local endpoint
    endpoint=$(timeout 10 env -i PATH="$PATH" HOME="$HOME" docker context inspect default --format '{{.Endpoints.docker.Host}}')
    [[ $endpoint == unix:///var/run/docker.sock && -S /var/run/docker.sock &&
        $(stat -Lc %u /var/run/docker.sock) == 0 ]] || {
        echo 'Expected default local Docker socket' >&2
        return 1
    }
    docker_config="$tmp/docker-config"
    mkdir -m 700 "$docker_config"
    printf '%s\n' '{"auths":{"https://index.docker.io/v1/":{}}}' >"$docker_config/config.json"
}
docker_local() {
    timeout -k 5 90 env -i PATH="$PATH" HOME="$HOME" DOCKER_CONFIG="$docker_config" docker --context default "$@"
}
dc() {
    local profile_args=()
    if [[ ${profiles-all} == all ]]; then profile_args=(--profile '*'); fi
    docker_local compose --project-directory "$PWD" "${profile_args[@]}" -p "$project" --env-file "$PWD/.env" -f "$PWD/compose.yaml" "$@"
}
run() {
    dc exec -T "$service" "$@"
}
init_suite() {
    root=$PWD
    tmp=$(mktemp -d /tmp/phpkit_XXXXXXXXXXXX)
    prefix=${tmp##*/}
    prefix=${prefix,,}
    owned=()
    foreign=
    listener=
    listener_id=
    trap cleanup EXIT
    trap 'exit 130' INT TERM
    init_docker_scope
}
select_copy() {
    cd "$tmp/$1"
    fixture="$PWD/project fixture"
    project="${prefix}_$1"
    owner="$project|$PWD|$fixture|$(id -u):$(id -g)"
}
prepare() {
    cd "$root"
    mkdir "$tmp/$1"
    cp --parents Makefile .dockerignore compose.yaml scripts/{toolkit.sh,validate-compose.py} \
        tools/deployer/composer.{json,lock} \
        docker-configs/{Dockerfile,install-{extensions,tools}.sh,php/99-{development,jit,xdebug}.ini,tools/laravel/8.2/composer.{json,lock}} tests/runtime.php "$tmp/$1"
    select_copy "$1"
    mkdir "$fixture"
    cp "$root"/tests/{debug-target.php,dbgp-listener.php,fixtures/composer.json} "$fixture"
    printf '%s\n' "HOST_PROJECT_PATH=$fixture" "TOOLKIT_PATH=$PWD" "HOST_UID=$(id -u)" "HOST_GID=$(id -g)" "COMPOSE_PROJECT_NAME=$project" >.env
    [[ $(stat -c %u:%g "$fixture") == "$(id -u):$(id -g)" ]]
    DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fresh
    echo "Fixture $project"
    owned+=("$1")
}
remove_images() {
    local service tag image
    for service in php81 php82 php83 php84 php85; do
        tag="$project-$service:latest"
        image=$(docker_local image ls -q "$tag")
        if [[ -n $image ]]; then
            [[ $(docker_local image inspect --format '{{index .Config.Labels "local.php.instance"}}' "$tag") == "$owner" ]]
            docker_local image rm "$tag"
        fi
    done
}
cleanup_copy() {
    select_copy "$1"
    cleanup_resources
}
cleanup_resources() {
    local volumes volume
    DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fixture-volumes >/dev/null
    make -f Makefile down
    remove_images
    volumes=$(DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fixture-volumes)
    if [[ ${DELETE_TEST_VOLUMES:-} == yes && -n $volumes ]]; then
        while read -r volume; do
            docker_local volume rm "$volume"
        done <<<"$volumes"
    fi
    if [[ ${DELETE_TEST_VOLUMES:-} != yes && -n $volumes ]]; then
        # Метки томов включают канонические пути. Оставляем копию и исходники на месте.
        touch "$tmp/retain"
        printf 'Retained toolkit %s\nRetained fixture %s\nOwned volumes\n%s\n' "$PWD" "$fixture" "$volumes"
    else
        DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fresh
        echo "Inventory empty $project"
    fi
    rmdir "/tmp/php-composer-$project.lock"
}
cleanup() {
    local result=$? failed=0
    trap - EXIT
    set +e
    if [[ -n $listener ]] && ! remove_listener; then
        echo "Cannot prove or remove listener $listener; preserving fixture" >&2
        failed=1
    fi
    if [[ -n ${foreign:-} ]]; then
        docker_local network rm "$foreign" || failed=1
    fi
    for copy in "${owned[@]}"; do
        (set -e; cleanup_copy "$copy")
        if (( $? != 0 )); then failed=1; fi
    done
    cd "$root"
    if (( failed )); then
        echo "Cleanup failed: $tmp" >&2
        if (( !result )); then result=1; fi
    elif [[ ! -e $tmp/retain ]]; then
        rm -r -- "$tmp" || { if (( !result )); then result=1; fi; }
    fi
    exit "$result"
}
start_listener() {
    # Проверяем основную службу до создания одноразового контейнера.
    make --no-print-directory check-env
    local peer name existing
    peer=$(docker_local inspect -f '{{range .NetworkSettings.Networks}}{{.IPAddress}}{{end}}' "$(dc ps -q "$service")")
    listener_token=$(python3 -I -c 'import secrets; print(secrets.token_hex(8))')
    name="$project-listener-$listener_token"
    existing=$(docker_local container ls -aq --filter "name=^/${name}$")
    [[ -z $existing ]]
    listener_identity="$owner|$project|$service|$listener_token"
    listener=$name
    rm -f "$fixture/ready" "$fixture/trigger"
    # Отдельный контейнер удаляем по проверенному ID, включая прерывание клиента.
    listener_id=$(dc run -d --no-deps -T --name "$listener" \
        --label "local.php.test.listener=$listener_token" "$service" php dbgp-listener.php "$peer")
}
find_listener() {
    docker_local container ls -q --no-trunc -a --filter "name=^/${listener}$"
}
prove_listener() {
    local id=$1 identity
    [[ $id =~ ^[0-9a-f]{64}$ && ( -z $listener_id || $id == "$listener_id" ) ]] || return 1
    identity=$(docker_local container inspect -f '{{index .Config.Labels "local.php.instance"}}|{{index .Config.Labels "com.docker.compose.project"}}|{{index .Config.Labels "com.docker.compose.service"}}|{{index .Config.Labels "local.php.test.listener"}}' "$id") || return 1
    [[ $identity == "$listener_identity" ]]
}
remove_listener() {
    local id
    id=$(find_listener) || return 1
    if [[ -n $id ]]; then
        prove_listener "$id" || return 1
        docker_local container rm -f "$id" >&2 || return 1
        echo "Listener removed $listener $id" >&2
    elif [[ -z $listener_id ]]; then
        return 1
    fi
    listener=
    listener_id=
}
debug_session() {
    start_listener
    prove_listener "$listener_id"
    for ((i=0;i<100;i++)); do
        [[ ! -f $fixture/ready ]] || break
        sleep 0.1
    done
    [[ -f $fixture/ready ]]
    [[ $(run env DEBUG_HOST="$listener" php debug-target.php) == 42 ]]
    sleep 0.3
    touch "$fixture/trigger"
    [[ $(run env DEBUG_HOST="$listener" XDEBUG_TRIGGER=1 php debug-target.php) == 42 ]]
    local status
    status=$(docker_local wait "$listener_id")
    docker_local logs "$listener_id"
    [[ $status == 0 ]] || return "$status"
    remove_listener
    if [[ ${HOST_CALLBACK:-} == yes ]]; then
        gateway=$(run getent hosts host.docker.internal | awk 'NR==1 {print $1}')
        timeout -k 5 25 env -i PATH="$PATH" HOME="$HOME" DOCKER_CONFIG="$docker_config" python3 -I - "$gateway" "$(dc ps -q "$service")" <<'PYTHON'
import ipaddress
import socket
import subprocess
import sys

gateway, container = sys.argv[1:]
assert ipaddress.IPv4Address(gateway).is_private
with socket.socket() as server:
    server.bind((gateway, 0))
    server.listen(1)
    server.settimeout(8)
    port = server.getsockname()[1]
    command = ["docker", "--context", "default", "exec", "-e", f"DEBUG_PORT={port}", container, "php", "debug-target.php"]
    assert subprocess.check_output(command, timeout=5).strip() == b"42"
    server.settimeout(0.5)
    try:
        server.accept()
        raise RuntimeError("Untriggered connection")
    except TimeoutError:
        pass
    server.settimeout(8)
    with subprocess.Popen(command[:4] + ["-e", "XDEBUG_TRIGGER=1"] + command[4:], stdout=subprocess.PIPE) as target:
        conn, peer = server.accept()
        with conn:
            expected = subprocess.check_output(["docker", "--context", "default", "inspect", "-f", "{{range .NetworkSettings.Networks}}{{.IPAddress}}{{end}}", container], text=True).strip()
            assert peer[0] == expected
            subprocess.run(["docker", "--context", "default", "exec", "-i", container, "php", "dbgp-listener.php", "stdio"],
                           stdin=conn, stdout=conn, timeout=8, check=True)
        assert target.communicate(timeout=5)[0].strip() == b"42" and target.returncode == 0
print("Host gateway DBGp OK")
PYTHON
    fi
}

# Отдельный контейнер без сети и без тома home. Только локальные рецепты фикстуры.
deployer_smoke() {
    local image expected
    expected='Deployer unavailable (requires PHP 8.3+)'
    if [[ $line != 8.1 && $line != 8.2 ]]; then
        expected='Deployer 8.0.5'
    fi
    cat >"$fixture/deploy.php" <<'PHP'
<?php
namespace Deployer;
file_put_contents('/project/recipe-loaded', PHP_BINARY);
localhost();
task('probe', function () {
    writeln('PHP_LOCAL_OK');
});
PHP
    make doctor PHP="$line" | tee doctor-output
    make versions PHP="$line" | tee versions-output
    grep -Fx "$expected" doctor-output
    grep -Fx "$expected" versions-output
    [[ ! -e "$fixture/recipe-loaded" ]]
    if [[ $line == 8.1 || $line == 8.2 ]]; then
        rm "$fixture/deploy.php"
        return
    fi
    cat >"$fixture/probe.yaml" <<'YAML'
hosts:
  fixture:
    local: true
tasks:
  probe:
    - run_locally: echo YAML_LOCAL_OK > /project/yaml-result
YAML
    printf 'tasks: [\n' >"$fixture/invalid.yaml"
    make check-env
    image=$(docker_local image inspect --format '{{.Id}}' "$project-$service:latest")
    docker_local run --rm --pull never --network none --user "$(id -u):$(id -g)" \
        --label "local.php.instance=$owner" --mount "type=bind,src=$fixture,dst=/project" \
        -e DO_NOT_TRACK=true -e DO_NOT_SHOW_BANNER=true "$image" bash -euo pipefail -c '
        tool=/opt/tools/deployer
        cd "$tool"
        sha256sum composer.json composer.lock
        composer --no-plugins --no-scripts check-platform-reqs --no-dev
        jq -e -s "def graph: [.packages[] | [.name, .version, .source.reference]] | sort; (.[0]|graph) == (.[1]|graph)" \
            composer.lock vendor/composer/installed.json
        unsafe=$(find . \( ! -uid 0 -o ! -gid 0 -o -writable \) -print)
        test -z "$unsafe"
        test "$(stat -c %u:%g /usr/local/bin/dep)" = 0:0
        if touch .write-probe 2>/dev/null; then exit 1; fi
        test ! -e .write-probe
        dep --help >/dev/null
        cd /project
        dep --no-ansi probe | grep -F PHP_LOCAL_OK
        test "$(cat recipe-loaded)" = /usr/local/bin/php
        dep --no-ansi -f probe.yaml probe
        test "$(cat yaml-result)" = YAML_LOCAL_OK
        test "$(stat -c %u:%g yaml-result)" = "$(id -u):$(id -g)"
        if dep -f invalid.yaml probe > /tmp/invalid 2>&1; then exit 1; fi
        grep -F ParseException /tmp/invalid
    ' | tee dep-output
    (cd tools/deployer && sha256sum composer.json composer.lock) | while read -r entry; do
        grep -Fx "$entry" dep-output
    done
    rm "$fixture"/{deploy.php,probe.yaml,invalid.yaml,recipe-loaded,yaml-result}
}

[[ ${BASH_SOURCE[0]} == "$0" ]] || return 0
init_suite
prepare smoke
if make php PHP=8.3 >inactive 2>&1; then
    exit 1
fi
grep -q "Run make up PHP=8.3" inactive
if make clean >refusal 2>&1; then
    exit 1
fi
grep -q "Require CONFIRM=project" refusal
refresh_selected=yes
if (( !$# )); then
    timeout 1800 make build
    timeout 2400 make up
    make doctor
    make php ARGS='-v'
    [[ $(dc ps --services --status running | sort) == $'php83\nphp84\nphp85' ]]
    make down
    set -- 8.3 8.4 8.5
    refresh_selected=no
fi
for line in "$@"; do
    service=php${line/./}
    start=up
    case "$line" in 8.1|8.2) start=up-legacy ;; esac
    # Явно запрашиваем свежую базу; EOL 8.1 остаётся закреплённой.
    if [[ $line != 8.1 && $refresh_selected == yes ]]; then
        timeout 1200 make build PHP="$line"
        [[ -z $(dc ps -aq) ]]
    fi
    timeout 1200 make "$start" PHP="$line"
    [[ $(dc ps --services --status running) == "$service" ]]

    [[ $(docker_local inspect --format '{{.Config.User}} {{len .Mounts}} {{len .NetworkSettings.Ports}} {{.HostConfig.Privileged}}' "$(dc ps -q "$service")") == "$(id -u):$(id -g) 2 0 false" ]]
    # Проверяем фактический стабильный patch выбранной линии, а не строку moving-тега.
    patch=$(run php -r 'echo PHP_VERSION;' 2>stderr)
    [[ $patch =~ ^8\.[1-5]\.[0-9]+$ && ${patch%.*} == "$line" && ! -s stderr ]]
    if [[ $line == 8.1 ]]; then
        [[ $patch == 8.1.34 ]]
        [[ $(run sh -ec '. /etc/os-release; echo "$ID:$VERSION_CODENAME"') == debian:bookworm ]]
    else
        [[ $(run sh -ec '. /etc/os-release; echo "$ID:$VERSION_CODENAME"') == debian:trixie ]]
    fi
    [[ $(run uname -m) == x86_64 ]]
    echo "Resolved PHP $patch"
    image_id=$(docker_local image inspect --format '{{.Id}}' "$project-$service:latest")
    [[ $(docker_local container inspect --format '{{.Image}}' "$(dc ps -q "$service")") == "$image_id" ]]
    echo "Toolkit image ID $image_id"
    [[ $(run php -d max_execution_time=17 -r 'echo ini_get("max_execution_time");') == 17 ]]
    if [[ $line == 8.5 ]]; then
        [[ $(run php -n -r 'echo (int)function_exists("opcache_get_status"), (int)extension_loaded("xdebug");') == 10 ]]
    fi
    deployer_smoke
    make php PHP="$line" 'ARGS=-v $(shell touch injected)' >/dev/null
    [[ ! -e injected && ! -e "$fixture/injected" ]]
    make php PHP="$line" ARGS=-v
    make modules PHP="$line"
    make ini PHP="$line"
    run bash -euo pipefail -c '
        test "$(id -u):$(id -g)" = "$1"
        getent hosts host.docker.internal
        for cmd in bash git ssh rsync zip unzip curl jq tar gzip bzip2 xz; do
            command -v "$cmd"
        done
        command -v 7zz || command -v 7z
        test -s /etc/ssl/certs/ca-certificates.crt
        composer --version | grep -F 2.11.4
        if [[ $2 != 8.1 ]]; then
            composer --no-plugins -d /opt/laravel check-platform-reqs
            laravel --version | grep -F 5.33.0
        fi
        symfony version | grep -F 5.23.0
        wp --version | grep -F 3.0.1
        test ! -e "$COMPOSER_CACHE_DIR/probe"
        echo "$2" >"$COMPOSER_CACHE_DIR/probe"
        echo "$2" >"$COMPOSER_HOME/probe"
        echo "$2" >"$2.txt"
        zip -q /tmp/cli.zip "$2.txt"
        unzip -p /tmp/cli.zip | cmp - "$2.txt"
    ' _ "$(id -u):$(id -g)" "$line"
    run php -r '
        $zip = new ZipArchive;
        if ($zip->open("/tmp/php.zip", ZipArchive::CREATE) !== true ||
            !$zip->addFromString("sample", "test") || !$zip->close() ||
            $zip->open("/tmp/php.zip") !== true || !$zip->extractTo("/tmp") ||
            file_get_contents("/tmp/sample") !== "test") exit(1);
    '
    if [[ $line != 8.1 ]]; then
        run composer --no-plugins -d /opt/laravel audit --locked
        if [[ $line != 8.2 ]]; then
            run composer --no-plugins --no-scripts -d /opt/tools/deployer audit --locked --abandoned=fail
        fi
        echo "Audit $line OK"
    fi
    make composer PHP="$line" ARGS='validate --strict'
    make composer PHP="$line" ARGS='install --no-interaction --no-scripts --no-plugins'
    debug_session
    # Для 8.4 проверяем локальный точный patch на реально опубликованной версии.
    # Другой запрос из .env не должен незаметно исполняться в старом контейнере.
    if [[ $line == 8.4 ]]; then
        cid=$(dc ps -q "$service")
        printf 'PHP84_VERSION=%s\n' "$patch" >>.env
        if make php PHP=8.4 ARGS=-v >refusal 2>&1; then exit 1; fi
        grep -F 'PHP selection changed' refusal
        [[ $(dc ps -q "$service") == "$cid" ]]
    fi
    make down
    [[ -z $(dc ps -aq) ]]
    printf '\nLABEL test.rebuild="%s"\n' "$line" >>docker-configs/Dockerfile
    timeout 1200 make "$start" PHP="$line"
    cid=$(dc ps -q "$service")
    [[ $(docker_local inspect --format '{{index .Config.Labels "test.rebuild"}}' "$cid") == "$line" ]]
    recreated_image=$(docker_local image inspect --format '{{.Id}}' "$project-$service:latest")
    [[ $recreated_image != "$image_id" ]]
    [[ $(docker_local container inspect --format '{{.Image}}' "$cid") == "$recreated_image" ]]
    echo "Recreated toolkit image ID $recreated_image"
    if [[ $line == 8.4 ]]; then
        [[ $(run php -r 'echo PHP_VERSION;') == "$patch" ]]
        [[ $(docker_local inspect --format '{{index .Config.Labels "local.php.release"}}' "$(dc ps -q "$service")") == "$patch" ]]
        echo "Exact PHP $patch OK"
    fi
    run bash -ec 'test "$(cat "$COMPOSER_CACHE_DIR/probe")" = "$1" && test "$(cat "$COMPOSER_HOME/probe")" = "$1" && test "$(cat "$1.txt")" = "$1"' _ "$line"
    [[ -z $(find "$fixture" \( ! -uid "$(id -u)" -o ! -gid "$(id -g)" \) -print) ]]
    make doctor PHP="$line"
    make clean CONFIRM=project
    echo "$line smoke OK"
done
