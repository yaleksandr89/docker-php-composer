#!/usr/bin/env python3
"""Сверяет нормализованную модель Compose и фактическую принадлежность ресурсов."""
from datetime import datetime
import json
import os
import re
import stat
import tempfile
import time
import subprocess
import sys

PROJECT, TARGET, HOST, PORT, ZONE, ACTION, *versions = sys.argv[1:]
ROOT = os.getcwd()
USER = f"{os.getuid()}:{os.getgid()}"
LABEL = "local.php.instance"
OWNER = f"{PROJECT}|{ROOT}|{TARGET}|{USER}"
NETWORK = PROJECT + "_default"
SERVICES = {f"php8{i}": f"8.{i}" for i in range(1, 6)}
RELEASES = dict(zip(SERVICES, ("8.1.34", *versions), strict=True))
PREFIX = "com.docker.compose."
# validate() допускает только home-тома и bind проекта. down и clean идут без -v.
RUNTIME_ACTIONS = {
    "check-env", "config", "build", "rebuild", "up", "up-legacy", "down", "clean",
    "restart", "logs", "shell", "php", "composer", "modules", "ini", "versions",
    "doctor", "ps", "images", "containers", "resources",
}


def require(ok, item):
    if not ok:
        sys.exit(f"Unsafe model or resource collision: {item}. Check config or choose a new project name.")


def validate(model):
    labels = {LABEL: OWNER}
    volumes = {}
    require(model["name"] == PROJECT and set(model["services"]) == set(SERVICES), "project/services")
    require(all(k.startswith("x-") or k in ("name", "services", "volumes", "networks") for k in model), "sections")
    for service, line in SERVICES.items():
        home = "home" + service[-2:]
        volumes[home] = {"name": PROJECT + "_" + home, "labels": labels}
        spec = model["services"][service]
        require(spec.pop("command", None) is None and spec.pop("entrypoint", None) is None and spec.get("init") is True, service)
        # Разрешаем только нужные возможности Compose и выбранный PHP из локального .env.
        fields = "platform user working_dir networks labels init environment extra_hosts volumes build profiles"
        require(spec.keys() <= set(fields.split()) and spec["user"] == USER and spec["labels"] == labels, service)
        require(spec["working_dir"] == "/project" and spec["networks"] == {"default": None}, service)
        require(spec.get("profiles", []) == (["legacy"] if line in ("8.1", "8.2") else []), service)
        require(spec["environment"] == {"TZ": ZONE, "DEBUG_HOST": HOST, "DEBUG_PORT": PORT}
                and spec["extra_hosts"] == ["host.docker.internal=host-gateway"], service)
        require(spec["volumes"] == [
            {"type": "bind", "source": TARGET, "target": "/project", "bind": {"create_host_path": False}},
            {"type": "volume", "source": home, "target": "/home/project", "volume": {}},
        ], service)
        build = spec["build"]
        args = build["args"]
        require(set(build) == {"context", "dockerfile", "labels", "args"} and build["context"] == ROOT
                and build["dockerfile"] == "docker-configs/Dockerfile" and build["labels"] == labels, service)
        # Проверяем не просто формат тега, а его точное соответствие выбору из .env.
        # Для EOL 8.1 разрешён лишь ранее проверенный неизменяемый манифест.
        release = RELEASES[service]
        require(re.fullmatch(re.escape(line) + r"(?:\.(0|[1-9][0-9]*))?", release), service)
        expected_base = (
            "php:8.1.34-cli-bookworm@sha256:f853aa5199f38d517c777e402458578b8d3c7dccf95d181538f7bcfa4cb3e4da"
            if line == "8.1" else f"php:{release}-cli-trixie"
        )
        require(set(args) == {"LINE", "PHP_RELEASE", "BASE", "HOST_UID", "HOST_GID"} and args["LINE"] == line
                and args["PHP_RELEASE"] == release
                and f'{args["HOST_UID"]}:{args["HOST_GID"]}' == USER and spec["platform"] == "linux/amd64"
                and args["BASE"] == expected_base, service)
    require(model["volumes"] == volumes, "volumes")
    require(model["networks"] == {"default": {"name": NETWORK, "labels": labels, "ipam": {}}}, "network")


