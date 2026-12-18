# 创建项目

<!-- skeleton-only:start -->
> [!IMPORTANT]
> 请将本指南保存在新副本之外，或在原模板仓库中打开。初始化会替换本地指南。

选择一种创建方式及一种初始化模式。出现错误即停止，push 前确认远程 URL。若使用其他默认分支，请协调 GitHub、`Git` 和 `--branch` 中的分支名称：初始化工具不会重命名分支。

## Local-first

> [!NOTE]
> 推荐 Local-first：可先检查和调整项目，再创建远程仓库；提交历史从自己的签名提交开始。

下载 [master ZIP](https://github.com/yaleksandr89/php-project-skeleton/archive/refs/heads/master.zip)，解压到新目录 `my-project`。不要 Fork：项目需要独立的提交历史。

从父目录执行以下命令。初始化工具无需 `.git`，但暂存原始文件可以比较变更。不要在原模板中执行这些命令。

```bash
# 进入项目目录
cd my-project &&
# 初始化独立 Git 仓库
git init -b master &&
# 暂存原始文件以便比较
git add -- .
```

## GitHub-first

在[模板页面](https://github.com/yaleksandr89/php-project-skeleton/generate)选择 **Use this template → Create a new repository**。

- **Owner：**新仓库的所有者。
- **Repository name：**`my-project`。
- **Visibility：**选择适当的可见性。
- **Include all branches：**`Off`。

克隆新仓库。确认工作区干净，当前分支为 `master`。

```bash
# 克隆仓库
git clone -o github git@github.com:example-owner/my-project.git &&
# 进入项目目录
cd my-project &&
# 检查工作区
git status &&
# 检查当前分支
git branch --show-current
```

```bash
# 创建初始化分支
git switch -c chore/initialize-project
```

## 初始化

在新副本的根目录中、安装依赖之前，将示例中的 `example-owner` 和 `my-project` 替换为实际值。

必填命令行参数：

- `--repo`：新仓库名称；
- `--description`：英文项目描述。

可选参数：

- `--owner`：GitHub 所有者（默认 `yaleksandr89`）；
- `--package`：`Composer` 包名（默认为小写 `owner/repo`）；
- `--namespace`：`PHP` 根命名空间（根据 owner/repo 推导）；
- `--display`：显示名称（根据仓库名称推导）；
- `--branch`：默认分支（默认 `master`）。

初始化工具不调用 `Git`、`Composer` 或网络。

> [!WARNING]
> 部分写入失败时，请检查报告中列出的变更文件。不要在部分结果上再次初始化。

### 预览

```bash
# 显示选项和模式
php tools/initialize.php --help

# 预览计划，不修改文件
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project."
```

### 应用计划

```bash
# 应用已审查的计划
php tools/initialize.php \
  --owner=example-owner \
  --repo=my-project \
  --description="My PHP project." \
  --apply
```

### 交互模式

也可以使用交互模式，代替预览和单独应用。仅在输入 `yes` 后写入。

```bash
# 启动交互模式
php tools/initialize.php
```

## 初始化之后

出现 `Initialization applied.` 后检查变更。工具已替换标识符、移除模板封面链接（如有）和 CI 中的模板初始化检查。

> [!WARNING]
> 仅在派生项目中删除一次性文件。更换所有者时检查作者、许可证署名和资助链接，不得冒用他人的链接。

```bash
# 查看变更摘要
git diff --stat

# 检查空白字符错误
git diff --check

# 审查完整 diff
git diff
```

### 删除模板文件

```bash
# 删除一次性模板文件
git rm -- \
  tools/initialize.php \
  tools/test-initializer.php \
  tools/initialization-map.json

# 如果存在模板封面则删除
git rm --ignore-unmatch -- docs/assets/php-project-skeleton-readme-cover.png
```

使用实际项目之前：

- 将 `Example` 替换为业务逻辑，添加所需入口，并更新测试及运行检查；
- 完善项目元数据；
- 调整六种语言的文档和安全策略；
- 准备封面。

### 项目检查

使用 `PHP 8.5` 更新 lockfile 并运行完整质量检查。`PHP-CS-Fixer` 关于较新 `PHP` 版本的警告不能代替兼容性 CI。

```bash
# 检查 PHP 版本
php -v

# 更新依赖及 lockfile
composer update --prefer-dist &&
# 运行全部质量检查
composer check &&
# 检查空白字符错误
git diff --check
```

### 准备提交

```bash
# 暂存已跟踪文件的修改
git add -u

# 查看暂存变更摘要
git diff --cached --stat

# 检查暂存 diff 中的空白字符
git diff --cached --check

# 审查完整暂存 diff
git diff --cached
```

## 首次提交与推送

Local-first：在 GitHub 创建不含 README、.gitignore 或 LICENSE 的空仓库，连接已确认的 remote 并推送首次签名提交。GitHub-first：remote 已存在，推送分支并向 master 发起 PR，`CI` 通过后合并并检查 master。不要改写 GitHub 初始提交。不要发布模板或临时 smoke 项目。

### Local-first

创建空仓库后，在首次 push 前设置可用的 General、Actions 和 Security；之后验证 `CI` 和 rulesets。

```bash
# 创建签名提交
git commit -S -m "feat: инициализировать PHP-проект"

# 连接远程仓库
git remote add github git@github.com:example-owner/my-project.git

# 确认远程 URL
git remote -v
```

```bash
# 将分支推送到 GitHub
git push -u github master
```

### GitHub-first

```bash
# 创建签名提交
git commit -S -m "feat: инициализировать PHP-проект"

# 确认远程 URL
git remote -v
```

```bash
# 将分支推送到 GitHub
git push -u github chore/initialize-project
```
<!-- skeleton-only:end -->

## GitHub 设置与首次 CI

`GitHub Template Repository` 复制文件，不复制仓库设置。请自行配置分支和标签规则、Actions 权限、Advanced Security、Topics 和 Social preview。Secrets 和 Variables 也不会继承；不要无必要地复制密钥。

可用设置取决于套餐、可见性和权限。首次 push 前设置 General、Actions 和 Security。首次 CI 通过后使用实际检查名称保护默认分支。

### General

| 设置 | 值 |
| --- | --- |
| Issues | ON |
| Discussions | ON |
| Sponsorships | ON (已配置资助时) |
| Preserve this repository | ON |
| Enable release immutability | ON |
| Wikis | OFF |
| Projects | OFF |
| Allow merge commits | ON |
| Automatically delete head branches | ON |
| Allow squash merging | OFF |
| Allow rebase merging | OFF |
| Allow auto-merge | OFF |
| Template repository | OFF (派生项目); ON (仅模板) |
| Topics | 按项目设置 |
| Social preview | 按项目设置 |

### Actions → General

| 设置 | 值 |
| --- | --- |
| Allow OWNER, and select non-OWNER, actions and reusable workflows | ON |
| Allow actions created by GitHub | OFF |
| Allow actions by Marketplace verified creators | OFF |
| Require actions to be pinned to a full-length commit SHA | ON |
| Check, workflow run, status, artifact and log retention | 90 days |
| Require approval for all external contributors | ON |
| Read repository contents and packages permissions | ON |
| Allow GitHub Actions to create and approve pull requests | OFF |

Allow or block specified actions and reusable workflows (当前 `CI`):

```text
actions/checkout@*,
shivammathur/setup-php@*
```

### Rulesets

在 Settings → Rulesets 选择 New branch ruleset 保护默认分支；若使用发布标签，选择 New tag ruleset 保护 `v*`。Actions 中选择包含实际所有者名称的选项；以下值适用于当前 `CI`，而非任意新增 actions。

| 设置 | `Protect master` | `Protect release tags` |
| --- | --- | --- |
| Enforcement status | Active | Active |
| Bypass list | 空 | 空 |
| Target | Default branch | `v*` |
| Restrict creations | OFF | OFF |
| Restrict updates | OFF | ON |
| Restrict deletions | ON | ON |
| Block force pushes | ON | ON |
| Require signed commits | ON | — |
| Require a pull request before merging | ON | — |
| Required approvals (单一维护者) | 0 | — |
| Allowed merge methods | Merge | — |
| Require status checks to pass | 实际成功的 checks | — |
| Require branches to be up to date before merging | ON | — |
| Require extra approval for unattributed changes | OFF | — |
| Require linear history | OFF | — |
| Require merge queue | OFF | — |
| Require review from Code Owners | OFF | — |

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

模板本身还需要以下两项检查：

```text
ubuntu-latest / PHP 8.5 / Template initialization
windows-latest / PHP 8.5 / Template initialization
```

### Advanced Security

| 设置 | 值 |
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
| CodeQL analysis | 未配置 |
| Dependabot version updates | 未配置 |
| Check runs failure threshold | High or higher / Only errors |

### 验证 CI

配置 Actions 后执行 **Actions → CI → Run workflow**，并验证 PR 和默认分支 push 的 CI。

派生项目包含 10 个 jobs：

- 8 — `Fresh dependencies`（`PHP` 和操作系统兼容性）；
- 1 — `Locked dependencies`（从 lockfile 安装）；
- 1 — `Runtime install`（不含开发依赖的项目安装和自动加载检查）。

不要要求不存在的 jobs。Tags 和 Releases 由所有者决定：正式发布时使用指向已验证 SHA 的签名附注标签和不可变 Release。

模板本身另有两个 `Template initialization` jobs。不要为临时 smoke 项目创建标签、Release 或发布。
