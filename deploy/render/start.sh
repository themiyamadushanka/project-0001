#!/bin/sh
set -eu
export APP_URL="${RENDER_EXTERNAL_URL:-http://localhost}"
if [ -z "${APP_KEY:-}" ]; then
    APP_KEY=$(php -r 'echo "base64:", base64_encode(random_bytes(32));')
    export APP_KEY
fi

echo "Listen ${PORT:-10000}" > /etc/apache2/ports.conf
apache2ctl configtest
touch "$DB_DATABASE"
php artisan migrate --force --no-interaction
php artisan db:seed --class=CatalogSeeder --force --no-interaction
php deploy/render/preview.php
chown -R www-data:www-data storage bootstrap/cache database
exec apache2-foreground
