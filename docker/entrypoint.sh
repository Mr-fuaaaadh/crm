#!/bin/sh
set -eu
mkdir -p /var/www/html/application/cache /var/www/html/application/logs /var/www/html/temp /var/www/html/uploads
chown -R www-data:www-data /var/www/html/application/cache /var/www/html/application/logs /var/www/html/temp /var/www/html/uploads
exec "$@"
