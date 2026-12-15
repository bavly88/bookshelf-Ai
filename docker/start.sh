#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Se si usa SQLite su file, assicura che la directory esista e il file non manchi
if [ "${DB_CONNECTION:-}" = "sqlite" ] && [ -n "${DB_DATABASE:-}" ]; then
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
fi

php artisan migrate --force
php artisan db:seed --force
php artisan storage:link || true
php artisan optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT}"