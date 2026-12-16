#!/bin/bash
# Два экземпляра одновременно работают с различными проектами на одном демоне.
set -euo pipefail
source tests/smoke.sh
init_suite
service=php85

snapshot() {
    make --no-print-directory check-env >/dev/null
    local id
    id=$(dc ps -q "$service")
    docker_local inspect -f '{{.Id}} {{.State.Running}} {{.State.StartedAt}} {{.Config.User}} {{range .Mounts}}{{.Destination}}={{.Source}} {{end}}{{range .NetworkSettings.Networks}}{{.NetworkID}}{{end}}' "$id"
    docker_local volume inspect -f '{{.Name}} {{.CreatedAt}}' "${project}_home85"
    docker_local image inspect -f '{{.Id}}' "$project-$service"
    run bash -ec 'for dir in /project "$COMPOSER_HOME" "$COMPOSER_CACHE_DIR"; do
        test "$(cat "$dir/$1")" = "$1"
        test ! -e "$dir/$2"
        test "$(stat -c %u:%g "$dir/$1")" = "$(id -u):$(id -g)"
    done' _ "$1" "$2"
    [[ $(cat "$fixture/$1") == "$1" && $(stat -c %u:%g "$fixture/$1") == "$(id -u):$(id -g)" ]]
    echo "$1 sentinels OK"
}
check_b() {
    select_copy b
    snapshot b a >"$tmp/current"
    cmp "$tmp/before" "$tmp/current"
    echo "$1 B unchanged"
    cat "$tmp/current"
    select_copy a
}
deny() {
    local rc=0
    timeout 45 make "$@" >"$tmp/rejection" 2>&1 || rc=$?
    [[ $rc == 2 ]] && grep -q 'resource collision' "$tmp/rejection" || { cat "$tmp/rejection"; exit 1; }
    echo "Collision refused $* rc=$rc"
}
collide() {
    # У третьей копии собственный путь. Подставляем только имя A.
    select_copy other
    sed -i "s/^COMPOSE_PROJECT_NAME=.*/COMPOSE_PROJECT_NAME=${prefix}_a/" .env
    deny up PHP=8.5
    deny build
    deny restart
    deny down
    deny clean CONFIRM=project
    deny php ARGS=-v
    sed -i "s/^COMPOSE_PROJECT_NAME=.*/COMPOSE_PROJECT_NAME=$project/" .env
    select_copy a
}

for copy in a b; do
    prepare "$copy"
    # Значения приложения не должны менять модель набора.
    printf '%s\n' "COMPOSE_PROJECT_NAME=decoy_$project" COMPOSE_FILE=missing.yml HOST_UID=0 HOST_GID=0 HOST_PROJECT_PATH=/ TZ=Europe/London >"$fixture/.env"
    timeout 1200 make up PHP=8.5
    make --no-print-directory check-env >/dev/null
    run bash -ec 'for dir in /project "$COMPOSER_HOME" "$COMPOSER_CACHE_DIR"; do
        test ! -e "$dir/a" && test ! -e "$dir/b"
        echo "$1" >"$dir/$1"
    done' _ "$copy"
done
prepare other
select_copy a
snapshot a b >"$tmp/first"
network_a=$(docker_local network inspect -f '{{.Id}}' "${project}_default")
volume_a=$(docker_local volume inspect -f '{{.Name}} {{.CreatedAt}}' "${project}_home85")
debug_session
select_copy b
snapshot b a >"$tmp/before"
[[ $(docker_local network inspect -f '{{.Id}}' "${project}_default") != "$network_a" ]]
[[ $(docker_local volume inspect -f '{{.Name}}' "${project}_home85") != "${prefix}_a_home85" ]]
cat "$tmp/first" "$tmp/before"
debug_session

# Подставляем только синтетические настройки другой уже работающей фикстуры.
select_copy a
COMPOSE_FILE="$tmp/b/docker-compose.yml" COMPOSE_ENV_FILES="$tmp/b/.env" \
    COMPOSE_PROJECT_NAME="${prefix}_b" COMPOSE_STATUS_STDOUT=true \
    HOST_PROJECT_PATH="$tmp/b/project fixture" DOCKER_CONFIG="$tmp/nonexistent" \
    run bash -ec 'test "$(cat /project/a)" = a; test ! -e /project/b; echo checked > /project/override-probe'
[[ $(cat "$fixture/override-probe") == checked && ! -e "$tmp/b/project fixture/override-probe" ]]
check_b ambient-overrides
collide
snapshot a b >"$tmp/after"
cmp "$tmp/first" "$tmp/after"
check_b running-collision
make restart
snapshot a b >"$tmp/restarted"
cat "$tmp/restarted"
[[ $(awk 'NR==1 {print $1}' "$tmp/first") == $(awk 'NR==1 {print $1}' "$tmp/restarted") ]]
[[ $(awk 'NR==1 {print $3}' "$tmp/first") != $(awk 'NR==1 {print $3}' "$tmp/restarted") ]]
check_b restart
make down
[[ -z $(dc ps -aq) ]]
check_b down
remove_images
collide
[[ -z $(dc ps -aq) && $(docker_local volume inspect -f '{{.Name}} {{.CreatedAt}}' "${project}_home85") == "$volume_a" ]]
check_b volume-collision
timeout 1200 make up PHP=8.5
snapshot a b >"$tmp/recreated"
cat "$tmp/recreated"
[[ $(awk 'NR==1 {print $1}' "$tmp/first") != $(awk 'NR==1 {print $1}' "$tmp/recreated") ]]
[[ $(docker_local volume inspect -f '{{.Name}} {{.CreatedAt}}' "${project}_home85") == "$volume_a" ]]
check_b recreate
make clean CONFIRM=project
[[ -z $(dc ps -aq) ]]
check_b clean

# Коллизия без меток проверяется даже без разрешения на удаление томов.
select_copy other
DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fresh
foreign=$(docker_local network create "${project}_default")
deny up PHP=8.5
[[ $(docker_local network inspect -f '{{.Id}}' "${project}_default") == "$foreign" ]]
docker_local network rm "$foreign"
foreign=
check_b unlabeled
echo 'Isolation OK'
