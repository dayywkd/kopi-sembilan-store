<?php

// Access environment variables using native PHP functions before Laravel boots
$dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? 'sqlite');
$dbDatabase = getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? '/tmp/database.sqlite');

if ($dbConnection === 'sqlite') {
    $dbDir = dirname($dbDatabase);
    if (!file_exists($dbDir)) {
        @mkdir($dbDir, 0755, true);
    }

    $bundledDb = __DIR__ . '/../database/database.sqlite';
    if (file_exists($bundledDb) && filesize($bundledDb) > 0 && (!file_exists($dbDatabase) || filesize($dbDatabase) === 0)) {
        @copy($bundledDb, $dbDatabase);
    } else if (!file_exists($dbDatabase)) {
        @touch($dbDatabase);
    }
}

// Prepare required temporary storage directories for Laravel Blade compilation on Vercel
$storageDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];
foreach ($storageDirs as $dir) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Forward Vercel Serverless Function requests to Laravel entrypoint
require __DIR__ . '/../public/index.php';
