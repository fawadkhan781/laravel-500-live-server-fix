#!/usr/bin/env bash
# Reproduce the problem: the web server user can't write to storage/ and bootstrap/cache/
set -e
sudo chown -R root:root storage bootstrap/cache
sudo chmod -R 755 storage bootstrap/cache
echo "Broken: open the site, it now returns HTTP 500."
