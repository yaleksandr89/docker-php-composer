#!/bin/bash
# Проверяем обнаружение из двух каталогов и отказ при неизвестных ресурсах, без эмуляции IDE.
set -euo pipefail
source tests/smoke.sh
root=$PWD
tmp=$(mktemp -d)
trap 'rm -r -- "$tmp"' EXIT
init_docker_scope
bash scripts/ide-fixture.sh prepare | tee "$tmp/prepare"
kit=$(sed -n 's/^Toolkit: //p' "$tmp/prepare")
project=$(sed -n 's/^Name: //p' "$tmp/prepare")
[[ $kit =~ ^/tmp/(phpstorm_[a-zA-Z0-9]{12})/(ide_phpstorm_[a-z0-9]{12})$ ]]
id=${BASH_REMATCH[1]}
[[ $project == "ide_${id,,}" && ${kit##*/} == "$project" ]]
fixture="${kit%/*}/project fixture"
# При отказе удаляем только тестовые объекты с одноразовой меткой.
consumer=
volume=
remove_consumer() {
    [[ $(docker_local inspect -f '{{index .Config.Labels "local.test"}}' "$consumer") == "$token" ]]
    docker_local rm "$consumer"
    consumer=
}
remove_volume() {
    [[ $(docker_local volume inspect -f '{{index .Labels "local.test"}}' "$volume") == "$token" ]]
    docker_local volume rm "$volume"
    volume=
}
finish() {
    local rc=$?
    trap - EXIT
    if [[ -n $consumer ]]; then remove_consumer; fi
    if [[ -n $volume ]]; then remove_volume; fi
    cd "$root"
    bash scripts/ide-fixture.sh cleanup "$id"
    [[ ! -e $kit ]]
    rm -r -- "$tmp"
    if (( rc == 0 )); then echo 'IDE CLI checks OK'; fi
    exit "$rc"
}
trap finish EXIT
cd "$kit"
service=php85
cid=$(dc ps -q "$service")
[[ $cid =~ ^[0-9a-f]{64}$ ]]
make config >"$tmp/model"
# Подставной env приложения должен быть проигнорирован при явном -f.
printf '%s\n' "COMPOSE_PROJECT_NAME=decoy_$project" COMPOSE_FILE=missing.yml HOST_PROJECT_PATH=/ \
    HOST_UID=0 HOST_GID=0 TZ=Europe/London >"$fixture/.env"
native() {
    docker_local compose -f "$kit/docker-compose.yml" "$@"
}
for dir in "$kit" "$fixture"; do
    cd "$dir"
    [[ $(native config --services | sort) == $'php83\nphp84\nphp85' ]]
    native --profile '*' config --format json >"$tmp/direct"
    python3 -I -c 'import json,sys; assert json.load(open(sys.argv[1])) == json.load(open(sys.argv[2]))' "$tmp/direct" "$tmp/model"
    [[ $(native ps -q php85) == "$cid" ]]
    native up -d php85
    [[ $(native exec -T php85 php /project/debug-target.php) == 42 ]]
    [[ $(native ps -q php85) == "$cid" ]]
    echo "$dir same model, $cid, result 42"
done
cd "$kit"
make check-env doctor
run bash -ec 'echo persisted >"$COMPOSER_HOME/ide-check"'
make restart
[[ $(dc ps -q php85) == "$cid" ]]
make down
make up PHP=8.5
make check-env
[[ $(run cat /home/project/.composer/ide-check) == persisted ]]
cid=$(dc ps -q php85)
[[ -n $cid ]]
deny() {
    local expected=$1
    shift
    if "$@" >"$tmp/refusal" 2>&1; then
        echo 'Unexpected success' >&2
        exit 1
    fi
    grep -F "$expected" "$tmp/refusal" || { cat "$tmp/refusal" >&2; exit 1; }
}
# Собственный остановленный потребитель не должен давать права на общий том.
token=$(python3 -I -c 'import secrets; print(secrets.token_hex(16))')
# Воспроизводим монтирование одноразовой службой. Скрываем события только
# от проверяемого клиента, без вытеснения истории на общем демоне.
owner="$project|$kit|$fixture|$(id -u):$(id -g)"
key=phpstorm_helpers_PS-0.0.1
candidate=${project}_$key
proof=.phpstorm-proof-$key
create_helper() {
    local existing
    existing=$(docker_local volume ls -q --filter "name=^$candidate$")
    [[ -z $existing ]]
    volume=$candidate
    docker_local volume create --label "local.test=$token" --label "com.docker.compose.project=$project" \
        --label "com.docker.compose.volume=$key" "$volume"
    [[ $(docker_local volume inspect -f '{{index .Labels "local.test"}}' "$volume") == "$token" ]]
}
create_helper
mkdir "$tmp/empty-history"
cat >"$tmp/empty-history/docker" <<'SH'
#!/bin/bash
if [[ $1 == --context && $2 == default && $3 == events ]]; then exit 0; fi
exec "$(dirname "$0")/engine" "$@"
SH
ln -s "$(command -v docker)" "$tmp/empty-history/engine"
chmod 700 "$tmp/empty-history/docker"
hidden="$tmp/empty-history:$PATH"
candidates() {
    DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fixture-volumes >"$tmp/candidates"
}
metadata=$(docker_local volume inspect "$volume")
[[ ! -e $proof && ! -L $proof ]]
PATH="$hidden" deny "volume $volume" candidates
[[ ! -s $tmp/candidates ]]
PATH="$hidden" make check-env ps versions doctor
PATH="$hidden" make down
[[ -z $(dc ps -aq) && $(docker_local volume inspect "$volume") == "$metadata" ]]
PATH="$hidden" make up PHP=8.5
cid=$(dc ps -q php85)
[[ -n $cid && $(docker_local volume inspect "$volume") == "$metadata" ]]
[[ ! -e $proof && $(dc ps -q php85) == "$cid" ]]
docker_local run --rm --pull never --network none --user "$(id -u):$(id -g)" \
    --label "local.php.instance=$owner" --label "com.docker.compose.project=$project" \
    --label com.docker.compose.oneoff=True --label com.docker.compose.service=php85 \
    --label "com.docker.compose.project.config_files=$kit/docker-compose.yml,/tmp/docker_compose/docker-compose.override.test.yml" \
    --mount "type=volume,source=$volume,target=/opt/.phpstorm_helpers" "$project-php85" true
make check-env
[[ ! -e $proof && ! -L $proof ]]
candidates
grep -Fx "$volume" "$tmp/candidates"
[[ $(stat -c %u:%a "$proof") == "$(id -u):600" ]]
mv "$proof" "$tmp/saved"
ln -s "$tmp/saved" "$proof"
deny 'Cannot prove' candidates
unlink "$proof"
mv "$tmp/saved" "$proof"
consumer=$(docker_local create --network none --label "com.docker.compose.project=consumer_$token" --label "local.test=$token" --user "$(id -u):$(id -g)" \
    --mount "type=volume,source=$volume,target=/extra" "$project-php85" true)
deny "volume $volume" make down
deny "volume $volume" bash "$root/scripts/ide-fixture.sh" cleanup "$id"
[[ $(dc ps -q php85) == "$cid" ]]
remove_consumer
PATH="$hidden" candidates
grep -Fx "$volume" "$tmp/candidates"
PATH="$hidden" make check-env
PATH="$hidden" make down
[[ -z $(dc ps -aq) ]]
remove_volume
create_helper
deny "volume $volume" candidates
deny "volume $volume" bash "$root/scripts/ide-fixture.sh" cleanup "$id"
[[ -d $kit && -f $proof ]]
remove_volume
make up PHP=8.5
cid=$(dc ps -q php85)
[[ -n $cid ]]
echo 'Helper history, consumer and replacement checks OK'
consumer=$(docker_local create --network none --label "com.docker.compose.project=consumer_$token" --user "$(id -u):$(id -g)" --label "local.test=$token" \
    --mount "type=volume,source=${project}_home85,target=/home/project" "$project-php85" true)
deny 'foreign consumer' make down
deny 'foreign consumer' bash "$root/scripts/ide-fixture.sh" cleanup "$id"
[[ $(dc ps -q php85) == "$cid" ]]
remove_consumer
# Дополнительная точка монтирования запрещена и при прежних метках.
cp docker-compose.yml "$tmp/original"
sed -i '/home85:\/home\/project/a\      - home84:/extra' docker-compose.yml
deny 'Unsafe model' make down
cp "$tmp/original" docker-compose.yml
[[ $(dc ps -q php85) == "$cid" ]]
make down
remove_tag="$project-php85:latest"
make check-env
remove_images
home=${project}_home85
[[ $(docker_local volume inspect -f '{{index .Labels "local.php.instance"}}' "$home") == "$owner" ]]
docker_local volume rm "$home"
DEFAULT_SELECTION=undefined bash scripts/toolkit.sh fresh
# Это подделка без доказательства принадлежности, а не эталон метаданных JetBrains.
candidate=${project}_phpstorm_helpers_synthetic
existing=$(docker_local volume ls -q --filter "name=^$candidate$")
[[ -z $existing ]]
volume=$candidate
docker_local volume create --label "local.test=$token" --label "com.docker.compose.project=$project" "$volume"
deny "volume $volume" make up PHP=8.5
deny "volume $volume" bash "$root/scripts/ide-fixture.sh" cleanup "$id"
[[ -z $(dc ps -aq) && -z $(docker_local image ls -q "$remove_tag") ]]
remove_volume
