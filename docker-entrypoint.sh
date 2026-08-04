#!/bin/sh

# Ensure SQLite database file exists on mounted volume
if [ ! -f "/var/www/html/storage/database/database.sqlite" ] || [ ! -s "/var/www/html/storage/database/database.sqlite" ]; then
    if [ -f "/var/www/html/database/database.sqlite" ] && [ -s "/var/www/html/database/database.sqlite" ]; then
        echo "--> Copying initial local SQLite database with admin accounts & product data..."
        cp /var/www/html/database/database.sqlite /var/www/html/storage/database/database.sqlite
    else
        echo "--> Creating fresh SQLite database file and seeding initial data..."
        touch /var/www/html/storage/database/database.sqlite
        chown -R www-data:www-data /var/www/html/storage
        chmod 664 /var/www/html/storage/database/database.sqlite
        php artisan migrate --force
        php artisan db:seed --force
    fi
    chown -R www-data:www-data /var/www/html/storage
    chmod 664 /var/www/html/storage/database/database.sqlite
fi

# Run safe database migrations
echo "--> Running database migrations..."
php artisan migrate --force || true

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
