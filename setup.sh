#!/usr/bin/env bash
# One command from a fresh unzip to a running demo.
set -euo pipefail
cd "$(dirname "$0")"

command -v php >/dev/null || { echo "PHP 8.2+ is needed (see README.md)."; exit 1; }
command -v composer >/dev/null || { echo "Composer is needed: https://getcomposer.org"; exit 1; }
php -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' || { echo "PHP 8.2+ is needed, found $(php -r 'echo PHP_VERSION;')."; exit 1; }
php -m | grep -qi '^pdo_sqlite$' || { echo "The PHP extension pdo_sqlite is missing."; exit 1; }

composer install --no-interaction
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64:' .env || php artisan key:generate
[ -f database/database.sqlite ] || touch database/database.sqlite
php artisan migrate --seed --force

echo
echo "Ready. Start it with:  php artisan serve"
echo "Then open              http://127.0.0.1:8000/login"
