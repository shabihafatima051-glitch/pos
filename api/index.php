<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Ensure writable directories in /tmp for serverless environment
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Copy SQLite database to /tmp if using sqlite and database file exists
$sqliteDb = __DIR__ . '/../database/database.sqlite';
if (!file_exists('/tmp/database.sqlite') && file_exists($sqliteDb)) {
    copy($sqliteDb, '/tmp/database.sqlite');
}

if (isset($_GET['debug_server'])) { header('Content-Type: text/plain'); print_r($_SERVER); exit; }
try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<h1>Error</h1><p>" . htmlspecialchars($e->getMessage()) . "</p><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}