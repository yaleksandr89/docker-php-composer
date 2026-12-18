# Creating a project

<!-- skeleton-only:start -->
> [!IMPORTANT]
> Keep this guide outside the new copy or open it in the source repository. Initialization replaces the local guide.

Choose one creation path and one initialization mode. Stop on any error and check the remote URL before pushing. If you choose another default branch, align its name in GitHub, `Git` and `--branch`: the initializer does not rename branches.

## Local-first

> [!NOTE]
> Local-first is preferred because you can check and adapt the project before creating a remote repository, and its history starts with your own signed commit.

Download the [master ZIP](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip) and extract it into a new directory named `my-project`. Do not fork: the project needs independent history.

Run the commands below from the parent directory. The initializer works without `.git`, but staging the original files lets you review changes. Never run these commands inside the source template.

```bash
# Enter the project directory
cd my-project &&
# Initialize an independent Git repository
git init -b master &&
# Stage the original files for comparison
git add -- .
```

## GitHub-first

On the [template page](https://github.com/yaleksandr89/php-project-skeleton/generate), select **Use this template → Create a new repository**.

- **Owner:** the new repository owner.
- **Repository name:** `my-project`.
- **Visibility:** choose the appropriate visibility.
- **Include all branches:** `Off`.

Clone the new repository. Make sure the working tree is clean and the current branch is `master`.

```bash
# Clone the repository
git clone -o github git@github.com:example-owner/my-project.git &&
# Enter the project directory
cd my-project &&
# Check the working tree
git status &&
# Check the current branch
git branch --show-current
```

```bash
# Create an initialization branch
git switch -c chore/initialize-project
```

## Initialization

From the root of the new copy, before installing dependencies, replace `example-owner` and `my-project` with your own values.

Required command-line options:

- `--repo`: new repository name;
- `--description`: English project description.

Optional overrides:

- `--owner`: GitHub owner (default `yaleksandr89`);
- `--package`: `Composer` package name (default lowercase `owner/repo`);
- `--namespace`: root `PHP` namespace (derived from owner/repo);
- `--display`: display name (derived from repository name);
- `--branch`: default branch (default `master`).

The initializer invokes no `Git`, `Composer` or network.

> [!WARNING]
> On a partial write failure, inspect the reported changed files. Do not initialize again over a partial result.

### Preview

```bash
# Show options and modes
php tools/initialize.php --help

# Preview the plan without writing files
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### Apply the plan

```bash
# Apply the reviewed plan
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### Interactive mode

Instead of preview and separate apply, use interactive mode. It writes only after you enter `yes`.

```bash
# Start interactive mode
php tools/initialize.php
```

## After initialization

After `Initialization applied.`, review the changes. The initializer has replaced identifiers and removed template cover links (if present) and template initialization checks from CI.

> [!WARNING]
> Remove the one-time files only in the derived project. When changing owners, verify authorship, license attribution and funding links; do not claim someone else’s links.

```bash
# Summarize changes
git diff --stat

# Check for whitespace errors
git diff --check

# Review the full diff
git diff
```

### Remove template files

```bash
# Remove one-time template files
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# Remove the template cover if present
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

Before using a real project:

- replace `Example` with domain logic, add the required entry point, and update the tests and runtime smoke test;
- refine project metadata;
- adapt the six documentation locales and security policy;
- prepare the covers.

### Project checks

On `PHP 8.5`, refresh the lockfile and run all quality checks. The `PHP-CS-Fixer` warning about a newer `PHP` version does not replace compatibility CI.

```bash
# Check the PHP version
php -v

# Refresh dependencies and the lockfile
composer update --prefer-dist &&
# Run all quality checks
composer check &&
# Check for whitespace errors
git diff --check
```

### Prepare the commit

```bash
# Stage changes to tracked files
git add -u

# Summarize staged changes
git diff --cached --stat

# Check staged whitespace
git diff --cached --check

# Review the full staged diff
git diff --cached
```

## First commit and push

Local-first: create an empty GitHub repository without README, .gitignore or LICENSE, connect the verified remote and push the signed first commit.

GitHub-first: the remote already exists; push the branch and open a PR to master, merge after green `CI` and check master.

Do not rewrite the initial GitHub commit.

Do not publish the template or temporary smoke project.

### Local-first

After creating an empty GitHub repository, configure available General, Actions and Security settings before the first push; then verify `CI` and rulesets.

```bash
# Create a signed commit
git commit -S -m "feat: инициализировать PHP-проект"

# Connect the remote repository
git remote add github git@github.com:example-owner/my-project.git

# Verify the remote URL
git remote -v
```

```bash
# Push the branch to GitHub
git push -u github master
```

### GitHub-first

```bash
# Create a signed commit
git commit -S -m "feat: инициализировать PHP-проект"

# Verify the remote URL
git remote -v
```

```bash
# Push the branch to GitHub
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## GitHub settings and first CI

`GitHub Template Repository` copies files, not repository settings. Configure branch and tag rules, Actions permissions, Advanced Security, Topics and Social preview yourself. Secrets and Variables are not inherited either; do not copy secrets unnecessarily.

Available settings depend on your plan, visibility and permissions. Set General, Actions and Security before the first push. Add default-branch protection after the first successful CI, using the actual check names.

### General

| Setting | Value |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (if funding is configured) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (derived project); ON (template only) |
| Topics | Project-specific |
| Social preview | Project-specific |

### Actions → General

| Setting | Value |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (current `CI`):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

In Settings → Rulesets choose New branch ruleset for the default branch and New tag ruleset for `v*` if using release tags. In Actions select the option naming the actual owner; the values below apply to the current `CI`, not arbitrary new actions.

| Setting | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | Empty | Empty |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (solo maintainer) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | Actual successful checks | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

For the current `CI` select the following checks from a successful `GitHub Actions` run.

For tags choose Add target → Include by pattern → `v*`.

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

The template itself also requires these two checks:

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| Setting | Value |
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
| CodeQL analysis | Not configured |
| Dependabot version updates | Not configured |
| Check runs failure threshold | High or higher / Only errors |

### Verify CI

After configuring Actions, run **Actions → CI → Run workflow**. Also verify PR and default-branch push CI.

A derived project has 10 jobs:

- 8 — `Fresh dependencies` (`PHP` and OS compatibility);
- 1 — `Locked dependencies` (installation from the lockfile);
- 1 — `Runtime install` (project installation without dev dependencies and autoload check).

Do not require absent jobs. Tags and Releases are an owner decision: for a real release, use a signed annotated tag on a verified SHA and an immutable Release.

The template itself also runs two `Template initialization` jobs. Do not tag, release or publish a temporary smoke project.
