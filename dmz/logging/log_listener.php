<?php

require_once __DIR__ . '/../../lib/rabbitMQLib.inc';

chdir(__DIR__ . '/../config');

function saveLog($log)
{
    $timestamp = $log['timestamp'] ?? date('c');
    $source = strtoupper($log['source'] ?? 'unknown');
    $type = strtoupper($log['type'] ?? 'info');
    $message = $log['message'] ?? 'No message';

    $line = "[$timestamp] [$source] [$type] $message" . PHP_EOL;

    file_put_contents(
        "/var/log/forex/dmz.log",
        $line,
        FILE_APPEND
    );
}

$server = new rabbitMQServer('dmz_logging_mq.ini', 'logging');
$server->process_requests('saveLog');
