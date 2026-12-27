#!/bin/bash
# Runs on the server when "Deploy HEAD Commit" is pressed in cPanel > Git Version Control.
# Works only inside this repository folder. Output: storage/logs/deploy.log
cd "$(dirname "$0")/.." || exit 1
mkdir -p storage/logs
exec > storage/logs/deploy.log 2>&1
set -e
trap 'echo "FAILED at line $LINENO"' ERR
date

PHP=/opt/cpanel/ea-php83/root/usr/bin/php
[ -x "$PHP" ] || PHP=$(command -v php)
COMPOSER_BIN=/opt/cpanel/composer/bin/composer
if [ ! -f "$COMPOSER_BIN" ]; then
    # Not installed on this server: keep an official, checksum-verified copy with this site
    COMPOSER_BIN="$PWD/storage/app/private/composer.phar"
    if [ ! -f "$COMPOSER_BIN" ]; then
        URL=https://getcomposer.org/download/latest-2.x/composer.phar
        curl -fsSL "$URL" -o "$COMPOSER_BIN.tmp"
        SUM=$(curl -fsSL "$URL.sha256sum" | cut -d' ' -f1)
        echo "$SUM  $COMPOSER_BIN.tmp" | sha256sum -c -
        mv "$COMPOSER_BIN.tmp" "$COMPOSER_BIN"
    fi
fi
export COMPOSER_HOME="${COMPOSER_HOME:-$HOME/.composer}"
"$PHP" -v | head -1

# cPanel clones into a 0700 folder; let the web server pass through to public/ without listing files
chmod 711 .. .
chmod 755 public

if [ ! -f .env ]; then
    cp .env.production.example .env
    chmod 600 .env
    echo "Created .env from the production template."
fi

"$PHP" -d memory_limit=512M "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction --no-progress
grep -q '^APP_KEY=base64:' .env || "$PHP" artisan key:generate --force

# Clear first: cached config would hide changes made to .env
"$PHP" artisan config:clear
for key in DB_DATABASE DB_USERNAME DB_PASSWORD ADMIN_EMAIL ADMIN_PASSWORD; do
    if ! grep -Eq "^$key=[\"']?[^\"' ]" .env; then
        echo "STOPPED: fill in $key in .env, then deploy again."
        exit 0
    fi
done

"$PHP" artisan migrate --force
"$PHP" artisan db:seed --force
[ -e public/storage ] || "$PHP" artisan storage:link
"$PHP" artisan cache:clear
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache
echo "DEPLOYED $(git rev-parse --short HEAD 2>/dev/null)"
