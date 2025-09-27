#!/bin/bash

cp .env.example .env
php artisan passport:keys

# clear cache so that it can get new credentials
echo 'Clear Cache'

php artisan optimize:clear
php artisan cache:clear
php artisan route:cache
php artisan storage:link
chmod -R 777 storage

# Migrate and seed data into db
php artisan migrate --force
php artisan db:seed

# start server
echo "Starting server"
php-fpm &
nginx -g 'daemon off;'