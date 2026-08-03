<?php

// Access environment variables using native PHP functions before Laravel boots
$dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? 'sqlite');
$dbDatabase = getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? '/tmp/database.sqlite');

if ($dbConnection === 'sqlite') {
    if (!file_exists($dbDatabase)) {
        @mkdir(dirname($dbDatabase), 0755, true);
        @touch($dbDatabase);
    }
}

// Forward Vercel Serverless Function requests to Laravel entrypoint
require __DIR__ . '/../public/index.php';
