<?php

// Prepare SQLite database in /tmp for Vercel Serverless Function
if (env('DB_CONNECTION') === 'sqlite') {
    $dbPath = env('DB_DATABASE', '/tmp/database.sqlite');
    if (!file_exists($dbPath)) {
        @touch($dbPath);
        // Create directory structure if needed
        @mkdir(dirname($dbPath), 0755, true);
    }
}

// Forward Vercel Serverless Function requests to Laravel entrypoint
require __DIR__ . '/../public/index.php';
