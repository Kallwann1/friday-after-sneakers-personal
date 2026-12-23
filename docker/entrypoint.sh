#!/usr/bin/env bash
set -e

mkdir -p /tmp/apache2 /tmp/apache2/lock \
    storage/app/public/images \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Restore tracked dummy sneaker photos into ephemeral public storage on boot.
if [ -d database/seeders/images ]; then
    cp -n database/seeders/images/* storage/app/public/images/ || true
fi

[ -L public/storage ] || php artisan storage:link --force || true

if [ "${DB_CONNECTION}" = "sqlite" ] && [ -n "${DB_DATABASE}" ] && [ ! -f "${DB_DATABASE}" ]; then
    mkdir -p "$(dirname "${DB_DATABASE}")"
    touch "${DB_DATABASE}"
fi

php artisan migrate --force

USER_COUNT="$(php artisan tinker --execute='echo \App\Models\Users::count();' 2>/dev/null | tr -d '[:space:]' || echo 'skip')"
if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

LISTEN_PORT="${PORT:-3000}"
sed -i "s/^Listen .*/Listen ${LISTEN_PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${LISTEN_PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
