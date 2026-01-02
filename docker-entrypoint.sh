#!/bin/bash
set -e

# Run artisan commands automatically
php artisan key:generate --ansi
php artisan migrate --force
php artisan config:cache
php artisan optimize

# Start PHP-FPM
php-fpm