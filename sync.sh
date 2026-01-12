#!/bin/bash
#
# Sync script for XtreamUI Direct WHMCS module
# Copies updates from WHMCS installation to this repo
#

SOURCE_SERVER="/var/www/html/billing/modules/servers/xtreamui_direct"
SOURCE_ADDON="/var/www/html/billing/modules/addons/xtreamui_direct"
DEST_DIR="$(dirname "$0")"

echo "=== XtreamUI Direct Sync ==="
echo ""

# Check source directories exist
if [ ! -d "$SOURCE_SERVER" ]; then
    echo "ERROR: Server module not found at $SOURCE_SERVER"
    exit 1
fi

if [ ! -d "$SOURCE_ADDON" ]; then
    echo "ERROR: Addon module not found at $SOURCE_ADDON"
    exit 1
fi

# Sync server module
echo "Syncing server module..."
rsync -av --delete \
    --exclude='.git' \
    --exclude='README.md' \
    --exclude='LICENSE' \
    --exclude='.gitignore' \
    "$SOURCE_SERVER/" "$DEST_DIR/servers/xtreamui_direct/"

# Sync addon module
echo ""
echo "Syncing addon module..."
rsync -av --delete \
    --exclude='.git' \
    "$SOURCE_ADDON/" "$DEST_DIR/addons/xtreamui_direct/"

echo ""
echo "=== Sync Complete ==="
echo ""
echo "Review changes with: git status"
echo "Commit with: git add -A && git commit -m 'Your message'"
