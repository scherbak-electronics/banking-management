#!/usr/bin/env sh

set -eu

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
    echo "Created .env from .env.example"
fi

composer install --no-interaction --prefer-dist

if ! grep -Eq '^APP_KEY=base64:.+' .env; then
    php artisan key:generate --force --no-interaction
fi

php artisan migrate --force --no-interaction
php artisan optimize:clear --no-interaction
