#!/bin/sh

# Ensure SQLite database files exist in both storage and database paths
mkdir -p /var/www/html/storage/database
if [ ! -f "/var/www/html/storage/database/database.sqlite" ] || [ ! -s "/var/www/html/storage/database/database.sqlite" ]; then
    if [ -f "/var/www/html/database/database.sqlite" ] && [ -s "/var/www/html/database/database.sqlite" ]; then
        echo "--> Copying initial local SQLite database with admin accounts & product data..."
        cp /var/www/html/database/database.sqlite /var/www/html/storage/database/database.sqlite
    else
        echo "--> Creating fresh SQLite database file..."
        touch /var/www/html/storage/database/database.sqlite
    fi
fi

if [ ! -f "/var/www/html/database/database.sqlite" ]; then
    touch /var/www/html/database/database.sqlite
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/database
chmod 664 /var/www/html/storage/database/database.sqlite /var/www/html/database/database.sqlite || true

# Run database migrations and seeds
echo "--> Running database migrations..."
php artisan migrate --force || true

echo "--> Seeding initial categories, products, coupons & admin accounts..."
php artisan db:seed --force || true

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
