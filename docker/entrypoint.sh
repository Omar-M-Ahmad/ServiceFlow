#!/bin/sh
set -eu

cd /var/www/html
PORT="${PORT:-10000}"

if [ "$PORT" != "10000" ]; then
    sed -i "s/10000/$PORT/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database
touch database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database
chmod -R ug+rwX storage bootstrap/cache database

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
fi

su -s /bin/sh -c 'php artisan package:discover --ansi && php artisan config:clear && php artisan migrate:fresh --force --seed && php artisan config:cache' www-data

exec apache2-foreground
