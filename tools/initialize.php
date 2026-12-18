<?php

declare(strict_types=1);

namespace SkeletonInitializer;

use InvalidArgumentException;
use ParseError;
use RuntimeException;
use stdClass;
use Throwable;

const OWNER = 'yaleksandr89';
const SKELETON = 'php-project-skeleton';
const MAP = 'tools/initialization-map.json';
const FUNDING = '.github/FUNDING.yml';
const MAX_CONTENT = 65536;
const MAX_MAP = 16384;
const MAX_SNIPPET = 2048;
const LOCALES = ['ru', 'de', 'en', 'es', 'fr', 'zh'];
const TEMPLATE_NAMESPACE = 'Yaleksandr\\PhpProjectSkeleton';
const OPTIONS = ['owner', 'repo', 'package', 'namespace', 'display', 'description', 'branch'];
const PATHS = [
    '.github/CONTRIBUTING.md',
    '.github/ISSUE_TEMPLATE/bug_report.yml',
    '.github/ISSUE_TEMPLATE/config.yml',
    '.github/ISSUE_TEMPLATE/feature_request.yml',
    '.github/SECURITY.md',
    '.github/workflows/ci.yml',
    '.php-cs-fixer.dist.php',
    'AGENTS.md',
    'README.md',
    'docs/langs/de/CONTRIBUTING.md',
    'docs/langs/de/README.md',
    'docs/langs/de/SECURITY.md',
    'docs/langs/de/getting-started.md',
    'docs/langs/en/CONTRIBUTING.md',
    'docs/langs/en/README.md',
    'docs/langs/en/SECURITY.md',
    'docs/langs/en/getting-started.md',
    'docs/langs/es/CONTRIBUTING.md',
    'docs/langs/es/README.md',
    'docs/langs/es/SECURITY.md',
    'docs/langs/es/getting-started.md',
    'docs/langs/fr/CONTRIBUTING.md',
    'docs/langs/fr/README.md',
    'docs/langs/fr/SECURITY.md',
    'docs/langs/fr/getting-started.md',
    'docs/langs/ru/getting-started.md',
    'docs/langs/zh/CONTRIBUTING.md',
    'docs/langs/zh/README.md',
    'docs/langs/zh/SECURITY.md',
    'docs/langs/zh/getting-started.md',
    'phpstan.neon.dist',
    'phpunit.xml.dist',
    'src/Example.php',
    'tests/ExampleTest.php',
];

/**
 * @param list<string> $arguments
 * @return array{array<string, string>, bool}
 */
function parseOptions(array $arguments): array
{
    $values = [];
    $apply = false;
    foreach ($arguments as $argument) {
        if ($argument === '--apply' && !$apply) {
            $apply = true;
            continue;
        }

        if (preg_match('/\A--([a-z]+)=(.{1,512})\z/sD', $argument, $parts) !== 1) {
            throw new InvalidArgumentException('Invalid or duplicate option. See --help.');
        }

        [, $name, $value] = $parts;
        if (!in_array($name, OPTIONS, true) || isset($values[$name])) {
            throw new InvalidArgumentException('Unknown or duplicate option. See --help.');
        }

        $values[$name] = $value;
    }

    return [$values, $apply];
}

function help(): void
{
    echo <<<'HELP'
        Usage:
          php tools/initialize.php
          php tools/initialize.php --help
          php tools/initialize.php --repo=SLUG --description=TEXT [options] [--apply]

        No arguments starts interactive mode. Enter yes at the final prompt to apply.
        Options without --apply only preview. Blank confirmation, no or EOF declines.

        --owner        GitHub owner (default yaleksandr89), up to 39 ASCII letters,
                       digits and single internal hyphens. Normalized to lowercase.
        --repo         Required repository slug, up to 100 bytes, without a .git suffix.
        --package      Composer project name (default lowercase owner/repo).
                       At most 100 bytes per part. Slugs use lowercase ASCII letters and
                       digits with single internal hyphens, underscores or dots.
        --namespace    PHP namespace, up to 200 bytes, with ASCII identifiers and
                       literal backslash separators. Defaults to StudlyOwner\StudlyRepo
                       (Yaleksandr for yaleksandr89). Override an invalid default.
        --display      Markdown heading text, up to 120 bytes, using ASCII letters,
                       digits, spaces, dots, underscores and hyphens. Defaults to
                       the repository slug with word separators expanded to spaces.
        --description  Required English description, up to 512 bytes of printable UTF-8.
        --branch       Default master, up to 100 bytes, starting with a letter,
                       digit or underscore. Uses ASCII letters, digits, underscores, hyphens
                       and dots. No trailing dot, consecutive dots, .lock suffix
                       or ambiguous Git ref names.

        Use a trusted, not yet initialized template copy before installing vendor dependencies.
        Designated template-only sections are intentionally replaced.
        The original project template identities are reserved.
        HELP;
    echo PHP_EOL;
}

