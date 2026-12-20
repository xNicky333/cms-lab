#!/bin/bash
set -eu
cd "$(dirname "$0")/.."
docker compose exec -T wordpress sh -ec '
a2enmod headers
printf "%s\n" "ServerTokens Prod" "ServerSignature Off" > /etc/apache2/conf-enabled/sky-server.conf
printf "memory_limit=512M\nexpose_php=Off\ndisplay_errors=Off\n" > /usr/local/etc/php/conf.d/sky.ini
if ! grep -q SKYLAB wp-config.php; then
sed -i "/if (.*configExtra = getenv_docker/i /* SKYLAB */\ndefine(\"DISALLOW_FILE_EDIT\",true);\ndefine(\"WP_AUTO_UPDATE_CORE\",\"minor\");\ndefine(\"FORCE_SSL_ADMIN\",true);\ndefine(\"WP_DEBUG_DISPLAY\",false);" wp-config.php
fi
chgrp www-data wp-config.php
chmod 640 wp-config.php
php -l wp-config.php
apachectl configtest'
docker compose exec -T wordpress sh -c 'grep -q "# SKYLAB" .htaccess || { echo "# SKYLAB" >> .htaccess; cat >> .htaccess; }' < MP3/apache.conf
docker compose exec -T wordpress sh -c 'grep -qs "# SKYLAB" wp-content/uploads/.htaccess || { echo "# SKYLAB" >> wp-content/uploads/.htaccess; cat >> wp-content/uploads/.htaccess; }' < MP3/uploads.conf
docker compose restart wordpress
