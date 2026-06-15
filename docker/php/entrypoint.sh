#!/bin/sh
set -e

echo ">> Starting matrix container..."

if [ -f /var/www/composer.json ]; then
    echo ">> Installing composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -f /var/www/artisan ]; then
    echo ">> Running Laravel optimizations..."
    php artisan config:clear || true
    php artisan cache:clear || true
    php artisan route:clear || true
    php artisan view:clear || true

    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

chown -R www-data:www-data /var/www || true
chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

echo ">> Container is ready."

exec "$@"
