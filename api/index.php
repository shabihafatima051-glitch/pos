<?php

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

require __DIR__ . '/../public/index.php';
