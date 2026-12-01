<?php
require_once __DIR__ . '/../clients/log_publisher.php';

$cfg = parse_ini_file(__DIR__ . '/config/backend_mysql.ini');

if ($cfg === false) {
    error_log('Database configuration missing');
    publishLog('Database configuration missing', 'database_error');

    die("DB config missing: config/backend_mysql.ini" . PHP_EOL);
}
try{

$conn = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['name']);

if ($conn->connect_error) {
    throw new RuntimeException('Database connection failed');
}
} catch (Throwable $e) {
  error_log('Database connection failed');
  publishLog('Database connection failed','database_error');

  die("DB connection failed" . PHP_EOL);
}
?>