function prompt(string $label, bool $confirmation = false): string
{
    echo $label . ': ';
    $line = fgets(STDIN, 515);
    if ($line === false) {
        if ($confirmation && feof(STDIN)) {
            return '';
        }

        throw new InvalidArgumentException('Incomplete interactive input.');
    }

    if (!str_ends_with($line, "\n")) {
        if ($confirmation && feof(STDIN)) {
            return '';
        }

        throw new InvalidArgumentException('Incomplete or too long interactive input.');
    }

    $value = substr($line, 0, -1);
    if (str_ends_with($value, "\r")) {
        $value = substr($value, 0, -1);
    }

    return $value;
}

/** @return array<string, string> */
function interactiveOptions(): array
{
    $labels = [
        'owner' => 'GitHub owner [yaleksandr89]',
        'repo' => 'Repository slug (required)',
        'package' => 'Composer project name [owner/repo]',
        'namespace' => 'Namespace [derived from owner and repository]',
        'display' => 'Display name [derived from repository]',
        'description' => 'English description (required)',
        'branch' => 'Default branch [master]',
    ];
    $values = [];
    foreach ($labels as $name => $label) {
        $value = prompt($label);
        if ($value !== '') {
            $values[$name] = $value;
        }
    }

    return $values;
}

function words(string $slug): string
{
    return ucwords(str_replace(['-', '_', '.'], ' ', $slug));
}

function validNamespace(string $namespace): bool
{
    if (strlen($namespace) > 200 || preg_match('/\A[A-Za-z_][A-Za-z_0-9]*(?:\\\\[A-Za-z_][A-Za-z_0-9]*)*\z/D', $namespace) !== 1) {
        return false;
    }

    try {
        $tokens = token_get_all('<?php namespace ' . $namespace . '; new ' . $namespace . '\\Example();', TOKEN_PARSE);
    } catch (ParseError) {
        return false;
    }

    return ($tokens[3][1] ?? null) === $namespace && strcasecmp(explode('\\', $namespace, 2)[0], 'namespace') !== 0;
}

/**
 * @param array<string, string> $values
 * @return array{owner: string, repo: string, package: string, namespace: string, display: string, description: string, branch: string, url: string}
 */
function metadata(array $values): array
{
    $owner = $values['owner'] ?? OWNER;
    if (strlen($owner) > 39 || preg_match('/\A[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*\z/D', $owner) !== 1) {
        throw new InvalidArgumentException('Invalid GitHub owner.');
    }

    $owner = strtolower($owner);
    $repo = $values['repo'] ?? '';
    $slug = '[a-z0-9]+(?:[-_.][a-z0-9]+)*';
    if (strlen($repo) > 100 || preg_match('~\A' . $slug . '\z~D', $repo) !== 1 || str_ends_with($repo, '.git')) {
        throw new InvalidArgumentException('A valid lowercase repository slug without a .git suffix is required.');
    }

    $package = $values['package'] ?? $owner . '/' . $repo;
    if (strlen($package) > 201 || preg_match('~\A(' . $slug . ')/(' . $slug . ')\z~D', $package, $parts) !== 1
        || strlen($parts[1]) > 100 || strlen($parts[2]) > 100) {
        throw new InvalidArgumentException('Invalid lowercase Composer project name (vendor/name).');
    }

    $prefix = $owner === OWNER ? 'Yaleksandr' : str_replace(' ', '', words($owner));
    $namespace = $values['namespace'] ?? $prefix . '\\' . str_replace(' ', '', words($repo));
    if (!validNamespace($namespace)) {
        throw new InvalidArgumentException('Invalid PHP namespace. Supply a valid --namespace override.');
    }

    $display = $values['display'] ?? words($repo);
    if (strlen($display) > 120 || $display !== trim($display)
        || preg_match('/\A[ A-Za-z0-9._-]*[A-Za-z0-9][ A-Za-z0-9._-]*\z/D', $display) !== 1) {
        throw new InvalidArgumentException('Invalid display name. Supply a valid --display override.');
    }

    $description = $values['description'] ?? '';
    if (strlen($description) > 512 || preg_match('/\A[^\p{C}\p{Zl}\p{Zp}]*[^\p{C}\p{Z}\s][^\p{C}\p{Zl}\p{Zp}]*\z/uD', $description) !== 1) {
        throw new InvalidArgumentException('A nonempty printable UTF-8 English description is required.');
    }

    $branch = $values['branch'] ?? 'master';
    if (preg_match('/\A[A-Za-z0-9_][A-Za-z0-9._-]{0,99}\z/D', $branch) !== 1
        || str_contains($branch, '..') || str_ends_with($branch, '.') || str_ends_with(strtolower($branch), '.lock')
        || preg_match('/\A(?:[0-9a-f]{40}|[0-9a-f]{64})\z/iD', $branch) === 1
        || in_array(strtoupper($branch), [
            'HEAD', 'FETCH_HEAD', 'ORIG_HEAD', 'MERGE_HEAD', 'CHERRY_PICK_HEAD',
            'REVERT_HEAD', 'REBASE_HEAD', 'BISECT_HEAD', 'AUTO_MERGE', 'MERGE_AUTOSTASH',
        ], true)) {
        throw new InvalidArgumentException('Invalid or ambiguous default branch.');
    }

    if ($repo === SKELETON || $package === OWNER . '/' . SKELETON
        || strcasecmp($namespace, TEMPLATE_NAMESPACE) === 0) {
        throw new InvalidArgumentException('The original project template identities are reserved.');
    }

    $url = 'https://github.com/' . $owner . '/' . $repo;

    return compact('owner', 'repo', 'package', 'namespace', 'display', 'description', 'branch', 'url');
}

