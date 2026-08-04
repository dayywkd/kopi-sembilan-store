#!/bin/sh

# Ensure SQLite database file exists on mounted volume
if [ ! -f "/var/www/html/storage/database/database.sqlite" ]; then
    echo "--> Creating fresh SQLite database file..."
    touch /var/www/html/storage/database/database.sqlite
    chown -R www-data:www-data /var/www/html/storage
    chmod 664 /var/www/html/storage/database/database.sqlite
fi

# Discover Laravel Packages
echo "--> Discovering Laravel packages..."
php artisan package:discover --ansi || true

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
