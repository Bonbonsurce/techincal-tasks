#!/bin/sh
set -e

if [ ! -f /app/database/database.sqlite ]; then
    touch /app/database/database.sqlite
    php artisan migrate --seed --force
fi

exec "$@"
