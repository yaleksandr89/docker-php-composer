<?php
// Проверяем нативный CLI, возможности модулей и эффективные настройки.
function check($ok, $what)
{
    if (!$ok) {
        throw new RuntimeException("Failed: $what");
    }
}
check(PHP_SAPI === 'cli' && PHP_VERSION === getenv('PHP_VERSION')
    && PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION === $argv[1], 'CLI version');
check(getcwd() === '/project' && posix_getuid() > 0 && posix_getgid() > 0, 'identity');
foreach (['HOME', 'COMPOSER_HOME', 'COMPOSER_CACHE_DIR'] as $name) {
    check(is_writable(getenv($name)), $name);
}
check(is_writable(sys_get_temp_dir()), 'tmp');
check(getenv('COMPOSER_PROCESS_TIMEOUT') === '1200', 'timeout');
$required = 'openssl hash json ctype iconv fileinfo tokenizer readline Phar zlib bcmath bz2 curl gd gmp intl mbstring dom SimpleXML xml xmlreader xmlwriter xsl PDO mysqli pdo_mysql pgsql pdo_pgsql sqlite3 pdo_sqlite soap sockets pcntl posix sodium exif zip redis memcached imagick yaml xdebug';
foreach (explode(' ', $required) as $module) {
    check(extension_loaded($module), $module);
}
check(function_exists('opcache_get_status'), 'OPcache');
foreach ([
    'xdebug' => '3.5.3', 'redis' => '6.3.0',
    'memcached' => '3.4.0', 'imagick' => '3.8.1', 'yaml' => '2.3.0',
] as $extension => $version) {
    check(phpversion($extension) === $version, "$extension $version");
}
$zend = get_loaded_extensions(true);
// С 8.5 OPcache встроен. Порядок перечисления Zend-модулей больше не отражает загрузку из INI.
check(in_array('Zend OPcache', $zend, true) && in_array('Xdebug', $zend, true), 'Zend modules');
if (PHP_VERSION_ID < 80500) {
    check(array_search('Zend OPcache', $zend, true) < array_search('Xdebug', $zend, true), 'load order');
} else {
    check(!file_exists(ini_get('extension_dir') . '/opcache.so'), 'built-in OPcache');
}
check(gd_info()['JPEG Support'] && gd_info()['PNG Support'], 'GD');
check(!array_diff(['mysql', 'pgsql', 'sqlite'], PDO::getAvailableDrivers()), 'drivers');
$igbinary = $argv[1] !== '8.5';
check(extension_loaded('igbinary') === $igbinary, 'igbinary');
check(!$igbinary || phpversion('igbinary') === '3.2.16', 'igbinary version');
check(defined('Redis::SERIALIZER_IGBINARY') === $igbinary, 'Redis igbinary');
check((bool)Memcached::HAVE_IGBINARY === $igbinary, 'Memcached igbinary');
check((new Redis())->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP), 'Redis PHP');
check((new Memcached())->setOption(Memcached::OPT_SERIALIZER, Memcached::SERIALIZER_PHP), 'Memcached PHP');
check(PHP_BINARY === '/usr/local/bin/php' && file_get_contents(PHP_BINARY, false, null, 0, 4) === "\x7fELF", 'native PHP');
check(error_reporting() === E_ALL, 'error_reporting');
foreach ([
    'memory_limit' => '2048M', 'max_input_vars' => '5000',
    'upload_max_filesize' => '256M', 'post_max_size' => '300M',
    'max_file_uploads' => '50', 'max_execution_time' => '0',
    'max_input_time' => '-1', 'default_socket_timeout' => '120',
    'display_errors' => '1', 'log_errors' => '1', 'opcache.enable_cli' => '0',
    'opcache.jit' => 'disable', 'opcache.jit_buffer_size' => '0',
    'date.timezone' => getenv('TZ'), 'xdebug.mode' => 'develop,debug',
    'xdebug.start_with_request' => 'trigger', 'xdebug.discover_client_host' => '0',
    'xdebug.client_host' => getenv('DEBUG_HOST'), 'xdebug.client_port' => getenv('DEBUG_PORT'),
    'xdebug.log' => '',
] as $key => $value) {
    check(ini_get($key) === $value, "$key=" . var_export(ini_get($key), true));
}
echo PHP_VERSION, " CLI modules and INI OK\n";

// Даже --version импортирует рецепт из текущего каталога.
check(chdir('/opt'), 'safe diagnostics directory');
$tool = '/opt/tools/deployer';
$dep = '/usr/local/bin/dep';
exec('command -v dep', $paths, $status);
if (PHP_VERSION_ID < 80300) {
    check($status !== 0 && !file_exists($dep) && !is_link($dep)
        && !file_exists($tool) && !is_link($tool), 'unexpected Deployer');
    echo "Deployer unavailable (requires PHP 8.3+)\n";
} else {
    check($status === 0 && $paths === [$dep] && readlink($dep) === "$tool/vendor/bin/dep"
        && is_executable($dep), 'Deployer binary');
    foreach (['/usr', '/usr/local', '/usr/local/bin', '/opt', '/opt/tools', $tool,
        "$tool/composer.json", "$tool/composer.lock", "$tool/vendor", "$tool/vendor/autoload.php",
        "$tool/vendor/bin", "$tool/vendor/bin/dep"] as $path) {
        check(fileowner($path) === 0 && !is_writable($path), $path);
    }
    exec('dep --version', $version, $status);
    check($status === 0 && $version === ['Deployer 8.0.5'], 'Deployer version');
    echo $version[0], "\n";
}