function pathSeparators(string $path): string
{
    return str_replace(DIRECTORY_SEPARATOR, '/', $path);
}

function checkNode(string $path, int $type): void
{
    clearstatcache(true);
    $stat = @lstat($path);
    $canonical = realpath($path);
    if ($stat === false || ($stat['mode'] & 0170000) !== $type || is_link($path)
        || $canonical === false || pathSeparators($canonical) !== $path) {
        throw new RuntimeException('Missing, linked or unsafe path: ' . $path);
    }
}

function checkedParent(string $root, string $relative): string
{
    $parent = $root;
    checkNode($parent, 0040000);

    // RU: Проверяем каждый компонент отдельно, в том числе вложенные junction в Windows.
    // EN: Check each component separately, including nested junctions on Windows.
    $parts = explode('/', $relative);
    array_pop($parts);
    foreach ($parts as $part) {
        $parent .= '/' . $part;
        checkNode($parent, 0040000);
    }

    return $parent;
}

/** @param int<1, max> $limit */
function readFileChecked(string $root, string $relative, int $limit = MAX_CONTENT): string
{
    checkedParent($root, $relative);
    $path = $root . '/' . $relative;
    checkNode($path, 0100000);
    $content = @file_get_contents($path, false, null, 0, $limit + 1);
    if ($content === false || strlen($content) > $limit) {
        throw new RuntimeException('Cannot read file within the size limit: ' . $relative);
    }

    return $content;
}

function rejectVendor(string $root): void
{
    checkNode($root, 0040000);
    $entries = @scandir($root);
    if ($entries === false) {
        throw new RuntimeException('Cannot inspect the template root.');
    }

    foreach ($entries as $entry) {
        if ($entry === 'vendor' || (DIRECTORY_SEPARATOR === '\\' && strcasecmp($entry, 'vendor') === 0)) {
            throw new RuntimeException('vendor already exists. Initialize the template before installing dependencies.');
        }
    }
}

/**
 * @param array<string, string> $tokens
 * @return array<string, array<string, string>>
 */
function localizedSnippets(string $root, array $tokens): array
{
    $map = json_decode(readFileChecked($root, MAP, MAX_MAP), false, 8, JSON_THROW_ON_ERROR);
    if (!$map instanceof stdClass || count(get_object_vars($map)) !== 2 || ($map->schema ?? null) !== 2
        || !($map->locales ?? null) instanceof stdClass || count(get_object_vars($map->locales)) !== count(LOCALES)) {
        throw new RuntimeException('Invalid initialization map schema or locales.');
    }

    $fields = ['overview', 'clone', 'securityIntro', 'quickStart', 'gettingStartedLabel'];
    $locales = [];
    foreach (LOCALES as $locale) {
        $entry = $map->locales->{$locale} ?? null;
        if (!$entry instanceof stdClass || count(get_object_vars($entry)) !== count($fields)) {
            throw new RuntimeException('Invalid initialization map locale: ' . $locale);
        }

        foreach ($fields as $field) {
            $snippet = $entry->{$field} ?? null;
            if (!is_string($snippet) || trim($snippet) === '' || strlen($snippet) > MAX_SNIPPET
                || preg_match('/[\x00-\x08\x0B-\x1F\x7F]/', $snippet) === 1
                || ($field === 'gettingStartedLabel' && preg_match('/[\n\[\]\\\\]/', $snippet) === 1)) {
                throw new RuntimeException('Invalid initialization map snippet: ' . $locale . '/' . $field);
            }

            $rendered = $field === 'clone' ? strtr($snippet, $tokens) : $snippet;
            if (str_contains($rendered, '@@')) {
                throw new RuntimeException('Unexpected token in initialization map: ' . $locale . '/' . $field);
            }

            $locales[$locale][$field] = $rendered;
        }
    }

    return $locales;
}

