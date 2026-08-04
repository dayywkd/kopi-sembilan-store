FROM serversideup/php:8.2-fpm-nginx

# Install required PHP extensions (intl, gd, zip, pdo_sqlite)
RUN install-php-extensions intl gd zip pdo_sqlite

# Environment settings
ENV AUTORUN_ENABLED=true \
    PHP_OPCACHE_ENABLE=1 \
    DOCUMENT_ROOT=/var/www/html/public

# Copy application source code
COPY --chown=www-data:www-data . /var/www/html

# Install Production Dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Create necessary directories & set permissions
RUN mkdir -p /var/www/html/storage/database \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/app/public \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Startup Entrypoint Script
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
