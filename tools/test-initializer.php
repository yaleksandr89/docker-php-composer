<?php

declare(strict_types=1);

namespace SkeletonInitializerTest;

use RuntimeException;
use Throwable;

const SOURCES = [
    '.editorconfig',
    '.gitattributes',
    '.github/CONTRIBUTING.md',
    '.github/FUNDING.yml',
    '.github/ISSUE_TEMPLATE/bug_report.yml',
    '.github/ISSUE_TEMPLATE/config.yml',
    '.github/ISSUE_TEMPLATE/feature_request.yml',
    '.github/PULL_REQUEST_TEMPLATE.md',
    '.github/SECURITY.md',
    '.github/workflows/ci.yml',
    '.gitignore',
    '.php-cs-fixer.dist.php',
    'AGENTS.md',
    'LICENSE',
    'README.md',
    'composer.json',
    'docs/langs/de/CONTRIBUTING.md',
    'docs/langs/de/README.md',
    'docs/langs/de/SECURITY.md',
    'docs/langs/de/development.md',
    'docs/langs/de/getting-started.md',
    'docs/langs/en/CONTRIBUTING.md',
    'docs/langs/en/README.md',
    'docs/langs/en/SECURITY.md',
    'docs/langs/en/development.md',
    'docs/langs/en/getting-started.md',
    'docs/langs/es/CONTRIBUTING.md',
    'docs/langs/es/README.md',
    'docs/langs/es/SECURITY.md',
    'docs/langs/es/development.md',
    'docs/langs/es/getting-started.md',
    'docs/langs/fr/CONTRIBUTING.md',
    'docs/langs/fr/README.md',
    'docs/langs/fr/SECURITY.md',
    'docs/langs/fr/development.md',
    'docs/langs/fr/getting-started.md',
    'docs/langs/ru/development.md',
    'docs/langs/ru/getting-started.md',
    'docs/langs/zh/CONTRIBUTING.md',
    'docs/langs/zh/README.md',
    'docs/langs/zh/SECURITY.md',
    'docs/langs/zh/development.md',
    'docs/langs/zh/getting-started.md',
    'phpstan.neon.dist',
    'phpunit.xml.dist',
    'src/Example.php',
    'tests/ExampleTest.php',
    'tools/initialization-map.json',
    'tools/initialize.php',
    'tools/test-initializer.php',
];
const REMOVALS = [
    'tools/initialize.php',
    'tools/test-initializer.php',
    'tools/initialization-map.json',
];
const OPTIONAL_COVER = 'docs/assets/php-project-skeleton-readme-cover.png';
const DEFAULT_ARGS = ['--repo=php-project-skeleton-smoke', '--description=A sample project.'];
const INTERACTIVE = "\ninteractive-sample\n\n\n\nA sample project.\n\n";
const OUTPUT_LIMIT = 65536;

