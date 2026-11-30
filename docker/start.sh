#!/usr/bin/env bash
set -e

# Create .env from .env.example if missing
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate APP_KEY if empty
if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

# Default to SQLite on single-container free hosting if DB_HOST is not provided
if [ -z "$DB_HOST" ]; then
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
    chown -R www-data:www-data /var/www/html/database
    export DB_CONNECTION=sqlite
    export DB_DATABASE=/var/www/html/database/database.sqlite
fi

# Ensure Apache listens on $PORT if provided by hosting (e.g., Render)
if [ -n "$PORT" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

php artisan migrate --force --seed
php artisan config:clear
php artisan view:clear

exec apache2-foreground
