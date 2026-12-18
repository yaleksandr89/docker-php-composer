# Crear un proyecto

<!-- skeleton-only:start -->
> [!IMPORTANT]
> Guarde esta guía fuera de la nueva copia o ábrala en el repositorio original. La inicialización reemplaza la guía local.

Elija una forma de creación y un modo de inicialización. Deténgase ante cualquier error y compruebe la URL remota antes del push. Si utiliza otra rama predeterminada, coordine el nombre en GitHub, `Git` y `--branch`: el inicializador no renombra ramas.

## Local-first

> [!NOTE]
> Local-first es preferible porque permite comprobar y adaptar el proyecto antes de crear el repositorio remoto; su historial empieza con su propio commit firmado.

Descargue el [ZIP de master](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip) y extráigalo en un directorio nuevo `my-project`. No use Fork: el proyecto necesita historial independiente.

Ejecute los comandos desde el directorio padre. El inicializador funciona sin `.git`, pero preparar los archivos originales en el índice permite comparar cambios. No ejecute estos comandos dentro de la plantilla original.

```bash
# Entrar en el directorio del proyecto
cd my-project &&
# Inicializar un repositorio Git independiente
git init -b master &&
# Guardar los archivos originales en el índice para comparar
git add -- .
```

## GitHub-first

