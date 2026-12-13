#!/bin/sh
set -eu
if [ ! -f .env ]; then
    cp .env.example .env
fi
composer install --prefer-dist --no-interaction --no-progress
if grep -q '^APP_KEY=$' .env; then
    php artisan key:generate
fi
php artisan migrate --no-interaction
php artisan db:seed --no-interaction
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