function requireCondition(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function present(string $path): bool
{
    clearstatcache(true);

    return @lstat($path) !== false || is_link($path);
}

function normalPath(string $path): string
{
    return str_replace(DIRECTORY_SEPARATOR, '/', $path);
}

function safeNode(string $path, int $type): bool
{
    clearstatcache(true);
    $stat = @lstat($path);
    $canonical = realpath($path);

    return $stat !== false && ($stat['mode'] & 0170000) === $type && !is_link($path)
        && $canonical !== false && normalPath($canonical) === $path;
}

function readSource(string $root, string $relative): string
{
    $parent = $root;
    $parts = explode('/', $relative);
    array_pop($parts);
    foreach ($parts as $part) {
        $parent .= '/' . $part;
        requireCondition(safeNode($parent, 0040000), 'Unsafe source directory: ' . $parent);
    }

    $path = $root . '/' . $relative;
    requireCondition(safeNode($path, 0100000), 'Unsafe source file: ' . $relative);
    $data = file_get_contents($path, false, null, 0, 1048577);
    if ($data === false || strlen($data) > 1048576) {
        throw new RuntimeException('Cannot read source within size limit: ' . $relative);
    }

    return $data;
}

/** @return array<string, string> */
function sourceFiles(string $root): array
{
    $sources = [];
    foreach (SOURCES as $relative) {
        $sources[$relative] = readSource($root, $relative);
    }

    if (present($root . '/' . OPTIONAL_COVER)) {
        $sources[OPTIONAL_COVER] = readSource($root, OPTIONAL_COVER);
    }

    if (present($root . '/composer.lock')) {
        $sources['composer.lock'] = readSource($root, 'composer.lock');
    }

    return $sources;
}

final class Fixture
{
    /** @var array<string, true> */
    private array $files = [];

    /** @var array<string, true> */
    private array $directories = [];

    public function __construct(public readonly string $root)
    {
        requireCondition(@mkdir($root, 0700), 'Cannot exclusively create fixture: ' . $root);
    }

    public function directory(string $relative): void
    {
        $parent = dirname($relative);
        if ($parent !== '.') {
            $this->directory($parent);
        }

        if (!isset($this->directories[$relative])) {
            requireCondition(@mkdir($this->root . '/' . $relative, 0700), 'Cannot create fixture directory: ' . $relative);
            $this->directories[$relative] = true;
        }
    }

    public function add(string $relative, string $data): void
    {
        $parent = dirname($relative);
        if ($parent !== '.') {
            $this->directory($parent);
        }

        $path = $this->root . '/' . $relative;
        $stream = @fopen($path, 'xb');
        if ($stream === false) {
            throw new RuntimeException('Cannot exclusively create fixture file: ' . $relative);
        }

        $this->files[$relative] = true;
        try {
            requireCondition(fwrite($stream, $data) === strlen($data), 'Cannot copy fixture file: ' . $relative);
        } finally {
            requireCondition(fclose($stream), 'Cannot close fixture file: ' . $relative);
        }
    }

    /** @param array<string, string> $contents */
    public function populate(array $contents): void
    {
        foreach ($contents as $relative => $data) {
            $this->add($relative, $data);
        }
    }

    /** @return array<string, string> */
    public function snapshot(): array
    {
        $result = [];
        foreach ($this->files as $relative => $_) {
            $path = $this->root . '/' . $relative;
            if (is_link($path)) {
                $link = readlink($path);
                requireCondition(is_string($link), 'Cannot read synthetic link: ' . $relative);
                $result['link:' . $relative] = (string) $link;
            } elseif (is_file($path)) {
                $hash = hash_file('sha256', $path);
                requireCondition(is_string($hash), 'Cannot hash fixture file: ' . $relative);
                $result['file:' . $relative] = (string) $hash;
            }
        }

        foreach (['', ...array_keys($this->directories)] as $relative) {
            $path = $this->root . ($relative === '' ? '' : '/' . $relative);
            if (is_link($path)) {
                $link = readlink($path);
                requireCondition(is_string($link), 'Cannot read synthetic directory link: ' . $relative);
                $result['link:' . $relative] = (string) $link;
            } elseif (is_dir($path)) {
                $entries = scandir($path);
                if ($entries === false) {
                    throw new RuntimeException('Cannot list fixture directory: ' . $relative);
                }

                $result['dir:' . $relative] = implode("\n", $entries);
            }
        }

        return $result;
    }

    public function remove(string $relative): void
    {
        requireCondition(isset($this->files[$relative]) && unlink($this->root . '/' . $relative), 'Cannot remove fixture file: ' . $relative);
    }

    public function cleanup(): void
    {
        $failed = [];
        foreach (array_keys($this->files) as $relative) {
            $path = $this->root . '/' . $relative;
            if (safeNode(dirname($path), 0040000) && present($path) && !@unlink($path)) {
                $failed[] = $relative;
            }
        }

        foreach (array_reverse(array_keys($this->directories)) as $relative) {
            $path = $this->root . '/' . $relative;
            if (!present($path)) {
                continue;
            }

            $removed = is_link($path) && DIRECTORY_SEPARATOR !== '\\' ? @unlink($path) : @rmdir($path);
            if (!$removed) {
                $failed[] = $relative;
            }
        }

        if (!@rmdir($this->root)) {
            $failed[] = '.';
        }

        requireCondition($failed === [], 'Fixture cleanup failed in ' . $this->root . ': ' . implode(', ', $failed));
    }
}

/**
 * @param list<string> $arguments
 * @return array{int, string}
 */
function phpProcess(string $cwd, array $arguments, string $input = ''): array
{
    $capture = tmpfile();
    if ($capture === false) {
        throw new RuntimeException('Cannot open private fixture output file.');
    }

    try {
        $process = proc_open(
            [PHP_BINARY, ...$arguments],
            [['pipe', 'r'], $capture, $capture],
            $pipes,
            $cwd,
            null,
            ['bypass_shell' => true],
        );
        if ($process === false) {
            throw new RuntimeException('Cannot start fixture PHP process.');
        }

        try {
            try {
                if ($input !== '') {
                    requireCondition(fwrite($pipes[0], $input) === strlen($input), 'Cannot supply fixture input.');
                }
            } finally {
                requireCondition(fclose($pipes[0]), 'Cannot close fixture input.');
            }

            $deadline = hrtime(true) + 15_000_000_000;
            while (proc_get_status($process)['running']) {
                $stat = fstat($capture);
                if ($stat === false || $stat['size'] > OUTPUT_LIMIT || hrtime(true) > $deadline) {
                    throw new RuntimeException('Fixture PHP exceeded its output or time limit.');
                }

                usleep(10000);
            }
        } catch (Throwable $failure) {
            proc_terminate($process);

            throw $failure;
        } finally {
            $code = proc_close($process);
        }

        requireCondition($code >= 0 && rewind($capture), 'Cannot collect fixture PHP exit status or output.');
        $output = stream_get_contents($capture, OUTPUT_LIMIT + 1);
        if ($output === false || strlen($output) > OUTPUT_LIMIT) {
            throw new RuntimeException('Fixture PHP output exceeds limit or cannot be read.');
        }

        return [$code, $output];
    } finally {
        requireCondition(fclose($capture), 'Cannot close fixture output.');
    }
}

/** @param list<string> $arguments */
function invoke(Fixture $fixture, array $arguments, int $expected, string $message, string $input = ''): string
{
    [$code, $output] = phpProcess(dirname($fixture->root), [$fixture->root . '/tools/initialize.php', ...$arguments], $input);
    requireCondition($code === $expected && str_contains($output, $message), 'Unexpected initializer result (' . $code . "):\n" . $output);

    return $output;
}

/** @return array<string, mixed> */
function decoded(string $json): array
{
    $value = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
    if (!is_array($value)) {
        throw new RuntimeException('Expected fixture JSON object.');
    }

    $result = [];
    foreach ($value as $key => $entry) {
        if (!is_string($key)) {
            throw new RuntimeException('Invalid fixture object key.');
        }

        $result[$key] = $entry;
    }

    return $result;
}

/**
 * @param array<string, string> $sources
 * @param array<string, string> $tokens
 */
function verifyDerived(Fixture $fixture, array $sources, array $tokens, string $description, bool $external): void
{
    $snapshot = $fixture->snapshot();
    $original = decoded($sources['composer.json']);
    $url = $tokens['@@GITHUB_URL@@'];
    $namespace = $tokens['@@NAMESPACE@@'];
    $expected = $original;
    $expected['name'] = $tokens['@@PACKAGE@@'];
    $expected['description'] = $description;
    $expected['homepage'] = $url;
    $expected['keywords'] = array_values(array_diff(array_filter((array) $original['keywords'], 'is_string'), ['skeleton', 'template']));
    $expected['support'] = array_replace((array) $original['support'], [
        'issues' => $url . '/issues',
        'source' => $url,
        'forum' => $url . '/discussions',
        'security' => $url . '/security/policy',
    ]);
    $expected['autoload'] = array_replace((array) $original['autoload'], ['psr-4' => [$namespace . '\\' => 'src/']]);
    $expected['autoload-dev'] = array_replace((array) $original['autoload-dev'], ['psr-4' => [$namespace . '\\Tests\\' => 'tests/']]);
    if ($external) {
        unset($expected['authors'], $expected['funding']);
    }

    $composer = decoded(readSource($fixture->root, 'composer.json'));
    requireCondition($composer === $expected, 'Unexpected derived Composer metadata.');
    requireCondition(
        ($composer['type'] ?? null) === 'project' && ($composer['require'] ?? null) === ['php' => '>=8.3 <8.7'],
        'Derived Composer project type or PHP-only runtime requirement changed.',
    );
    $expectedEntries = ['' => ['.', '..']];
    foreach ($sources as $relative => $source) {
        if ($relative === '.github/FUNDING.yml' && $external) {
            requireCondition(!present($fixture->root . '/' . $relative), 'External funding file still exists.');
            continue;
        }

        $child = basename($relative);
        for ($parent = dirname($relative); $parent !== '.'; $parent = dirname($parent)) {
            $expectedEntries[$parent] ??= ['.', '..'];
            $expectedEntries[$parent][] = $child;
            $child = basename($parent);
        }

        $expectedEntries[''][] = $child;
        if ($relative === 'composer.json') {
            continue;
        }

        if (!in_array($relative, [
            '.editorconfig', '.gitattributes', '.git', '.github/FUNDING.yml', '.github/PULL_REQUEST_TEMPLATE.md',
            '.gitignore', 'LICENSE', 'composer.lock', OPTIONAL_COVER, ...REMOVALS,
        ], true) && !str_ends_with($relative, '/development.md')) {
            $derived = readSource($fixture->root, $relative);
            foreach (['yaleksandr89/php-project-skeleton', 'Yaleksandr\\PhpProjectSkeleton'] as $stale) {
                $quoted = preg_quote($stale, '~');
                requireCondition(preg_match('~' . $quoted . '(?![a-z0-9_.-])~i', $derived) === 0, 'Stale template identity in ' . $relative);
            }

            continue;
        }

        requireCondition(($snapshot['file:' . $relative] ?? null) === hash('sha256', $source), 'Unexpected bytes at ' . $relative);
    }

    foreach ($expectedEntries as $relative => $names) {
        $names = array_unique($names);
        sort($names, SORT_STRING);
        requireCondition(($snapshot['dir:' . $relative] ?? null) === implode("\n", $names), 'Unexpected fixture directory contents: ' . $relative);
    }

    $labels = [
        'ru' => 'Начало работы', 'de' => 'Erste Schritte', 'en' => 'Getting started',
        'es' => 'Primeros pasos', 'fr' => 'Premiers pas', 'zh' => '开始使用',
    ];
    foreach ($labels as $locale => $label) {
        $prefix = 'docs/langs/' . $locale . '/';
        $readmePath = $locale === 'ru' ? 'README.md' : $prefix . 'README.md';
        $securityPath = $locale === 'ru' ? '.github/SECURITY.md' : $prefix . 'SECURITY.md';
        $contributingPath = $locale === 'ru' ? '.github/CONTRIBUTING.md' : $prefix . 'CONTRIBUTING.md';
        $guidePath = $prefix . 'getting-started.md';

        $readme = readSource($fixture->root, $readmePath);
        $guide = readSource($fixture->root, $guidePath);
        $security = readSource($fixture->root, $securityPath);
        $contributing = readSource($fixture->root, $contributingPath);
        requireCondition(!str_contains($readme, OPTIONAL_COVER) && !str_contains($readme, basename(OPTIONAL_COVER))
            && !str_contains($readme, '<!-- skeleton-'), 'Stale README template sections in ' . $locale);
        $originalReadme = str_replace("\r\n", "\n", $sources[$readmePath]);
        $normalizedReadme = str_replace("\r\n", "\n", $readme);
        if (preg_match('/\A# PHP Project Skeleton[ \t]*(?:\n|\z)/', $originalReadme) === 1) {
            requireCondition(preg_match('/\A' . preg_quote('# ' . $tokens['@@DISPLAY@@'], '/') . '[ \t]*(?:\n|\z)/', $normalizedReadme) === 1, 'Missing README display heading in ' . $locale);
        }

        if (str_contains($sources[$readmePath], '<!-- skeleton-clone:start -->')) {
            requireCondition(str_contains($readme, 'git clone ' . $url . '.git')
                && str_contains($readme, 'cd ' . $tokens['@@REPO@@']), 'Unexpected clone snippet in ' . $locale);
        }

        $target = $locale === 'ru' ? $guidePath : 'getting-started.md';
        if (preg_match('~^[ \t]*-[ \t]+\[[^\]\r\n]+\]\(' . preg_quote($target, '~') . '\)~m', $originalReadme) === 1) {
            requireCondition(str_contains($readme, '[' . $label . '](' . $target . ')'), 'Unexpected getting-started label in ' . $locale);
        }

        requireCondition(!str_contains($guide, 'skeleton-only:') && !str_contains($guide, 'tools/initialize.php')
            && !str_contains($guide, '/ Template initialization') && str_contains($guide, '| Template repository | OFF |')
            && str_contains($guide, 'Linux / PHP 8.3 / Runtime install'), 'Unexpected quick-start settings in ' . $locale);
        requireCondition(
            !str_contains($security, 'skeleton-security:')
            && str_contains($security, $url . '/security/advisories/new')
            && str_contains($contributing, $url . '/blob/' . $tokens['@@BRANCH@@'] . '/'),
            'Unexpected derived security or contributing links in ' . $locale,
        );
    }

    $agents = readSource($fixture->root, 'AGENTS.md');
    requireCondition(!str_contains($agents, 'skeleton-only:') && !str_contains($agents, '## Template lifecycle')
        && str_contains($agents, '`' . $tokens['@@PACKAGE@@'] . '` is a standalone PHP project')
        && str_contains($agents, 'Publish only after explicit owner approval and release gates.'), 'Unexpected derived agent instructions.');
    foreach (['bug_report', 'feature_request'] as $form) {
        requireCondition(
            str_contains(readSource($fixture->root, '.github/ISSUE_TEMPLATE/' . $form . '.yml'), $url . '/security/policy'),
            'Unexpected derived issue form link: ' . $form,
        );
    }

    requireCondition(
        str_contains(readSource($fixture->root, 'src/Example.php'), 'namespace ' . $namespace . ';')
        && str_contains(readSource($fixture->root, 'tests/ExampleTest.php'), 'namespace ' . $namespace . '\\Tests;'),
        'Unexpected derived example namespaces.',
    );

    $workflow = readSource($fixture->root, '.github/workflows/ci.yml');
    $branch = $tokens['@@BRANCH@@'];
    $jobs = strstr($workflow, "jobs:\n");
    requireCondition(
        substr_count($workflow, "branches: ['$branch']") === 2 && str_contains($workflow, 'workflow_dispatch:')
        && $jobs !== false && preg_match_all('/^  ([a-z][a-z0-9_-]*):$/m', $jobs, $jobNames) === 3
        && $jobNames[1] === ['tests', 'locked', 'runtime']
        && str_contains($jobs, 'os: [ubuntu-latest, windows-latest]')
        && str_contains($jobs, "php: ['8.3', '8.4', '8.5', '8.6']")
        && str_contains($jobs, 'name: Linux / PHP 8.5 / Locked dependencies')
        && str_contains($jobs, 'name: Linux / PHP 8.3 / Runtime install')
        && str_contains($jobs, 'Install project without development dependencies'),
        'Unexpected derived CI triggers or jobs.',
    );
    requireCondition(
        str_contains(readSource($fixture->root, 'phpunit.xml.dist'), '<testsuite name="' . $tokens['@@REPO@@'] . '">'),
        'Unexpected derived PHPUnit suite.',
    );
    requireCondition(!str_contains(readSource($fixture->root, '.php-cs-fixer.dist.php'), "'/tools'")
        && !str_contains(readSource($fixture->root, 'phpstan.neon.dist'), '- tools'), 'Derived quality configuration expects tools.');

    foreach (['.php-cs-fixer.dist.php', 'src/Example.php', 'tests/ExampleTest.php'] as $relative) {
        [$code, $output] = phpProcess($fixture->root, ['-l', $relative]);
        requireCondition($code === 0, 'Derived PHP syntax failure: ' . $output);
    }
}

/** @return array<string, string> */
function smokeTokens(): array
{
    return [
        '@@DISPLAY@@' => 'Php Project Skeleton Smoke',
        '@@GITHUB_URL@@' => 'https://github.com/yaleksandr89/php-project-skeleton-smoke',
        '@@BRANCH@@' => 'master',
        '@@REPO@@' => 'php-project-skeleton-smoke',
        '@@PACKAGE@@' => 'yaleksandr89/php-project-skeleton-smoke',
        '@@NAMESPACE@@' => 'Yaleksandr\\PhpProjectSkeletonSmoke',
    ];
}

/** @param array<string, string> $sources */
function testDefault(Fixture $fixture, array $sources): void
{
    $before = $fixture->snapshot();
    invoke($fixture, ['--help'], 0, '--description');
    $preview = invoke($fixture, DEFAULT_ARGS, 0, 'No files changed.');
    foreach (smokeTokens() as $value) {
        requireCondition(str_contains($preview, $value), 'Default missing from preview: ' . $value);
    }

    requireCondition($fixture->snapshot() === $before && !present($fixture->root . '/.git'), 'Preview changed the archive fixture.');
    invoke($fixture, [...DEFAULT_ARGS, '--apply'], 0, 'Initialization applied.');
    verifyDerived($fixture, $sources, smokeTokens(), 'A sample project.', false);
    $after = $fixture->snapshot();
    invoke($fixture, [...DEFAULT_ARGS, '--apply'], 1, 'Unexpected original Composer identity');
    requireCondition($fixture->snapshot() === $after, 'Repeat attempt changed the derived project.');

    echo "PASS defaults, help, preview, no-Git apply, exact changes and repeat rejection\n";
}

/** @param array<string, string> $sources */
function testInteractive(Fixture $fixture, array $sources): void
{
    $fixture->add('.git', 'Synthetic checkout marker.');
    $before = $fixture->snapshot();
    foreach (["no\n", "\n", '', 'yes'] as $confirmation) {
        invoke($fixture, [], 0, 'No files changed.', INTERACTIVE . $confirmation);
        requireCondition($fixture->snapshot() === $before, 'Declined interactive mode changed files.');
    }

    invoke($fixture, [], 1, 'Incomplete interactive input.', "\ninteractive-sample\n");
    requireCondition($fixture->snapshot() === $before, 'Incomplete interactive mode changed files.');
    invoke($fixture, [], 0, 'Initialization applied.', INTERACTIVE . "yes\n");
    verifyDerived($fixture, $sources + ['.git' => 'Synthetic checkout marker.'], [
        '@@DISPLAY@@' => 'Interactive Sample',
        '@@GITHUB_URL@@' => 'https://github.com/yaleksandr89/interactive-sample',
        '@@BRANCH@@' => 'master',
        '@@REPO@@' => 'interactive-sample',
        '@@PACKAGE@@' => 'yaleksandr89/interactive-sample',
        '@@NAMESPACE@@' => 'Yaleksandr\\InteractiveSample',
    ], 'A sample project.', false);

    echo "PASS interactive apply, decline, confirmation EOF, incomplete input and checkout marker preservation\n";
}

/** @param array<string, string> $sources */
function testOverrides(Fixture $fixture, array $sources): void
{
    $sources['.github/FUNDING.yml'] .= "\n# Changed external-owner fixture funding.\n";
    changeFixtureFile($fixture, '.github/FUNDING.yml', $sources['.github/FUNDING.yml']);
    $before = $fixture->snapshot();
    $externalDefault = invoke($fixture, ['--owner=Acme-Labs', ...DEFAULT_ARGS], 0, 'AcmeLabs\\PhpProjectSkeletonSmoke');
    requireCondition(str_contains($externalDefault, 'acme-labs/php-project-skeleton-smoke'), 'Incorrect normalized external package default.');

    $description = 'Handles "quotes", \\ and UTF-8 such as café and @@EXAMPLE@@.';
    $args = [
        '--owner=Acme-Labs', '--repo=project.demo', '--package=vendor-tools/demo_lib',
        '--namespace=Demo\\Custom', '--display=Demo Project 2.0', '--branch=_stable.1',
        '--description=' . $description,
    ];
    invoke($fixture, $args, 0, 'Remove .github/FUNDING.yml');
    requireCondition($fixture->snapshot() === $before, 'External-owner preview changed funding.');
    invoke($fixture, [...$args, '--apply'], 0, 'Review the new owner');
    verifyDerived($fixture, $sources, [
        '@@DISPLAY@@' => 'Demo Project 2.0',
        '@@GITHUB_URL@@' => 'https://github.com/acme-labs/project.demo',
        '@@BRANCH@@' => '_stable.1',
        '@@REPO@@' => 'project.demo',
        '@@PACKAGE@@' => 'vendor-tools/demo_lib',
        '@@NAMESPACE@@' => 'Demo\\Custom',
    ], $description, true);
    invoke($fixture, [...$args, '--apply'], 1, 'Unexpected original Composer identity');

    echo "PASS overrides, Composer escaping, alternate-owner attribution and funding removal\n";
}

/** @param array<string, string> $sources */
function testLiveSource(Fixture $fixture, array $sources): void
{
    $readmes = [
        'README.md' => 'Этот репозиторий содержит стартовый код',
        'docs/langs/de/README.md' => 'Dieses Repository enthält den Startcode',
        'docs/langs/en/README.md' => 'This repository contains starter code',
        'docs/langs/es/README.md' => 'Este repositorio contiene código inicial',
        'docs/langs/fr/README.md' => 'Ce dépôt contient le code initial',
        'docs/langs/zh/README.md' => '此仓库包含独立',
    ];
    $prose = "Maintainer notes: master, Example, @@USER@@.\n\n<!-- ordinary comment -->\n\n";
    $image = '![Unrelated image](docs/assets/unrelated.png)';
    $similar = 'https://github.com/yaleksandr89/php-project-skeleton-tools';
    $link = 'https://github.com/yaleksandr89/php-project-skeleton/blob/master/src/Example.php';
    $expectedLink = 'https://github.com/yaleksandr89/php-project-skeleton-smoke/blob/next/src/Example.php';
    // RU: Синтетическая разметка не зависит от текущего оформления README.
    // EN: Synthetic markup does not depend on the current README layout.
    foreach (array_keys($readmes) as $relative) {
        $coverPath = $relative === 'README.md' ? OPTIONAL_COVER : '../../assets/' . basename(OPTIONAL_COVER);
        $guidePath = $relative === 'README.md' ? 'docs/langs/ru/getting-started.md' : 'getting-started.md';
        $readme = "# Maintainer heading\n\n"
            . "  ![Edited [alt] text]( <$coverPath> \"Cover\" )  \n\n"
            . "<!-- skeleton-overview:start -->  \nSynthetic template overview.\n\n<!-- skeleton-overview:end -->\n\n"
            . $prose
            . "<!-- skeleton-clone:start -->\nSynthetic clone instructions.\n<!-- skeleton-clone:end -->\n\n"
            . "- [Custom guide]($guidePath)\n\n<p align=\"center\">\n  Custom CTA.\n</p>\n"
            . "\n$image\n\n$similar\n\n$link\n";
        if ($relative === 'docs/langs/de/README.md') {
            $readme = (string) preg_replace('/^.*php-project-skeleton-readme-cover\.png.*\R/m', '', $readme);
        } elseif ($relative === 'docs/langs/en/README.md') {
            $readme = (string) preg_replace('/^.*php-project-skeleton-readme-cover\.png.*$/m', "<!-- skeleton-cover:start -->\n$0\n<!-- skeleton-cover:end -->", $readme);
            $readme = str_replace("\n", "\r\n", $readme);
        }

        changeFixtureFile($fixture, $relative, $readme);
        $sources[$relative] = $readme;
    }

    $unmarked = 'docs/langs/de/README.md';
    $sources[$unmarked] = (string) preg_replace('/^<!-- skeleton-(?:overview|clone):(?:start|end) -->[ \t]*\R/m', '', $sources[$unmarked]);
    changeFixtureFile($fixture, $unmarked, $sources[$unmarked]);

    $guide = 'docs/langs/en/getting-started.md';
    $initialChecks = '# Maintainer CI follow-up: master is an example, and Template initialization is a historical label.';
    $sources[$guide] .= "\n" . $initialChecks . "\n";
    changeFixtureFile($fixture, $guide, $sources[$guide]);

    $contributing = 'docs/langs/en/CONTRIBUTING.md';
    $sources[$contributing] .= "\n" . $prose;
    changeFixtureFile($fixture, $contributing, $sources[$contributing]);

    $security = 'docs/langs/en/SECURITY.md';
    $reporting = "\n## Private reporting\n\n" . $prose;
    $sources[$security] = str_contains($sources[$security], '<!-- skeleton-security:end -->')
        ? str_replace('<!-- skeleton-security:end -->', $reporting . '<!-- skeleton-security:end -->', $sources[$security])
        : $sources[$security] . $reporting;
    changeFixtureFile($fixture, $security, $sources[$security]);

    foreach (['.php-cs-fixer.dist.php', 'phpstan.neon.dist', '.github/workflows/ci.yml', 'src/Example.php'] as $relative) {
        $sources[$relative] .= "\n# Maintainer comment @@USER@@.\n";
        changeFixtureFile($fixture, $relative, $sources[$relative]);
    }

    $fixer = '.php-cs-fixer.dist.php';
    $sources[$fixer] = str_replace(", __DIR__ . '/tools'", ",\n        __DIR__ . '/tools'", $sources[$fixer]);
    changeFixtureFile($fixture, $fixer, $sources[$fixer]);

    $funding = '.github/FUNDING.yml';
    $sources[$funding] = "custom: ['https://example.test/maintainer']\n# Changed funding.\n";
    changeFixtureFile($fixture, $funding, $sources[$funding]);
    $composer = decoded($sources['composer.json']);
    $composer['extra'] = ['note' => '@@USER@@'];
    $composer['keywords'] = ['php', 'composer', 'skeleton', 'template', 'maintainer'];
    $composer['support'] = ['email' => 'team@example.test'] + (array) $composer['support'];
    $composer['autoload'] = ['files' => ['src/Example.php']] + (array) $composer['autoload'];
    $sources['composer.json'] = json_encode($composer, JSON_THROW_ON_ERROR);
    changeFixtureFile($fixture, 'composer.json', $sources['composer.json']);

    $before = $fixture->snapshot();
    invoke($fixture, [...DEFAULT_ARGS, '--branch=next'], 0, 'No files changed.');
    requireCondition($fixture->snapshot() === $before, 'Preview modified edited source files.');
    invoke($fixture, [...DEFAULT_ARGS, '--branch=next', '--apply'], 0, 'Initialization applied.');

    $tokens = smokeTokens();
    $tokens['@@BRANCH@@'] = 'next';
    verifyDerived($fixture, $sources, $tokens, 'A sample project.', false);
    foreach ($readmes as $relative => $overview) {
        $readme = readSource($fixture->root, $relative);
        if ($relative === 'docs/langs/en/README.md') {
            requireCondition(!str_contains(str_replace("\r\n", '', $readme), "\n"), 'CRLF README contains mixed line endings.');
            $readme = str_replace("\r\n", "\n", $readme);
        }

        requireCondition(str_starts_with($readme, "# Maintainer heading\n")
            && str_contains($readme, $prose) && str_contains($readme, $image)
            && str_contains($readme, 'Custom CTA.') && str_contains($readme, $similar)
            && str_contains($readme, $expectedLink), 'Maintainer README text lost in ' . $relative);
        requireCondition(
            $relative === $unmarked ? str_contains($readme, 'Synthetic template overview.')
            : str_contains($readme, $overview) && !str_contains($readme, 'Synthetic template overview.'),
            'Unexpected overview in ' . $relative,
        );
    }

    foreach ([$guide => $initialChecks, $contributing => $prose, $security => "## Private reporting\n\n" . $prose,
        '.php-cs-fixer.dist.php' => '# Maintainer comment @@USER@@.', 'phpstan.neon.dist' => '# Maintainer comment @@USER@@.',
        '.github/workflows/ci.yml' => '# Maintainer comment @@USER@@.', 'src/Example.php' => '# Maintainer comment @@USER@@.'] as $relative => $expected) {
        requireCondition(str_contains(readSource($fixture->root, $relative), $expected), 'Lost a live source edit in ' . $relative);
    }

    echo "PASS live source edits, all README locales, CRLF, optional cover comments, unmarked sections and edited funding\n";
}

/** @param array<string, string> $sources */
function testRejections(Fixture $fixture, array $sources): void
{
    $before = $fixture->snapshot();
    foreach ([
        ['--apply'], ['--help', '--apply'], ['--unknown=value'], ['--repo'], ['--repo='],
        [...DEFAULT_ARGS, '--repo=duplicate'], [...DEFAULT_ARGS, '--apply', '--apply'],
        ['--repo=../escape', DEFAULT_ARGS[1]], ['--repo=abc\\path', DEFAULT_ARGS[1]],
        ['--repo=abc..def', DEFAULT_ARGS[1]], ['--repo=php-project-skeleton', DEFAULT_ARGS[1]],
        ['--repo=123-name', DEFAULT_ARGS[1]], ['--owner=123-owner', ...DEFAULT_ARGS],
        [...DEFAULT_ARGS, '--owner=a--b'],
        [...DEFAULT_ARGS, '--package=yaleksandr89/php-project-skeleton'], [...DEFAULT_ARGS, '--package=domain/_unsafe'],
        [...DEFAULT_ARGS, '--namespace=Yaleksandr\\PHPprojectskeleton'], [...DEFAULT_ARGS, '--namespace=Demo\\\\Nested'],
        [...DEFAULT_ARGS, '--namespace=namespace\\Demo'], [...DEFAULT_ARGS, '--namespace=Demo\\9Thing'],
        [...DEFAULT_ARGS, '--branch=../topic'], [...DEFAULT_ARGS, "--branch=main'"], [...DEFAULT_ARGS, '--branch=foo/bar'],
        [...DEFAULT_ARGS, '--branch=foo..bar'], [...DEFAULT_ARGS, '--branch=main.lock'], [...DEFAULT_ARGS, '--branch=HEAD'],
        [...DEFAULT_ARGS, '--branch=' . str_repeat('0', 40)],
        [...DEFAULT_ARGS, '--display=## unsafe'], [...DEFAULT_ARGS, "--display=bad\tname"],
        [DEFAULT_ARGS[0], "--description=bad\nline"], [DEFAULT_ARGS[0], '--description=' . str_repeat('x', 513)],
    ] as $args) {
        invoke($fixture, $args, 1, 'Initialization failed:');
        requireCondition($fixture->snapshot() === $before, 'Rejected option changed fixture.');
    }

    invoke($fixture, ['--repo=123-name', DEFAULT_ARGS[1], '--namespace=Demo\\NumericPackage'], 0, 'No files changed.');

    $mapPath = 'tools/initialization-map.json';
    $originalMap = $sources[$mapPath];
    $map = decoded($originalMap);
    $locales = (array) $map['locales'];
    /** @param array<string, string|null> $fields */
    $localeEdit = static fn(string $locale, array $fields): array => ['locales' => array_replace(
        $locales,
        [$locale => array_replace((array) $locales[$locale], $fields)],
    )];
    foreach ([
        [['schema' => 1], 'Invalid initialization map'],
        [['../escape' => 'untrusted path'], 'Invalid initialization map'],
        [['locales' => $locales + ['extra' => []]], 'Invalid initialization map'],
        [['locales' => array_diff_key($locales, ['en' => true])], 'Invalid initialization map'],
        [$localeEdit('ru', ['extra' => 'extra field']), 'Invalid initialization map'],
        [$localeEdit('de', ['overview' => null]), 'Invalid initialization map'],
        [$localeEdit('es', ['clone' => '@@UNKNOWN@@']), 'Unexpected token'],
        [$localeEdit('fr', ['quickStart' => str_repeat('x', 2049)]), 'Invalid initialization map'],
    ] as [$changes, $message]) {
        changeFixtureFile($fixture, $mapPath, json_encode(array_replace($map, $changes), JSON_THROW_ON_ERROR));
        expectUnchangedFailure($fixture, $message);
    }

    changeFixtureFile($fixture, $mapPath, $originalMap);
    $workflow = '.github/workflows/ci.yml';
    foreach ([
        str_replace('  # skeleton-only:end', '  other_job:' . "\n    runs-on: ubuntu-latest\n  # skeleton-only:end", $sources[$workflow]),
        str_replace('  runtime:', "  runtime:\n    needs:\n      - 'template'", $sources[$workflow]),
        str_replace('  # skeleton-only:start', '  # missing start', $sources[$workflow]),
        str_replace('  # skeleton-only:end', "  # skeleton-only:end\n    stray: true", $sources[$workflow]),
    ] as $invalidWorkflow) {
        changeFixtureFile($fixture, $workflow, $invalidWorkflow);
        expectUnchangedFailure($fixture, 'template');
    }

    changeFixtureFile($fixture, $workflow, $sources[$workflow]);
    changeFixtureFile($fixture, 'README.md', "# Synthetic README\n\n<!-- skeleton-clone:start -->\nUnclosed section.\n");
    expectUnchangedFailure($fixture, 'Missing or ambiguous template section');
    changeFixtureFile($fixture, 'README.md', $sources['README.md']);
    $composer = decoded($sources['composer.json']);
    $composer['autoload'] = ['psr-4' => 'invalid'];
    changeFixtureFile($fixture, 'composer.json', json_encode($composer, JSON_THROW_ON_ERROR));
    expectUnchangedFailure($fixture, 'Missing or conflicting Composer PSR-4 mapping');
    changeFixtureFile($fixture, 'composer.json', $sources['composer.json']);

    $fixture->remove('tests/ExampleTest.php');
    expectUnchangedFailure($fixture, 'Missing, linked or unsafe path');
    $fixture->directory('vendor');
    expectUnchangedFailure($fixture, 'vendor already exists');

    echo "PASS malformed input, reserved identities, map/path escapes, unknown tokens, ambiguous sections, invalid metadata, missing target and vendor rejection\n";
}

function changeFixtureFile(Fixture $fixture, string $relative, string $data): void
{
    requireCondition(file_put_contents($fixture->root . '/' . $relative, $data) === strlen($data), 'Cannot update synthetic file: ' . $relative);
}

function expectUnchangedFailure(Fixture $fixture, string $message): void
{
    $before = $fixture->snapshot();
    invoke($fixture, [...DEFAULT_ARGS, '--apply'], 1, $message);
    requireCondition($fixture->snapshot() === $before, 'Rejection changed the fixture: ' . $message);
}

function skipped(string $case): void
{
    $error = error_get_last();
    echo 'SKIP ' . $case . ' — ' . ($error['message'] ?? 'filesystem operation unavailable') . PHP_EOL;
}

/** @param array<string, string> $sources */
function testLinks(Fixture $fixture, Fixture $outside, array $sources): void
{
    $relative = 'src/Example.php';
    $fixture->remove($relative);
    $outside->add($relative, $sources[$relative]);
    $target = $outside->root . '/' . $relative;
    $linked = $fixture->root . '/' . $relative;
    $before = $outside->snapshot();

    $vendor = $fixture->root . '/vendor';
    error_clear_last();
    if (@symlink($outside->root, $vendor)) {
        try {
            expectUnchangedFailure($fixture, 'vendor already exists');
            echo "PASS linked vendor rejected\n";
        } finally {
            $removed = DIRECTORY_SEPARATOR === '\\' ? rmdir($vendor) : unlink($vendor);
            requireCondition($removed, 'Cannot remove synthetic vendor link.');
        }
    } else {
        skipped('vendor symlink creation');
    }

    error_clear_last();
    if (@symlink($target, $linked)) {
        expectUnchangedFailure($fixture, 'Missing, linked or unsafe path');
        $fixture->remove($relative);
        echo "PASS linked file rejected\n";
    } else {
        skipped('symlink-file creation');
    }

    $directory = $fixture->root . '/src';
    requireCondition(rmdir($directory), 'Cannot prepare ancestor link fixture.');
    error_clear_last();
    if (@symlink($outside->root . '/src', $directory)) {
        try {
            expectUnchangedFailure($fixture, 'Missing, linked or unsafe path');
            echo "PASS linked ancestor and out-of-root target rejected\n";
        } finally {
            $removed = DIRECTORY_SEPARATOR === '\\' ? rmdir($directory) : unlink($directory);
            requireCondition($removed, 'Cannot remove synthetic directory link.');
        }
    } else {
        skipped('symlink-ancestor creation');
    }

    requireCondition(mkdir($directory, 0700), 'Cannot restore synthetic src directory.');
    error_clear_last();
    if (@link($target, $linked)) {
        invoke($fixture, [...DEFAULT_ARGS, '--apply'], 0, 'Initialization applied.');
        verifyDerived($fixture, $sources, smokeTokens(), 'A sample project.', false);
        echo "PASS hard-linked original replaced without changing outside inode\n";
    } else {
        skipped('hard-link creation');
    }

    requireCondition($outside->snapshot() === $before, 'A link operation changed outside fixture bytes.');
}

function testWriteFailures(Fixture $fixture, Fixture $scratch): void
{
    if (DIRECTORY_SEPARATOR === '\\') {
        echo "SKIP POSIX staging permission failure — Windows chmod does not control directory write access\n";
    } else {
        $directory = $fixture->root . '/src';
        requireCondition(chmod($directory, 0500), 'Cannot set fixture directory permission.');
        try {
            clearstatcache(true);
            if (is_writable($directory)) {
                echo "SKIP staging permission failure — effective user can write to the read-only directory\n";
            } else {
                expectUnchangedFailure($fixture, 'Cannot create temporary replacement for src/Example.php');
                echo "PASS staging permission failure leaves original bytes and no extra files\n";
            }
        } finally {
            requireCondition(chmod($directory, 0700), 'Cannot restore fixture directory permission.');
        }
    }

    // RU: Имитируем отказ второй операции rename в отдельном тестовом процессе.
    // EN: Simulate failure of the second rename in a separate test process.
    $scratch->add('rename-failure.php', <<<'PHPFILE'
        <?php

        declare(strict_types=1);

        namespace SkeletonInitializer;

        function rename(string $source, string $target): bool
        {
            if (basename($target) === 'bug_report.yml') {
                return false;
            }

            return \rename($source, $target);
        }
        PHPFILE);
    $before = $fixture->snapshot();
    [$code, $output] = phpProcess($scratch->root, [
        '-d', 'auto_prepend_file=' . $scratch->root . '/rename-failure.php',
        $fixture->root . '/tools/initialize.php', ...DEFAULT_ARGS, '--apply',
    ]);
    requireCondition($code === 1 && str_contains($output, 'Cannot replace .github/ISSUE_TEMPLATE/bug_report.yml')
        && str_contains($output, "Changed: .github/CONTRIBUTING.md\nPending: .github/ISSUE_TEMPLATE/bug_report.yml")
        && str_contains($output, 'Temporary file cleanup: complete'), 'Unexpected partial write diagnostic: ' . $output);
    $after = $fixture->snapshot();
    $changed = 'file:.github/CONTRIBUTING.md';
    requireCondition(($before[$changed] ?? null) !== ($after[$changed] ?? null), 'First replacement did not publish.');
    unset($before[$changed], $after[$changed]);
    requireCondition($before === $after, 'Partial write touched a pending file or left a temporary file.');

    echo "PASS partial publish failure reports exact changed/pending paths and cleans staged replacements\n";
}

function testSnapshotChange(Fixture $fixture, Fixture $scratch): void
{
    // RU: Имитируем запись в следующий целевой файл после первой замены.
    // EN: Simulate an edit to the next target after the first replacement.
    $scratch->add('edit-next-target.php', <<<'PHPFILE'
        <?php

        declare(strict_types=1);

        namespace SkeletonInitializer;

        function rename(string $source, string $target): bool
        {
            $renamed = \rename($source, $target);
            if ($renamed && basename($target) === 'CONTRIBUTING.md') {
                $next = dirname($target) . '/ISSUE_TEMPLATE/bug_report.yml';
                \file_put_contents($next, "# Concurrent fixture edit.\n", FILE_APPEND);
            }

            return $renamed;
        }
        PHPFILE);
    $before = $fixture->snapshot();
    [$code, $output] = phpProcess($scratch->root, [
        '-d', 'auto_prepend_file=' . $scratch->root . '/edit-next-target.php',
        $fixture->root . '/tools/initialize.php', ...DEFAULT_ARGS, '--apply',
    ]);
    $next = '.github/ISSUE_TEMPLATE/bug_report.yml';
    requireCondition($code === 1 && str_contains($output, 'File changed after planning: ' . $next)
        && str_contains($output, "Changed: .github/CONTRIBUTING.md\nPending: " . $next)
        && str_contains($output, 'Partial initialization.'), 'Unexpected snapshot diagnostic: ' . $output);
    requireCondition(str_ends_with(readSource($fixture->root, $next), "# Concurrent fixture edit.\n"), 'Initializer overwrote the new bytes.');
    $after = $fixture->snapshot();
    unset($before['file:' . $next], $after['file:' . $next], $before['file:.github/CONTRIBUTING.md'], $after['file:.github/CONTRIBUTING.md']);
    requireCondition($before === $after, 'Snapshot rejection touched pending files or left temporary files.');

    echo "PASS snapshot comparison preserves an edit made after planning and reports partial initialization\n";
}

/** @param array<string, string> $sources */
function retainFixture(string $destination, array $sources): void
{
    $build = dirname($destination);
    if (!present($build)) {
        requireCondition(@mkdir($build, 0700) || safeNode($build, 0040000), 'Cannot create .build directory.');
    }

    requireCondition(safeNode($build, 0040000) && !present($destination), 'CI fixture location already exists or is unsafe.');
    $fixture = new Fixture($destination);
    try {
        $fixture->populate($sources);
        invoke($fixture, [...DEFAULT_ARGS, '--apply'], 0, 'Initialization applied.');
        verifyDerived($fixture, $sources, smokeTokens(), 'A sample project.', false);
        foreach (REMOVALS as $relative) {
            $fixture->remove($relative);
        }

        if (isset($sources[OPTIONAL_COVER])) {
            $fixture->remove(OPTIONAL_COVER);
        }

        requireCondition(rmdir($destination . '/tools'), 'Cannot remove empty fixture tools directory.');
    } catch (Throwable $failure) {
        $fixture->cleanup();

        throw $failure;
    }

    echo 'PASS retained CI fixture at ' . $destination . PHP_EOL;
}

/** @param list<string> $arguments */
function run(array $arguments): void
{
    if ($arguments !== [] && $arguments !== ['--keep-ci-fixture']) {
        throw new RuntimeException('Usage: php tools/test-initializer.php [--keep-ci-fixture]');
    }

    $root = realpath(dirname(__DIR__));
    $temp = realpath(sys_get_temp_dir());
    if ($root === false || $temp === false) {
        throw new RuntimeException('Cannot resolve template or temporary directory.');
    }

    $root = normalPath($root);
    $destination = $root . '/.build/initializer-smoke';
    if ($arguments !== [] && present($destination)) {
        throw new RuntimeException('CI fixture destination already exists: ' . $destination);
    }

    $sources = sourceFiles($root);
    $scratchRoot = normalPath($temp) . '/php-project-initializer-' . bin2hex(random_bytes(16));
    $scratch = new Fixture($scratchRoot);
    $fixtures = [];
    try {
        foreach (['defaults', 'interactive', 'overrides', 'live-source', 'rejections', 'links', 'outside', 'write-failure', 'snapshot-change'] as $name) {
            $fixtures[$name] = new Fixture($scratchRoot . '/' . $name);
            if ($name !== 'outside') {
                $fixtures[$name]->populate($sources);
            }
        }

        testDefault($fixtures['defaults'], $sources);
        testInteractive($fixtures['interactive'], $sources);
        testOverrides($fixtures['overrides'], $sources);
        testLiveSource($fixtures['live-source'], $sources);
        testRejections($fixtures['rejections'], $sources);
        testLinks($fixtures['links'], $fixtures['outside'], $sources);
        testWriteFailures($fixtures['write-failure'], $scratch);
        testSnapshotChange($fixtures['snapshot-change'], $scratch);
        if ($arguments !== []) {
            retainFixture($destination, $sources);
        }
    } finally {
        $cleanupFailures = [];
        foreach ([...array_reverse($fixtures), $scratch] as $fixture) {
            try {
                $fixture->cleanup();
            } catch (Throwable $failure) {
                $cleanupFailures[] = $failure->getMessage();
            }
        }

        requireCondition($cleanupFailures === [], implode("\n", $cleanupFailures));
    }
}

if (PHP_SAPI === 'cli' && isset($argv)) {
    try {
        run(array_slice($argv, 1));
    } catch (Throwable $failure) {
        fwrite(STDERR, 'Initializer tests failed: ' . $failure->getMessage() . PHP_EOL);
        exit(1);
    }
}
