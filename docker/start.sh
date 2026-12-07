#!/bin/bash
set -e

echo "=== AUSHVERA Laravel Startup ==="

# ─── Create .env file from environment variables ─────────────────────────────
# Render injects env vars as system env, but Laravel needs a physical .env file
ENV_FILE="/var/www/html/.env"

# --- Determine database connection dynamically ---
RESOLVED_DB_CONNECTION=${DB_CONNECTION:-pgsql}
DATABASE_URL=${DATABASE_URL:-${DB_URL:-}}
if [ "$RESOLVED_DB_CONNECTION" = "pgsql" ] && [ -z "$DATABASE_URL" ]; then
    echo "DATABASE_URL is required. Reconnect the existing PostgreSQL database before starting." >&2
    exit 1
fi

if [ "$RESOLVED_DB_CONNECTION" = "sqlite" ]; then
    SQLITE_DATABASE=${DB_DATABASE:-/var/www/html/database/database.sqlite}
    if [ "${APP_ENV:-production}" = "production" ]; then
        if [ -z "$DB_DATABASE" ] || [ ! -s "$SQLITE_DATABASE" ]; then
            echo "Production SQLite requires DB_DATABASE pointing to the existing file on persistent storage." >&2
            exit 1
        fi
    else
        mkdir -p "$(dirname "$SQLITE_DATABASE")"
        touch "$SQLITE_DATABASE"
    fi
    DB_DATABASE_LINE="DB_DATABASE=$SQLITE_DATABASE"
else
    DB_DATABASE_LINE=""
fi

if [ "${APP_ENV:-production}" = "production" ] && [ -z "$APP_KEY" ]; then
    echo "Production requires the existing APP_KEY." >&2
    exit 1
fi

echo "Creating .env file from environment variables..."
cat > "$ENV_FILE" <<EOF
APP_NAME=${APP_NAME:-AUSHVERA}
APP_ENV=${APP_ENV:-production}
APP_KEY=${APP_KEY:-}
APP_DEBUG=${APP_DEBUG:-false}
APP_URL=${APP_URL:-https://thaaaaaaushvera.onrender.com}

LOG_CHANNEL=stderr
LOG_LEVEL=error

DB_CONNECTION=${RESOLVED_DB_CONNECTION}
DATABASE_URL=${DATABASE_URL:-}
$DB_DATABASE_LINE

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_DRIVER=database
QUEUE_CONNECTION=sync

# Social Login Support
GOOGLE_CLIENT_ID=${GOOGLE_CLIENT_ID:-}
GOOGLE_CLIENT_SECRET=${GOOGLE_CLIENT_SECRET:-}
GOOGLE_OWNER_EMAIL=${GOOGLE_OWNER_EMAIL:-}
GOOGLE_REDIRECT_URI=${GOOGLE_REDIRECT_URI:-https://thaaaaaaushvera.onrender.com/auth/google/callback}
FACEBOOK_CLIENT_ID=${FACEBOOK_CLIENT_ID:-}
FACEBOOK_CLIENT_SECRET=${FACEBOOK_CLIENT_SECRET:-}
FACEBOOK_REDIRECT_URI=${FACEBOOK_REDIRECT_URI:-https://thaaaaaaushvera.onrender.com/auth/facebook/callback}

# Payment Support
RAZORPAY_KEY=${RAZORPAY_KEY:-}
RAZORPAY_SECRET=${RAZORPAY_SECRET:-}
RAZORPAY_WEBHOOK_SECRET=${RAZORPAY_WEBHOOK_SECRET:-}

# Chatbot / AI
GEMINI_API_KEY=${GEMINI_API_KEY:-}

# Mail — use env vars from Render; default to log if not configured
MAIL_MAILER=${MAIL_MAILER:-log}
MAIL_HOST=${MAIL_HOST:-localhost}
MAIL_PORT=${MAIL_PORT:-587}
MAIL_USERNAME=${MAIL_USERNAME:-}
MAIL_PASSWORD=${MAIL_PASSWORD:-}
MAIL_ENCRYPTION=${MAIL_ENCRYPTION:-tls}
MAIL_FROM_ADDRESS=${MAIL_FROM_ADDRESS:-noreply@aushvera.com}
MAIL_FROM_NAME="AUSHVERA"

BCRYPT_ROUNDS=12
ADMIN_EMAIL=${ADMIN_EMAIL:-admin@aushvera.com}
EOF

echo ".env file created."

# ─── Generate APP_KEY if not set ─────────────────────────────────────────────
if [ -z "$APP_KEY" ]; then
    echo "Generating or fixing APP_KEY..."
    php artisan key:generate --force
fi

# ─── Storage & cache & database permissions ──────────────────────────────────
mkdir -p /var/www/html/storage/logs \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/bootstrap/cache \
         /var/www/html/public/assets/products \
         /var/www/html/public/assets/img

chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/assets
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/assets 2>/dev/null || true

if [ "$RESOLVED_DB_CONNECTION" = "sqlite" ]; then
    if [ "${APP_ENV:-production}" != "production" ]; then
        chown www-data:www-data "$(dirname "$SQLITE_DATABASE")"
    fi
    chown www-data:www-data "$SQLITE_DATABASE"
    chmod u+rw "$SQLITE_DATABASE"
    if ! runuser -u www-data -- test -w "$(dirname "$SQLITE_DATABASE")"; then
        echo "The existing SQLite directory must be writable by the application user." >&2
        exit 1
    fi
fi

# ─── Run migrations ──────────────────────────────────────────────────────────
echo "Running migrations..."
php artisan config:clear
php artisan migrate --force --no-interaction

# ─── Cache for performance ───────────────────────────────────────────────────
echo "Clearing old caches..."
php artisan config:clear 2>&1 || true
php artisan route:clear  2>&1 || true
php artisan view:clear   2>&1 || true

echo "Caching config and views..."
php artisan config:cache 2>&1 || true
php artisan view:cache   2>&1 || true
# Note: route:cache is skipped if closures exist in routes files
php artisan route:cache  2>&1 || echo "Route caching skipped (closures in routes)"

# ─── Keep-Alive Background Ping (Prevents Render Free Tier Sleep) ─────────
echo "Starting keep-alive background ping..."
(
    while true; do
        sleep 840  # 14 minutes
        curl -s -o /dev/null -w "%{http_code}" "${APP_URL:-https://thaaaaaaushvera.onrender.com}/api/health" || true
        echo "[keep-alive] Pinged at $(date)"
    done
) &
KEEPALIVE_PID=$!
echo "Keep-alive started (PID: $KEEPALIVE_PID)"

echo "=== Starting Apache ==="
exec apache2-foreground
