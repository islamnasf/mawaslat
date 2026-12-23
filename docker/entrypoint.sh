#!/bin/sh
set -e

PORT="${PORT:-80}"

# Apache must listen on the port the platform assigns.
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# The container filesystem is ephemeral: create and seed the demo database on boot.
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    touch database/database.sqlite
    chown www-data:www-data database/database.sqlite
fi
php artisan migrate --force
php artisan storage:link >/dev/null 2>&1 || true

ADMINS=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo (int) App\Models\User::where("role", "admin")->count();')
if [ "$ADMINS" = "0" ]; then
    php artisan db:seed --force
fi

php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true

exec apache2-foreground
