#!/usr/bin/env bash
# exit on error
set -o errexit

composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create SQLite database if not exists
touch storage/database/database.sqlite
php artisan migrate --force
php artisan db:seed --class=CitiesSeeder --force
