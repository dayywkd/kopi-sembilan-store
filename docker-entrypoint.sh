#!/bin/sh
set -e

# Ensure SQLite database file exists on mounted volume
if [ ! -f "/var/www/html/storage/database/database.sqlite" ]; then
    echo "--> Creating fresh SQLite database file..."
    touch /var/www/html/storage/database/database.sqlite
    chown www-data:www-data /var/www/html/storage/database/database.sqlite
    chmod 664 /var/www/html/storage/database/database.sqlite
fi

# Storage symlink
if [ ! -L "/var/www/html/public/storage" ]; then
    echo "--> Creating storage symlink..."
    php artisan storage:link || true
fi

# Performance Caching
echo "--> Optimizing Laravel caches..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec /docker-entrypoint.sh "$@"
