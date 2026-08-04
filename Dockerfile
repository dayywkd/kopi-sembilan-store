FROM serversideup/php:8.2-fpm-nginx

# Switch to root user to install PHP extensions
USER root
RUN install-php-extensions intl

# Environment settings
ENV AUTORUN_ENABLED=true \
    PHP_OPCACHE_ENABLE=1 \
    DOCUMENT_ROOT=/var/www/html/public

# Copy application source code
COPY --chown=www-data:www-data . /var/www/html

# Install Production Dependencies without build-time scripts
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Create necessary directories & set permissions
RUN mkdir -p /var/www/html/storage/database \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/app/public \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Copy deployment startup script to ServersideUP entrypoint.d hook
COPY docker-entrypoint.sh /etc/entrypoint.d/99-init.sh
RUN chmod +x /etc/entrypoint.d/99-init.sh
