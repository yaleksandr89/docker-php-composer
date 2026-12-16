<?php
// Проверяем кадры DBGp, стек и значение на точке останова.
function requireTrue($condition)
{
    if (!$condition) {
        throw new RuntimeException('Unexpected DBGp frame or state');
    }
}
function frame($input)
{
    $length = stream_get_line($input, 10, "\0");
    requireTrue(ctype_digit($length) && $length > 0 && $length < 65536);
    $data = '';
    while (strlen($data) <= $length) {
        $chunk = fread($input, $length + 1 - strlen($data));
        requireTrue($chunk !== false && $chunk !== '');
        $data .= $chunk;
    }
    requireTrue(substr($data, -1) === "\0");
    $xml = simplexml_load_string(substr($data, 0, -1), 'SimpleXMLElement', LIBXML_NONET);
    requireTrue($xml !== false);
    return $xml;
}
function command($request)
{
    global $input, $output;
    static $id = 0;
    $parts = explode(' ', $request, 2);
    $message = $parts[0] . ' -i ' . ++$id . (isset($parts[1]) ? ' ' . $parts[1] : '') . "\0";
    while ($message !== '') {
        $written = fwrite($output, $message);
        requireTrue($written > 0);
        $message = substr($message, $written);
    }
    $xml = frame($input);
    requireTrue($xml->getName() === 'response' && (string)$xml['command'] === $parts[0]
        && (string)$xml['transaction_id'] === (string)$id && !$xml->xpath('//*[local-name()="error"]'));
    return $xml;
}
if (isset($argv[1]) && $argv[1] === 'stdio') {
    $input = STDIN;
    $output = STDOUT;
} else {
    $server = stream_socket_server('tcp://0.0.0.0:9003');
    requireTrue($server !== false);
    touch('/project/ready');
    $input = $output = stream_socket_accept($server, 12, $peer);
    requireTrue($input !== false && file_exists('/project/trigger'));
    requireTrue(explode(':', $peer)[0] === $argv[1]);
    stream_set_timeout($input, 5);
}
$uri = 'file:///project/debug-target.php';
$init = frame($input);
requireTrue($init->getName() === 'init' && (string)$init['language'] === 'PHP'
    && (string)$init['fileuri'] === $uri);
requireTrue(isset(command("breakpoint_set -t line -f $uri -n 8")['id']));
$break = command('run');
requireTrue((string)$break['status'] === 'break');
$stack = command('stack_get -d 0')->xpath('//*[local-name()="stack"]')[0];
requireTrue((string)$stack['filename'] === $uri && (int)$stack['lineno'] === 8);
$value = command('property_get -n $probe')->xpath('//*[local-name()="property"]')[0];
requireTrue((string)$value === '21');
requireTrue((string)command('run')['status'] === 'stopping');
command('stop');
fwrite(STDERR, "DBGp breakpoint 8, stack and probe OK\n");
