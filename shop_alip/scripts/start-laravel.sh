#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

mkdir -p storage/mysql-data storage/mysql-run storage/logs

if [ ! -d storage/mysql-data/mysql ]; then
    mariadb-install-db --datadir="$PWD/storage/mysql-data" --auth-root-authentication-method=normal >/dev/null
fi

if ! mariadb-admin --protocol=tcp --host=127.0.0.1 --port=3307 --user=root ping >/dev/null 2>&1; then
    mariadbd \
        --datadir="$PWD/storage/mysql-data" \
        --socket="$PWD/storage/mysql-run/mysql.sock" \
        --pid-file="$PWD/storage/mysql-run/mysql.pid" \
        --port=3307 \
        --bind-address=127.0.0.1 \
        --skip-networking=0 \
        > "$PWD/storage/logs/mysql.log" 2>&1 &
fi

for attempt in {1..30}; do
    if mariadb-admin --protocol=tcp --host=127.0.0.1 --port=3307 --user=root ping >/dev/null 2>&1; then
        break
    fi
    sleep 1
done

mariadb --protocol=tcp --host=127.0.0.1 --port=3307 --user=root -e "CREATE DATABASE IF NOT EXISTS shop_alip CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force
php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"