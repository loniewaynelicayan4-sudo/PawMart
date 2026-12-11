#!/bin/sh
# Container start-up: configure the port, discover packages, create tables, start Apache.
set -e

PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Render does not provide APP_KEY by default. Fall back to a random one so the app still boots,
# but set APP_KEY yourself in the dashboard so logins survive restarts.
if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "WARNING: APP_KEY is not set - using a temporary key. Set APP_KEY in your Render environment."
fi

php artisan package:discover --ansi || true

# Idempotent: creates missing tables and inserts demo data only on an empty database.
php artisan pawmart:install || echo "WARNING: database setup failed - check the DB_* environment variables."

chown -R www-data:www-data storage bootstrap/cache public/uploads

exec apache2-foreground
