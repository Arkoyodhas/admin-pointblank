#!/bin/bash
# Start local test env: MariaDB + primary (8099) + replica (8097)
pgrep mysqld >/dev/null || { mkdir -p /run/mysqld; chown mysql:mysql /run/mysqld; (mysqld_safe --user=mysql > /tmp/mysql.log 2>&1 &); sleep 7; }
pgrep -f "127.0.0.1:8099" >/dev/null || (cd /app/php_site/website && PHP_CLI_SERVER_WORKERS=4 php -d session.save_path=/var/cpanel/php/sessions/ea-php83 -S 127.0.0.1:8099 /app/php_site/devtools/router.php > /tmp/phpserver.log 2>&1 &)
[ -d /app/php_site/replica_site ] && { pgrep -f "127.0.0.1:8097" >/dev/null || (cd /app/php_site/replica_site && PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8097 /app/php_site/devtools/router_replica.php > /tmp/replica.log 2>&1 &); }
sleep 1; echo started
