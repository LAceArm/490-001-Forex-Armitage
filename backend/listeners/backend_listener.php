<?php
require_once __DIR__ . '/../../lib/rabbitMQLib.inc';
require_once __DIR__ . '/../processors/request_processor.php';

chdir(__DIR__ . '/../config');

$server = new rabbitMQServer('backend_mq.ini', 'backend');
$server->process_requests('requestProcessor');