def docker(*args):
    return subprocess.check_output(["docker", "--context", "default", *args], text=True, timeout=30).strip()


def inventory(kind, fmt, *filters):
    return set(docker(kind, "ls", "--format", fmt, *filters).splitlines())


def inspect(kind, name, fields):
    # Запрашиваем только нужные поля. Окружение контейнеров не читаем.
    prefix = ".Config" if kind in ("image", "container") else ""
    keys = [f'(index {prefix}.Labels "{key}")' for key in (LABEL, PREFIX + "project")]
    template = "\t".join("{{json " + key + "}}" for key in keys + fields)
    values = [json.loads(v) for v in docker(kind, "inspect", "-f", template, name).split("\t")]
    # Старый каталог мог исчезнуть. Проверяем формат пути без доступа к нему.
    parts = (values[0] or "").split("|")
    error = f"{kind} {name} (instance mismatch)"
    require(len(parts) == 4 and values[1] == PROJECT, error)
    project, root, target, user = parts
    require((project, root, user) == (PROJECT, ROOT, USER)
            and re.fullmatch(r"(/(?!\.)[\w.+@ -]+){3,}", target)
            and not target.endswith(" ") and "__SET_" not in target
            and not target.startswith(("/root/", "/etc/", "/proc/", "/sys/", "/dev/", "/run/", "/usr/", "/var/lib/")),
            error)
    return target, *values[2:]


def helper_metadata(name, key):
    volume = json.loads(docker("volume", "inspect", "-f", "{{json .}}", name))
    labels = volume["Labels"] or {}
    require(volume["Name"] == name and volume["Scope"] == "local"
            and volume["Driver"] == "local" and not volume["Options"] and LABEL not in labels
            and labels.get(PREFIX + "volume") == key and labels.get(PREFIX + "project") == PROJECT,
            f"volume {name} (conflicting IDE helper metadata or labels)")
    require(not docker("ps", "-aq", "--filter", "volume=" + name),
            f"volume {name} (IDE helper has a running or stopped consumer)")
    return volume


def verify_helper(name, pending):
    key = name.removeprefix(PROJECT + "_")
    require(re.fullmatch(r"phpstorm_helpers_PS-[0-9]+\.[0-9]+\.[0-9]+", key),
            f"volume {name} (invalid IDE helper name)")
    volume = helper_metadata(name, key)
    if ACTION in RUNTIME_ACTIONS:
        # Исключение из управляемых ресурсов не подтверждает право на удаление.
        return
    error = f"volume {name} (unproven IDE helper for cleanup)"
    require(os.path.commonpath([ROOT, TARGET]) != TARGET and os.stat(ROOT).st_uid == os.getuid(), error)
    # Docker показывает время создания с точностью до секунды. До её окончания
    # возможна неразличимая замена. Проверяем историю после этой границы.
    created = datetime.fromisoformat(volume["CreatedAt"].replace("Z", "+00:00"))
    require(created.tzinfo and created.timestamp() <= time.time(), error)
    path = ".phpstorm-proof-" + key
    proof = json.dumps([OWNER, volume], sort_keys=True).encode()
    try:
        fd = os.open(path, os.O_RDONLY | os.O_NOFOLLOW | os.O_NONBLOCK)
    except FileNotFoundError:
        pass
    else:
        with os.fdopen(fd, "rb") as saved:
            info = os.fstat(fd)
            require(info.st_uid == os.getuid() and info.st_nlink == 1
                    and info.st_mode == stat.S_IFREG | 0o600
                    and saved.read(len(proof) + 1) == proof and time.time() >= created.timestamp() + 1,
                    f"volume {name} (invalid or stale IDE helper receipt)")
        return
    time.sleep(max(0, created.timestamp() + 1 - time.time()))
    events = ["events", "--since", volume["CreatedAt"], "--until", str(int(time.time()) + 1)]
    history = docker(*events, "--filter", "type=volume", "--filter", "volume=" + name,
                     "--format", '{{.Action}} {{index .Actor.Attributes "container"}} {{index .Actor.Attributes "destination"}}')
    require(history.startswith("create ") and history.count("create ") == 1 and "destroy" not in history,
            f"volume {name} (missing or ambiguous IDE helper creation history)")
    proven = False
    for row in history.splitlines():
        if not row.startswith("mount "):
            continue
        _, cid, destination = row.split()
        require(destination == "/opt/.phpstorm_helpers", error)
        attrs = json.loads(docker(*events, "--filter", "type=container", "--filter", "container=" + cid,
                                  "--filter", "event=create", "--format", "{{json .Actor.Attributes}}"))
        files = attrs.get(PREFIX + "project.config_files", "")
        role = attrs.get(PREFIX + "service")
        require(attrs.get(PREFIX + "project") == PROJECT and attrs.get(PREFIX + "oneoff") == "True"
                and files.startswith(ROOT + "/compose.yaml,") and "/tmp/docker_compose/docker-compose.override" in files, error)
        if role == "phpstorm_helpers":
            require(attrs.get("image") == key.replace("helpers_", "helpers:"), error)
        else:
            require(role in SERVICES and attrs.get(LABEL) == OWNER, error)
            proven = True
    require(proven and time.time() >= created.timestamp() + 1
            and helper_metadata(name, key) == volume, error)
    pending[path] = proof


