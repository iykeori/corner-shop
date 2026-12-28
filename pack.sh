#!/bin/bash
# Packs the shop into one zip file, with a new secret key inside.
# Run it again whenever you change something in the shop.
#
# Usage: ./pack.sh          makes corner-shop.zip
#        ./pack.sh myshop   makes myshop.zip, with a folder "myshop" in it
set -euo pipefail
cd "$(dirname "$0")"
name="${1:-corner-shop}"

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
cp -R shop "$work/$name"
rm -f "$work/$name"/bootstrap/cache/*.php "$work/$name"/storage/logs/*.log

# APP_KEY locks the visitors' cookies. Every shop needs its own
key="base64:$(openssl rand -base64 32)"
sed -i.bak "s|^APP_KEY=.*|APP_KEY=$key|" "$work/$name/.env"
rm "$work/$name/.env.bak"

rm -f "$name.zip"
(cd "$work" && zip -qr "$name.zip" "$name")
mv "$work/$name.zip" .
echo "Made $name.zip ($(du -h "$name.zip" | cut -f1))"
