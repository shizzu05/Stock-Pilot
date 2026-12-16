#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on the cloud-assigned PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Link public storage & ensure permissions
php artisan storage:link --force || true
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Run database migrations when DB is configured
if [ -n "${DB_HOST}" ]; then
    php artisan migrate --force

    # Optionally seed initial accounts & sample items on first boot if SEED_ON_BOOT=true
    if [ "${SEED_ON_BOOT}" = "true" ]; then
        USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app=require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();")
        if [ "${USER_COUNT}" = "0" ]; then
            php artisan db:seed --force
        fi
    fi

    # Regenerate any missing QR SVG tags (needed on ephemeral container disks)
    php artisan stockpilot:generate-qr-codes || true
fi

# Cache configuration/routes/views cleanly in production
if [ -n "${APP_KEY}" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec apache2-foreground