En la [página de la plantilla](https://github.com/yaleksandr89/php-project-skeleton/generate), seleccione **Use this template → Create a new repository**.

- **Owner:** propietario del nuevo repositorio.
- **Repository name:** `my-project`.
- **Visibility:** elija la visibilidad adecuada.
- **Include all branches:** `Off`.

Clone el nuevo repositorio. Compruebe que el árbol de trabajo esté limpio y la rama actual sea `master`.

```bash
# Clonar el repositorio
git clone -o github git@github.com:example-owner/my-project.git &&
# Entrar en el directorio del proyecto
cd my-project &&
# Comprobar el árbol de trabajo
git status &&
# Comprobar la rama actual
git branch --show-current
```

```bash
# Crear una rama de inicialización
git switch -c chore/initialize-project
```

## Inicialización

Desde la raíz de la nueva copia, antes de instalar dependencias, sustituya `example-owner` y `my-project` por los valores reales.

Opciones obligatorias de la línea de comandos:

- `--repo`: nombre del nuevo repositorio;
- `--description`: descripción del proyecto en inglés.

Opciones adicionales:

- `--owner`: propietario de GitHub (predeterminado `yaleksandr89`);
- `--package`: nombre del paquete `Composer` (por defecto `owner/repo` en minúsculas);
- `--namespace`: namespace raíz de `PHP` (derivado de owner/repo);
- `--display`: nombre visible (derivado del nombre del repositorio);
- `--branch`: rama predeterminada (por defecto `master`).

El inicializador no invoca `Git`, `Composer` ni la red.

> [!WARNING]
> Si se produce una escritura parcial, revise los archivos modificados indicados. No repita la inicialización sobre un resultado parcial.

### Vista previa

```bash
# Mostrar opciones y modos
php tools/initialize.php --help

# Revisar el plan sin modificar archivos
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### Aplicar el plan

```bash
# Aplicar el plan revisado
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### Modo interactivo

En lugar de la vista previa y la aplicación separada, use el modo interactivo. Solo escribe tras introducir `yes`.

```bash
# Iniciar el modo interactivo
php tools/initialize.php
```

## Después de inicializar

Tras `Initialization applied.`, revise los cambios. El inicializador ha sustituido identificadores y eliminado los enlaces a la portada de la plantilla (si existen) y los controles de inicialización en CI.

> [!WARNING]
> Elimine los archivos de un solo uso únicamente en el proyecto derivado. Al cambiar de propietario, revise autoría, atribución de licencia y enlaces de financiación; no se atribuya enlaces ajenos.

```bash
# Mostrar el resumen de cambios
git diff --stat

# Comprobar errores de espacios
git diff --check

# Revisar el diff completo
git diff
```

### Eliminar archivos de plantilla

```bash
# Eliminar los archivos de plantilla de un solo uso
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# Eliminar la portada de la plantilla si existe
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

Antes de utilizar un proyecto real:

- sustituya `Example` por la lógica de dominio, añada el punto de entrada necesario y actualice las pruebas y la prueba de ejecución;
- precise los metadatos del proyecto;
- adapte la documentación en seis idiomas y la política de seguridad;
- prepare las portadas.

### Comprobaciones del proyecto

Con `PHP 8.5`, actualice el lockfile y ejecute todos los controles de calidad. La advertencia de `PHP-CS-Fixer` sobre una versión más reciente de `PHP` no sustituye al CI de compatibilidad.

```bash
# Comprobar la versión de PHP
php -v

# Actualizar dependencias y lockfile
composer update --prefer-dist &&
# Ejecutar todos los controles de calidad
composer check &&
# Comprobar errores de espacios
git diff --check
```

### Preparar el commit

```bash
# Añadir cambios de archivos rastreados al índice
git add -u

# Mostrar el resumen de cambios preparados
git diff --cached --stat

# Comprobar espacios en los cambios preparados
git diff --cached --check

# Revisar todo el diff preparado
git diff --cached
```

## Primer commit y push

Local-first: cree un repositorio GitHub vacío sin README, .gitignore ni LICENSE, conecte el remoto verificado y envíe el primer commit firmado.

GitHub-first: el remoto ya existe; envíe la rama, abra un PR a master, fusione tras `CI` verde y compruebe master.

No reescriba el commit inicial de GitHub.

No publique la plantilla ni el proyecto smoke.

### Local-first

Tras crear el repositorio vacío, configure General, Actions y Security disponibles antes del primer push; después verifique `CI` y rulesets.

```bash
# Crear un commit firmado
git commit -S -m "feat: инициализировать PHP-проект"

# Conectar el repositorio remoto
git remote add github git@github.com:example-owner/my-project.git

# Verificar la URL remota
git remote -v
```

```bash
# Enviar la rama a GitHub
git push -u github master
```

### GitHub-first

```bash
# Crear un commit firmado
git commit -S -m "feat: инициализировать PHP-проект"

# Verificar la URL remota
git remote -v
```

```bash
# Enviar la rama a GitHub
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## Configuración de GitHub y primer CI

`GitHub Template Repository` copia archivos, no la configuración del repositorio. Configure reglas de ramas y etiquetas, permisos de Actions, Advanced Security, Topics y Social preview. Secrets y Variables tampoco se heredan; no copie secretos innecesariamente.

Las opciones disponibles dependen del plan, la visibilidad y los permisos. Configure General, Actions y Security antes del primer push. Proteja la rama predeterminada tras el primer CI correcto, usando los nombres reales de las comprobaciones.

### General

| Ajuste | Valor |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (si hay financiación) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (proyecto derivado); ON (solo plantilla) |
| Topics | Según proyecto |
| Social preview | Según proyecto |

### Actions → General

| Ajuste | Valor |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (`CI` actual):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

En Settings → Rulesets elija New branch ruleset para la rama predeterminada y New tag ruleset para `v*` si usa tags de release. En Actions elija la opción con el propietario real; los valores corresponden al `CI` actual, no a acciones nuevas arbitrarias.

| Ajuste | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | Vacío | Vacío |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (un mantenedor) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | Checks reales exitosos | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

Para el `CI` actual seleccione los checks siguientes de una ejecución exitosa de `GitHub Actions`.

Para tags elija Add target → Include by pattern → `v*`.

```text
ubuntu-latest / PHP 8.3 / Fresh dependencies
ubuntu-latest / PHP 8.4 / Fresh dependencies
ubuntu-latest / PHP 8.5 / Fresh dependencies
ubuntu-latest / PHP 8.6 / Fresh dependencies
windows-latest / PHP 8.3 / Fresh dependencies
windows-latest / PHP 8.4 / Fresh dependencies
windows-latest / PHP 8.5 / Fresh dependencies
windows-latest / PHP 8.6 / Fresh dependencies
Linux / PHP 8.5 / Locked dependencies
Linux / PHP 8.3 / Runtime install
```

La plantilla también requiere estas dos comprobaciones:

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| Ajuste | Valor |
| --- | --- |
| Private vulnerability reporting | ON |
| Dependency graph | ON |
| Dependabot alerts | ON |
| Secret Protection | ON |
| Push protection | ON |
| Automatic dependency submission | Disabled |
| Dependabot security updates | OFF |
| Grouped security updates | OFF |
| Malware alerts | OFF |
| AI Scan for repositories | OFF |
| AI Scan for pull requests | OFF |
| Scan for AI applications | OFF |
| Copilot Autofix | OFF |
| Agentic autofix | OFF |
| CodeQL analysis | Sin configurar |
| Dependabot version updates | Sin configurar |
| Check runs failure threshold | High or higher / Only errors |

### Verificar CI

Tras configurar Actions, ejecute **Actions → CI → Run workflow**. Verifique también el CI de PR y push a la rama predeterminada.

El proyecto derivado tiene 10 jobs:

- 8 — `Fresh dependencies` (compatibilidad de `PHP` y SO);
- 1 — `Locked dependencies` (instalación desde lockfile);
- 1 — `Runtime install` (instalación del proyecto sin dependencias de desarrollo y comprobación de la carga automática).

No exija jobs ausentes. Tags y Releases son decisión del propietario: para una versión real use un tag anotado firmado en un SHA verificado y un Release inmutable.

La plantilla ejecuta dos jobs adicionales `Template initialization`. No etiquete ni publique un proyecto smoke.
