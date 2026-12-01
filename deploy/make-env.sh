#!/usr/bin/env bash
# Writes ~/dispatch/.env for the server, with new random secrets (app key, database passwords).
# Usage: bash make-env.sh https://dispatch.example.com
# Refuses to overwrite an existing .env, so secrets are never replaced by accident.
set -euo pipefail
cd "$(dirname "$(readlink -f "$0")")"

url="${1:?Give the site address, e.g. https://dispatch.example.com}"
[ -e .env ] && { echo ".env already exists; not touching it."; exit 1; }

umask 077
cat > .env <<EOF
APP_NAME=Dispatch
APP_ENV=production
APP_DEBUG=false
APP_URL=${url}
APP_KEY=base64:$(openssl rand -base64 32)
APP_TIMEZONE=UTC
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning

DISPATCH_DEMO=true
DISPATCH_NOINDEX=true

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=dispatch
DB_USERNAME=dispatch
DB_PASSWORD=$(openssl rand -hex 24)
DB_ROOT_PASSWORD=$(openssl rand -hex 24)

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
MEDIA_DISK=public

MAIL_MAILER=log
MAIL_FROM_ADDRESS=newsroom@example.com
MAIL_FROM_NAME=Dispatch
EOF
echo "Wrote .env (secrets generated, readable by you only)."