/** @return array{string, string, string, string}|null */
function markedSection(string $source, string $start, string $end, string $relative, bool $required = false): ?array
{
    $startPattern = '~^' . preg_quote($start, '~') . '[ \t]*(\r?\n|\z)~m';
    $endPattern = '~^' . preg_quote($end, '~') . '[ \t]*(\r?\n|\z)~m';
    $starts = preg_match_all($startPattern, $source, $opening, PREG_OFFSET_CAPTURE);
    $ends = preg_match_all($endPattern, $source, $closing, PREG_OFFSET_CAPTURE);
    if ($starts === 0 && $ends === 0 && !$required) {
        return null;
    }

    if ($starts !== 1 || $ends !== 1 || $opening[0][0][1] >= $closing[0][0][1]) {
        throw new RuntimeException('Missing or ambiguous template section in ' . $relative . '. Review the copy for partial initialization before taking further action.');
    }

    [$startLine, $startOffset] = $opening[0][0];
    [$endLine, $endOffset] = $closing[0][0];
    $bodyOffset = $startOffset + strlen($startLine);

    return [
        substr($source, 0, $startOffset),
        substr($source, $bodyOffset, $endOffset - $bodyOffset),
        substr($source, $endOffset + strlen($endLine)),
        $opening[1][0][0],
    ];
}

function markdownSection(string $source, string $marker, string $replacement, string $relative): string
{
    $section = markedSection($source, '<!-- ' . $marker . ':start -->', '<!-- ' . $marker . ':end -->', $relative);
    if ($section === null) {
        return $source;
    }

    [$before, , $after, $eol] = $section;

    return $before . str_replace("\n", $eol, $replacement) . $eol . $after;
}