def resources():
    # Имена выявляют объекты без меток, фильтр проекта — старые и переименованные службы.
    scoped = ["--filter", "label=" + PREFIX + "project=" + PROJECT]
    names = {PROJECT + "-" + s + "-1": s for s in SERVICES}
    homes = {PROJECT + "_home" + s[-2:] for s in SERVICES}
    images = {PROJECT + "-" + s + ":latest": s for s in SERVICES}
    pending = {}
    present = {}
    for kind, allowed, fmt in (("container", names, "{{.Names}}"), ("volume", homes, "{{.Name}}"),
                               ("network", {NETWORK}, "{{.Name}}"), ("image", images, "{{.Repository}}:{{.Tag}}")):
        options = ["-a"] if kind == "container" else []
        owned = inventory(kind, fmt, *options, *scoped)
        if kind == "image":
            owned.discard("<none>:<none>")
        existing = inventory(kind, fmt, *options)
        if kind == "volume":
            for name in sorted(v for v in existing if v.startswith(PROJECT + "_phpstorm_helpers_")):
                require(ACTION != "fresh", f"volume {name} (already exists)")
                verify_helper(name, pending)
                owned.discard(name)
                if ACTION == "fixture-volumes":
                    print(name)
        unexpected = owned - set(allowed)
        if unexpected:
            require(False, f"{kind} {min(unexpected)} (unexpected project resource)")
        present[kind] = existing & set(allowed)
        missing = present[kind] - owned
        if missing:
            require(False, f"{kind} {min(missing)} (missing project label)")
        if ACTION == "fresh" and owned:
            require(False, f"{kind} {min(owned)} (already exists)")
    if ACTION == "fixture-volumes":
        users = inventory("container", "{{.Names}}", "-a", "--filter", "volume=" + TARGET)
        require(users <= present["container"], "foreign project mount")
    reuse = []
    volume_labels = {}
    for name in present["image"]:
        recorded, user, platform, role, release = inspect("image", name, [".Config.User", ".Architecture",
            '(index .Config.Labels "com.docker.compose.service")', '(index .Config.Labels "local.php.release")'])
        require(user == "project" and platform == "amd64" and role == images[name], name)
        # Образ прежнего проекта можно использовать лишь для того же выбора PHP.
        # Отсутствие новой метки у старого образа требует сборки, а не переименования меток.
        if recorded != TARGET and release == RELEASES[role]:
            reuse.append(role)
        if ACTION == "fixture-volumes":
            users = inventory("container", "{{.Names}}", "-a", "--filter", "ancestor=" + name)
            require(users <= {PROJECT + "-" + role + "-1"}, f"image {name} (foreign consumer)")
    for name in present["volume"]:
        recorded, driver, opts, key = inspect("volume", name, [".Driver", ".Options", '(index .Labels "com.docker.compose.volume")'])
        require(driver == "local" and not opts and name == f"{PROJECT}_{key}", f"volume {name}")
        if recorded != TARGET:
            volume_labels[key] = {"labels": {LABEL: f"{PROJECT}|{ROOT}|{recorded}|{USER}"}}
        # Даже корректно помеченный том нельзя делить с чужим контейнером.
        users = inventory("container", "{{.Names}}", "-a", "--filter", "volume=" + name)
        require(users <= {PROJECT + "-php" + name[-2:] + "-1"}, f"volume {name} (foreign consumer)")
        if ACTION == "fixture-volumes":
            print(name)
    members = set()
    if present["network"]:
        _, driver, opts, attached, key = inspect("network", NETWORK, [
            ".Driver", ".Options", ".Containers", '(index .Labels "com.docker.compose.network")'])
        require(driver == "bridge" and not opts and key == "default", NETWORK)
        members = set(attached or {})
    for name in present["container"]:
        service = names[name]
        fields = ['(index .Config.Labels "com.docker.compose.service")', ".Id", ".Config.User",
                  ".Config.WorkingDir", ".Config.Image", ".Mounts", ".NetworkSettings.Networks",
                  ".State.Running", ".HostConfig.NetworkMode", ".HostConfig.Privileged",
                  ".HostConfig.PidMode", ".HostConfig.CapAdd", ".HostConfig.PortBindings",
                  ".HostConfig.PublishAllPorts", ".HostConfig.Devices", ".HostConfig.VolumesFrom",
                  ".HostConfig.DeviceRequests", ".HostConfig.GroupAdd"]
        recorded, role, cid, user, cwd, image, mounts, nets, running, network, *unsafe = inspect("container", name, fields)
        require(role == service and user == USER and cwd == "/project" and not any(unsafe), name)
        require(image.removesuffix(":latest") == PROJECT + "-" + service and network == NETWORK, name)
        require(set(nets or {}) <= {NETWORK} and (not running or (cid in members and NETWORK in nets)), name)
        members.discard(cid)
        home = PROJECT + "_home" + service[-2:]
        require(home in present["volume"] and len(mounts) == 2 and {
            (m["Type"], m.get("Name", m["Source"]), m["Destination"], m["RW"]) for m in mounts
        } == {("bind", recorded, "/project", True), ("volume", home, "/home/project", True)}, name)
        if recorded != TARGET and ACTION not in {
            "down", "clean", "check-env", "config", "ps", "images", "containers", "resources",
            "logs", "build", "rebuild",
        }:
            sys.exit(f"{name}: HOST_PROJECT_PATH changed. Run make down, then make up.")
    require(not members, "foreign network members")
    if ACTION in ("up", "up-legacy"):
        # Compose сравнивает хеш тома с учётом меток и иначе предлагает его пересоздать.
        print(json.dumps({"volumes": volume_labels}) if volume_labels else "")
        for service in reuse:
            print(service)
    # Под блокировкой экземпляра публикуем только полностью проверенные записи.
    # link не заменяет файл или ссылку, появившиеся за время проверки.
    for path, proof in pending.items():
        with tempfile.NamedTemporaryFile(dir=ROOT, prefix=".phpstorm-proof-") as saved:
            saved.write(proof)
            saved.flush()
            os.fsync(saved.fileno())
            os.link(saved.name, path)


try:
    validate(json.load(sys.stdin))
    resources()
except (OSError, KeyError, ValueError, TypeError, subprocess.SubprocessError) as error:
    sys.exit("Cannot prove Compose ownership: " + type(error).__name__)
