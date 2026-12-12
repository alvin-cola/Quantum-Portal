#!/bin/bash
# Runs ON the EC2 instance, started by GitHub Actions through SSM Run Command.
# Activates an already-extracted release with zero manual steps.
#
# Usage: remote-deploy.sh <release_dir> <sha> <version> <app_url> <resources_bucket> <resources_url> <param_prefix> <region>
#
# If any step fails before the symlink switch, the previous release keeps
# serving traffic, so a broken build never replaces a working one.
set -euo pipefail

RELEASE_DIR="$1"; SHA="$2"; VERSION="$3"; APP_URL="$4"
RESOURCES_BUCKET="$5"; RESOURCES_URL="$6"; PARAM_PREFIX="$7"; REGION="$8"

BASE=/var/www/portal
SHARED="$BASE/shared"
AWS="$(command -v aws || echo /snap/bin/aws)"

echo "==> Waiting for server bootstrap to finish"
for _ in $(seq 1 60); do
  [ -f "$BASE/.bootstrap-complete" ] && break
  sleep 10
done
[ -f "$BASE/.bootstrap-complete" ] || { echo "Server bootstrap did not finish"; exit 1; }

param() {
  "$AWS" ssm get-parameter --region "$REGION" --with-decryption --name "$PARAM_PREFIX/$1" --query Parameter.Value --output text
}

echo "==> Writing environment file"
APP_KEY="$(param app_key)"
ADMIN_PASSWORD="$(param admin_password)"
ADMIN_EMAIL="$(param admin_email)"

umask 077
cat > "$SHARED/.env" <<ENV
APP_NAME="Quantum Portal"
APP_ENV=production
APP_KEY=$APP_KEY
APP_DEBUG=false
APP_URL=$APP_URL
APP_VERSION=$VERSION
BUILD_SHA=$SHA
BUILD_TIME="$(date -u +'%Y-%m-%d %H:%M UTC')"
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning
DB_CONNECTION=sqlite
DB_DATABASE=$SHARED/database/database.sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
AWS_DEFAULT_REGION=$REGION
RESOURCES_DISK=resources
RESOURCES_BUCKET=$RESOURCES_BUCKET
RESOURCES_URL=$RESOURCES_URL
ADMIN_EMAIL=$ADMIN_EMAIL
ADMIN_PASSWORD=$ADMIN_PASSWORD
ENV
chown www-data:www-data "$SHARED/.env"
chmod 640 "$SHARED/.env"
umask 022

echo "==> Linking shared files into $RELEASE_DIR"
rm -rf "$RELEASE_DIR/storage"
ln -sfn "$SHARED/storage" "$RELEASE_DIR/storage"
ln -sfn "$SHARED/.env" "$RELEASE_DIR/.env"
mkdir -p "$RELEASE_DIR/bootstrap/cache"
chown -R www-data:www-data "$RELEASE_DIR"

cd "$RELEASE_DIR"
artisan() { sudo -u www-data php artisan "$@"; }

echo "==> Migrating database and seeding admin"
artisan migrate --force
artisan db:seed --force

echo "==> Caching configuration"
artisan config:cache
artisan route:cache
artisan view:cache

echo "==> Switching current release"
ln -sfn "$RELEASE_DIR" "$BASE/current.new"
mv -Tf "$BASE/current.new" "$BASE/current"
systemctl reload php8.3-fpm
systemctl reload nginx

echo "==> Removing old releases (keeping 3)"
ls -1dt "$BASE"/releases/*/ | tail -n +4 | xargs -r rm -rf

echo "==> Deployed $VERSION ($SHA)"
