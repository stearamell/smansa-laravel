#!/bin/bash
set -e

echo "==> Installing dependencies..."
composer install --no-dev --optimize-autoloader

echo "==> Generating app key (if missing)..."
php artisan key:generate --force

echo "==> Running migrations..."
php artisan migrate --force

echo "==> Seeding database (only if empty)..."
php artisan db:seed --force

echo "==> Creating storage link..."
php artisan storage:link

echo "==> Caching config & routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Build complete!"
