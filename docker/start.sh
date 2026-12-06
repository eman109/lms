#!/bin/sh
set -e

#filled with the demo data every time the app starts.
rm -f database/database.sqlite
touch database/database.sqlite
php artisan migrate --force --seed
php artisan optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"