/** @param array<string, string> $snippets */
function deriveReadme(string $source, string $relative, string $locale, array $snippets): string
{
    foreach (['overview', 'clone'] as $field) {
        $source = markdownSection($source, 'skeleton-' . $field, $snippets[$field], $relative);
    }

    $image = <<<'REGEX'
        !\[(?:\\[^\r\n]|\[[^\]\r\n]*\]|[^\]\\\[\r\n])*\]\([ \t]*<?(?:\./)?(?:docs/|\.\./\.\./)assets/php-project-skeleton-readme-cover\.png>?(?:[ \t]+(?:"[^"\r\n]*"|'[^'\r\n]*'))?[ \t]*\)
        REGEX;
    $source = preg_replace('~^[ \t]*(?:' . $image . '|<!-- skeleton-cover:(?:start|end) -->)[ \t]*(?:\r?\n|\z)~m', '', $source) ?? throw new RuntimeException('Cannot transform template text.');
    $source = preg_replace('~' . $image . '~', '', $source) ?? throw new RuntimeException('Cannot transform template text.');

    $guide = $locale === 'ru' ? 'docs/langs/ru/getting-started.md' : 'getting-started.md';

    return preg_replace_callback(
        '~^([ \t]*-[ \t]+\[)[^\]\r\n]+(\]\(' . preg_quote($guide, '~') . '\))~m',
        static fn(array $match): string => $match[1] . $snippets['gettingStartedLabel'] . $match[2],
        $source,
    ) ?? throw new RuntimeException('Cannot transform template text.');
}

function deriveSecurity(string $source, string $relative, string $intro): string
{
    $section = markedSection($source, '<!-- skeleton-security:start -->', '<!-- skeleton-security:end -->', $relative);
    if ($section === null) {
        return $source;
    }

    [$before, $body, $after, $eol] = $section;
    if (preg_match('/^##[ \t]+/m', $body, $heading, PREG_OFFSET_CAPTURE) !== 1) {
        throw new RuntimeException('Cannot locate the security reporting section in ' . $relative);
    }

    $beforeHeading = substr($body, 0, $heading[0][1]);
    // RU: Первый абзац описывает статус релизов. Сохраняем его из текущего файла.
    // EN: The first paragraph describes release status. Keep it from the current file.
    $status = preg_match('/\A(.+?\r?\n[ \t]*\r?\n)/s', $beforeHeading, $paragraph) === 1 ? $paragraph[1] : '';

    return $before . $status . str_replace("\n", $eol, $intro) . $eol . $eol . substr($body, $heading[0][1]) . $after;
}

function deriveGuide(string $source, string $relative, string $locale, string $quickStart): string
{
    $source = markdownSection($source, 'skeleton-only', $quickStart, $relative);
    // RU: Удаляем только известные пояснения к проверкам шаблона.
    // EN: Remove only the known descriptions of the template checks.
    [$lead, $summary] = match ($locale) {
        'ru' => ['Сам шаблон также требует эти две проверки:', 'Сам шаблон дополнительно выполняет две проверки `Template initialization`; для временного smoke-проекта не создавайте теги или релизы и не публикуйте его.'],
        'de' => ['Die Vorlage selbst benötigt zusätzlich diese beiden Checks:', 'Die Vorlage selbst führt zwei zusätzliche `Template initialization`-Jobs aus. Smoke-Projekte nicht taggen oder veröffentlichen.'],
        'en' => ['The template itself also requires these two checks:', 'The template itself also runs two `Template initialization` jobs. Do not tag, release or publish a temporary smoke project.'],
        'es' => ['La plantilla también requiere estas dos comprobaciones:', 'La plantilla ejecuta dos jobs adicionales `Template initialization`. No etiquete ni publique un proyecto smoke.'],
        'fr' => ['Le modèle exige également ces deux contrôles :', 'Le modèle exécute deux jobs `Template initialization` supplémentaires. Ne créez ni tag ni Release et ne publiez pas de projet smoke.'],
        'zh' => ['模板本身还需要以下两项检查：', '模板本身另有两个 `Template initialization` jobs。不要为临时 smoke 项目创建标签、Release 或发布。'],
        default => throw new RuntimeException('Unsupported documentation locale: ' . $locale),
    };
    $checklist = <<<'TEXT'
        ```text
        ubuntu-latest / PHP 8.5 / Template initialization
        windows-latest / PHP 8.5 / Template initialization
        ```
        TEXT;
    $source = preg_replace(
        '~^(?:' . preg_quote($lead, '~') . '[ \t]*\r?\n[ \t]*\r?\n)?'
        . str_replace("\n", '[ \t]*\r?\n', preg_quote($checklist, '~')) . '[ \t]*(?:\r?\n|\z)~m',
        '',
        $source,
    ) ?? throw new RuntimeException('Cannot transform template text.');
    $source = preg_replace('~^(?:[ \t]*\r?\n)?' . preg_quote($summary, '~') . '[ \t]*(?:\r?\n|\z)~m', '', $source) ?? throw new RuntimeException('Cannot transform template text.');

    return preg_replace('/^(\|[ \t]*Template repository[ \t]*\|)[ \t]*OFF \([^\r\n|]+\); ON \([^\r\n|]+\)[ \t]*\|/m', '$1 OFF |', $source) ?? throw new RuntimeException('Cannot transform template text.');
}

function deriveAgents(string $source): string
{
    $section = markedSection($source, '<!-- skeleton-only:start -->', '<!-- skeleton-only:end -->', 'AGENTS.md');
    if ($section !== null) {
        [$before, , $after] = $section;
        $before = preg_replace('/^## Template lifecycle[ \t]*\r?\n(?:[ \t]*\r?\n)*\z/m', '', $before) ?? throw new RuntimeException('Cannot transform template text.');
        $after = preg_replace('/\A[ \t]*\r?\n/', '', $after) ?? throw new RuntimeException('Cannot trim the template lifecycle separator.');
        $source = $before . $after;
    }

    return strtr($source, [
        '- `' . OWNER . '/' . SKELETON . '` is a GitHub template for standalone PHP projects, not a published library.'
            => '- `' . OWNER . '/' . SKELETON . '` is a standalone PHP project in its initial development stage.',
        'Never publish the skeleton.' => 'Publish only after explicit owner approval and release gates.',
    ]);
}

function deriveWorkflow(string $source, string $branch): string
{
    $section = markedSection($source, '  # skeleton-only:start', '  # skeleton-only:end', '.github/workflows/ci.yml', true);
    if ($section === null) {
        throw new RuntimeException('Missing template job markers.');
    }

    [$before, $job, $after] = $section;
    $references = <<<'REGEX'
        ~^[ ]{2}['"]?template['"]?[ \t]*:
        |^[ \t]*(?:-[ ])?(?:run:.*tools/test-initializer\.php|working-directory:[ \t]*\.build/initializer-smoke)
        |^[ \t]*(?=[^ \t#\r\n])[^\r\n]*\bneeds(?:\.template\b|\[[ \t]*['"]template['"][ \t]*\])
        |^[ \t]*needs:[^#\r\n]*(?<![A-Za-z0-9_-])template(?![A-Za-z0-9_-])
        |^[ \t]*needs:[ \t]*(?:\#[^\r\n]*)?\r?\n(?:[ \t]+-[ \t]+[^\r\n]*\r?\n)*[ \t]+-[ \t]+['"]?template['"]?[ \t]*(?:\#|\r?$)~mx
        REGEX;
    if (preg_match('/^  template:[ \t]*(?:#[^\r\n]*)?\r?\n/', $job, $header) !== 1
        || preg_match('/^(?! {4}|[ \t]*(?:#|\r?$))\S|^ {1,3}[^ \t#\r\n]/m', substr($job, strlen($header[0]))) !== 0
        || preg_match('/^jobs:[ \t]*(?:#[^\r\n]*)?\r?\n(?:[ \t][^\r\n]*\r?\n|\r?\n|#[^\r\n]*\r?\n)*\z/m', $before) !== 1
        || preg_match('/\A(?:[ \t]*#[^\r\n]*\r?\n|[ \t]*\r?\n)* {4,}[^ \t#\r\n]/', $after) !== 0
        || preg_match($references, $before . $after) !== 0) {
        throw new RuntimeException('Cannot isolate the template CI job. Review the copy for partial initialization before taking further action.');
    }

    if ($after === '') {
        $before = preg_replace('/^\r?\n\z/m', '', $before) ?? throw new RuntimeException('Cannot trim the template job separator.');
    }

    $source = $before . $after;
    foreach (['pull_request', 'push'] as $event) {
        $pattern = '~(^on:[ \t]*(?:#[^\r\n]*)?\r?\n(?:(?:[ \t]+[^\r\n]*|)\r?\n)*?^  ' . $event
            . ':[ \t]*(?:#[^\r\n]*)?\r?\n(?:(?: {4,}[^\r\n]*|[ \t]*#[^\r\n]*|)\r?\n)*?^    branches:[ \t]*)'
            . '\[[ \t]*(?:[A-Za-z0-9._-]+|\'[A-Za-z0-9._-]+\'|"[A-Za-z0-9._-]+")[ \t]*\](?=[ \t]*(?:#|\r?$))~m';
        $source = preg_replace_callback($pattern, static fn(array $match): string => $match[1] . "['$branch']", $source, -1, $count) ?? throw new RuntimeException('Cannot transform template text.');
        if ($count !== 1) {
            throw new RuntimeException('Cannot identify the default branch filter for CI event: ' . $event);
        }
    }

    return $source;
}

/** @param array{owner: string, repo: string, package: string, namespace: string, display: string, description: string, branch: string, url: string} $details */
function replaceIdentity(string $source, string $relative, array $details): string
{
    $identity = OWNER . '/' . SKELETON;
    $url = 'https://github.com/' . $identity;
    $branch = $details['branch'];
    $names = [
        $url . '/archive/refs/heads/master.zip' => $details['url'] . '/archive/refs/heads/' . $branch . '.zip',
        $url . '/actions/workflows/ci.yml/badge.svg?branch=master' => $details['url'] . '/actions/workflows/ci.yml/badge.svg?branch=' . $branch,
        $url . '/blob/master/' => $details['url'] . '/blob/' . $branch . '/',
        $url . '/tree/master/' => $details['url'] . '/tree/' . $branch . '/',
        $url . '.git' => $details['url'] . '.git',
        $url => $details['url'],
        'git@github.com:' . $identity . '.git' => 'git@github.com:' . $details['owner'] . '/' . $details['repo'] . '.git',
        'git@github.com:' . $identity => 'git@github.com:' . $details['owner'] . '/' . $details['repo'],
        $identity => $details['package'],
        TEMPLATE_NAMESPACE => $details['namespace'],
    ];
    $pattern = '~(?<![A-Za-z0-9_./:-])(?:' . implode('|', array_map(
        static fn(string $name): string => preg_quote($name, '~'),
        array_keys($names),
    )) . ')(?!(?<!/)(?:[A-Za-z0-9_-]|\.[A-Za-z0-9_-]))';
    if (str_ends_with($relative, '.md')) {
        $pattern .= '|^(?<cd>[ \t]*cd[ \t]+)' . SKELETON . '(?=[ \t]*(?:&&|#|\r?$))';
    }

    if (in_array(basename($relative), ['README.md', 'AGENTS.md'], true)) {
        $pattern .= '|\A(?<heading>\# )PHP Project Skeleton(?=[ \t]*(?:\r?\n|\z)|: repository agent contract[ \t]*(?:\r?\n|\z))';
    }

    if ($relative === 'phpunit.xml.dist') {
        $pattern .= '|(?<suite><testsuite[ \t]+name[ \t]*=[ \t]*(?<quote>["\']))' . SKELETON . '(?=\k<quote>)';
    }

    return preg_replace_callback(
        $pattern . '~m',
        static fn(array $match): string => match (true) {
            ($match['cd'] ?? '') !== '' => $match['cd'] . $details['repo'],
            ($match['heading'] ?? '') !== '' => $match['heading'] . $details['display'],
            ($match['suite'] ?? '') !== '' => $match['suite'] . $details['repo'],
            default => $names[$match[0]],
        },
        $source,
    ) ?? throw new RuntimeException('Cannot transform template identity in ' . $relative);
}

/** @param array{owner: string, repo: string, package: string, namespace: string, display: string, description: string, branch: string, url: string} $details */
function deriveComposer(string $original, array $details): string
{
    $composer = json_decode($original, false, 32, JSON_THROW_ON_ERROR);
    if (!$composer instanceof stdClass || ($composer->name ?? null) !== OWNER . '/' . SKELETON) {
        throw new RuntimeException('Unexpected original Composer identity. Use a trusted, not yet initialized template.');
    }

    $keywords = $composer->keywords ?? [];
    $support = $composer->support ?? (new stdClass());
    if (($composer->type ?? null) !== 'project' || property_exists($composer, 'version')
        || !$support instanceof stdClass || !is_array($keywords)
        || array_filter($keywords, 'is_string') !== $keywords) {
        throw new RuntimeException('Unexpected original Composer metadata.');
    }

    foreach (['autoload' => '', 'autoload-dev' => 'Tests\\'] as $field => $suffix) {
        $autoload = $composer->{$field} ?? null;
        $psr4 = $autoload instanceof stdClass ? ($autoload->{'psr-4'} ?? null) : null;
        $old = TEMPLATE_NAMESPACE . '\\' . $suffix;
        $new = $details['namespace'] . '\\' . $suffix;
        if (!$psr4 instanceof stdClass
            || !isset($psr4->{$old}) || property_exists($psr4, $new)) {
            throw new RuntimeException('Missing or conflicting Composer PSR-4 mapping: ' . $field);
        }

        $paths = $psr4->{$old};
        if (!is_string($paths) && (!is_array($paths) || array_filter($paths, 'is_string') !== $paths)) {
            throw new RuntimeException('Invalid Composer PSR-4 paths: ' . $field);
        }

        $psr4->{$new} = $paths;
        unset($psr4->{$old});
    }

    $url = $details['url'];
    $composer->name = $details['package'];
    $composer->description = $details['description'];
    $composer->homepage = $url;
    $composer->keywords = array_values(array_diff($keywords, ['skeleton', 'template']));
    $support->issues = $url . '/issues';
    $support->source = $url;
    $support->forum = $url . '/discussions';
    $support->security = $url . '/security/policy';
    $composer->support = $support;
    if ($details['owner'] !== OWNER) {
        unset($composer->authors, $composer->funding);
    }

    return json_encode($composer, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
}

/**
 * @param array{owner: string, repo: string, package: string, namespace: string, display: string, description: string, branch: string, url: string} $details
 * @return array<string, array{original: string, content: string|null}>
 */
function buildPlan(string $root, array $details): array
{
    rejectVendor($root);
    readFileChecked($root, 'tools/initialize.php');
    $composer = readFileChecked($root, 'composer.json');
    $derivedComposer = deriveComposer($composer, $details);
    $funding = readFileChecked($root, FUNDING);
    $locales = localizedSnippets($root, ['@@GITHUB_URL@@' => $details['url'], '@@REPO@@' => $details['repo']]);

    $plan = [];
    foreach (PATHS as $relative) {
        $original = readFileChecked($root, $relative);
        $source = $relative === 'AGENTS.md' ? deriveAgents($original) : $original;
        $source = replaceIdentity($source, $relative, $details);
        $locale = str_starts_with($relative, 'docs/langs/') ? substr($relative, 11, 2) : 'ru';
        $snippets = $locales[$locale];
        $content = match (basename($relative)) {
            'README.md' => deriveReadme($source, $relative, $locale, $snippets),
            'SECURITY.md' => deriveSecurity($source, $relative, $snippets['securityIntro']),
            'getting-started.md' => deriveGuide($source, $relative, $locale, $snippets['quickStart']),
            'ci.yml' => deriveWorkflow($source, $details['branch']),
            '.php-cs-fixer.dist.php' => preg_replace(
                '~(Finder::create\(\)->in\(\[[^\]]*?),[ \t\r\n]*__DIR__[ \t]*\.[ \t]*[\'"]/tools[\'"](?=[ \t\r\n]*[,\]])~',
                '$1',
                $source,
            ) ?? throw new RuntimeException('Cannot transform template text.'),
            'phpstan.neon.dist' => preg_replace(
                '~(^    paths:[ \t]*(?:#[^\r\n]*)?\r?\n(?: {8}[^\r\n]*\r?\n|\r?\n)*?)^        -[ \t]+tools[ \t]*(?:#[^\r\n]*)?(?:\r?\n|\z)~m',
                '$1',
                $source,
            ) ?? throw new RuntimeException('Cannot transform template text.'),
            default => $source,
        };
        if (strlen($content) > MAX_CONTENT) {
            throw new RuntimeException('Oversized replacement: ' . $relative);
        }

        $plan[$relative] = ['original' => $original, 'content' => $content];
    }

    $plan[FUNDING] = ['original' => $funding, 'content' => $details['owner'] === OWNER ? $funding : null];

    // RU: Публикуем composer.json последним, после остальных замен.
    // EN: Publish composer.json last, after the other replacements.
    if (strlen($derivedComposer) > MAX_CONTENT) {
        throw new RuntimeException('Oversized replacement: composer.json');
    }

    $plan['composer.json'] = ['original' => $composer, 'content' => $derivedComposer];

    return $plan;
}

function checkOriginal(string $root, string $relative, string $original): void
{
    if (readFileChecked($root, $relative) !== $original) {
        throw new RuntimeException('File changed after planning: ' . $relative);
    }
}

/** @param resource $stream */
function writeReplacement($stream, string $relative, string $content): void
{
    $length = strlen($content);
    try {
        for ($offset = 0; $offset < $length; $offset += $written) {
            $written = @fwrite($stream, substr($content, $offset));
            if ($written === false || $written === 0) {
                throw new RuntimeException('Cannot write temporary replacement for ' . $relative);
            }
        }

        if (!@fflush($stream)) {
            throw new RuntimeException('Cannot flush temporary replacement for ' . $relative);
        }
    } finally {
        if (!@fclose($stream)) {
            throw new RuntimeException('Cannot close temporary replacement for ' . $relative);
        }
    }
}

/** @param array<string, array{original: string, content: string|null}> $plan */
function applyPlan(string $root, array $plan): void
{
    $temporary = [];
    $changed = [];
    try {
        rejectVendor($root);
        foreach ($plan as $relative => $entry) {
            checkOriginal($root, $relative, $entry['original']);
        }

        foreach ($plan as $relative => $entry) {
            if ($entry['content'] === null || $entry['content'] === $entry['original']) {
                continue;
            }

            $parent = checkedParent($root, $relative);
            $temp = $parent . '/.initialize-' . bin2hex(random_bytes(16)) . '.tmp';
            $stream = @fopen($temp, 'xb');
            if ($stream === false) {
                throw new RuntimeException('Cannot create temporary replacement for ' . $relative);
            }

            $temporary[$relative] = $temp;
            writeReplacement($stream, $relative, $entry['content']);
        }

        foreach ($plan as $relative => $entry) {
            checkOriginal($root, $relative, $entry['original']);
            if ($entry['content'] === $entry['original']) {
                continue;
            }

            $target = $root . '/' . $relative;
            if ($entry['content'] === null) {
                if (!@unlink($target)) {
                    throw new RuntimeException('Cannot remove ' . $relative);
                }
            } else {
                $temp = $temporary[$relative];
                checkNode($temp, 0100000);
                if (!@rename($temp, $target)) {
                    throw new RuntimeException('Cannot replace ' . $relative);
                }

                unset($temporary[$relative]);
            }

            $changed[] = $relative;
        }
    } catch (Throwable $failure) {
        $cleanupFailures = [];
        foreach ($temporary as $relative => $temp) {
            try {
                checkedParent($root, $relative);
                checkNode($temp, 0100000);
                if (!@unlink($temp)) {
                    throw new RuntimeException('Cannot remove temporary file: ' . $temp);
                }
            } catch (Throwable $cleanupFailure) {
                $cleanupFailures[] = $cleanupFailure->getMessage();
            }
        }

        $replacements = array_filter($plan, static fn(array $entry): bool => $entry['content'] !== $entry['original']);
        $pending = array_diff(array_keys($replacements), $changed);
        $cleanup = $cleanupFailures === [] ? 'complete' : implode('; ', $cleanupFailures);
        throw new RuntimeException(
            $failure->getMessage() . "\nChanged: " . ($changed === [] ? '(none)' : implode(', ', $changed))
            . "\nPending: " . implode(', ', $pending) . "\nTemporary file cleanup: " . $cleanup
            . ($changed === [] ? '' : "\nPartial initialization. Review the changed files before taking further action."),
            0,
            $failure,
        );
    }
}

/** @param list<string> $arguments */
function run(array $arguments): int
{
    if ($arguments === ['--help']) {
        help();

        return 0;
    }

    $interactive = $arguments === [];
    [$values, $apply] = $interactive ? [interactiveOptions(), false] : parseOptions($arguments);
    $details = metadata($values);
    $canonical = realpath(dirname(__DIR__));
    if ($canonical === false) {
        throw new RuntimeException('Cannot resolve the template root.');
    }

    $root = pathSeparators($canonical);
    $plan = buildPlan($root, $details);

    echo "Initialization plan\n";
    foreach ($details as $name => $value) {
        echo '  ' . ucfirst($name) . ': ' . $value . PHP_EOL;
    }

    foreach ($plan as $relative => $entry) {
        if ($entry['content'] === $entry['original']) {
            continue;
        }

        echo ($entry['content'] === null ? '  Remove ' : '  Replace ') . $relative . PHP_EOL;
    }

    echo "After applying, refresh composer.lock on PHP 8.5 before the first derived check.\n";
    if ($details['owner'] !== OWNER) {
        echo "Review the new owner's author and funding metadata and preserve MIT attribution.\n";
    }

    echo "Review removal of the template tools and any template cover through Git.\n";
    if ($interactive) {
        $apply = prompt('Type yes to apply', true) === 'yes';
    }

    if (!$apply) {
        echo "No files changed.\n";

        return 0;
    }

    if ($interactive && buildPlan($root, $details) !== $plan) {
        throw new RuntimeException('The initialization plan changed after preview.');
    }

    applyPlan($root, $plan);
    echo "Initialization applied.\n";

    return 0;
}

if (PHP_SAPI === 'cli' && isset($argv)) {
    try {
        exit(run(array_slice($argv, 1)));
    } catch (Throwable $failure) {
        fwrite(STDERR, 'Initialization failed: ' . $failure->getMessage() . PHP_EOL);
        exit(1);
    }
}
