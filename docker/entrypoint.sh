#!/usr/bin/env sh
set -eu

# Render injects PORT (10000 by default). The image is built listening on
# 10000; re-point Apache if Render ever hands us a different port.
PORT="${PORT:-10000}"
if [ "$PORT" != "10000" ]; then
    sed -ri "s/Listen 10000/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -ri "s/\*:10000/*:${PORT}/" /etc/apache2/sites-available/000-default.conf
fi

# Cache config/views now that real environment variables are present.
php artisan config:cache
php artisan view:cache

# Wait for the database (TiDB/MySQL may still be starting) and migrate.
attempt=1
until php artisan migrate --force --no-interaction; do
    if [ "$attempt" -ge 5 ]; then
        echo "Database migration failed after ${attempt} attempts." >&2
        exit 1
    fi
    echo "Migration attempt ${attempt} failed, retrying in 5s..." >&2
    attempt=$((attempt + 1))
    sleep 5
done

# Seed once on the first deploy by setting RUN_SEED=true, then remove it.
# The seeder is not fully idempotent, so do not leave this on permanently.
if [ "${RUN_SEED:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

# Files written above are root-owned; hand them back to Apache's user.
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
