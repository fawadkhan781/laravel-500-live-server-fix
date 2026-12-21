#!/usr/bin/env bash
# The fix: give storage/ and bootstrap/cache/ to the web server user (www-data on Ubuntu/Debian)
set -e
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
echo "Fixed: reload the site, it should return HTTP 200."
