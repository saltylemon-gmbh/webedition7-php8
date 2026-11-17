#!/bin/sh
# Full test cycle for one environment: fresh setup -> restore a webEdition backup -> rebuild all.
# usage (from test/): sh prepare.sh <74|85> /backup/<file>.xml.gz
# Logs go to out/<ver>-*.log, the PHP error log of the container is reset first.
set -e
V="$1"
BACKUP="$2"
export MSYS_NO_PATHCONV=1
SVC="php$V"; [ "$V" = 75 ] && SVC=php74fix; [ "$V" = 86 ] && SVC=php85export
URL="http://localhost:80$V"
mkdir -p out

dc() { docker compose exec -T "$@"; }

echo "== [$V] reset docroot site files + config"
dc "$SVC" sh -c 'cd /var/www/html && find . -mindepth 1 -maxdepth 1 ! -name webEdition ! -name setup.php -exec rm -rf {} + ;
	cd webEdition/we/include/conf && rm -f we_conf.inc.php we_conf_global.inc.php we_conf_global.inc.php.restored we_active_integrated_modules.inc.php we_conf_language.inc.php;
	cd /var/www/html/webEdition/site && find . -mindepth 1 -maxdepth 1 ! -name .htaccess -exec rm -rf {} + ;
	rm -rf /var/www/html/webEdition/we/tmp/fragments/* /var/www/html/webEdition/we/templates/* 2>/dev/null;
	find /var/www/html/webEdition/we/versions -mindepth 1 ! -name dummy -exec rm -rf {} + 2>/dev/null;
	chown -R www-data:www-data /var/www/html; > /var/log/php_errors.log'

echo "== [$V] setup"
sh install.sh "$URL" "we$V"

echo "== [$V] first backend call (completes we_conf_global.inc.php)"
curl -s -o "out/$V-login.html" -w "login page: %{http_code}\n" "$URL/webEdition/index.php"

printf '<?php\n$SERVER_NAME = "localhost";\n$_SERVER["DOCUMENT_ROOT"] = "/var/www/html";\n' | dc -u www-data "$SVC" sh -c 'cat > /var/www/html/webEdition/cli/cliConfig.php'

echo "== [$V] recover backup $BACKUP"
dc -u www-data "$SVC" php -d memory_limit=3G -d max_execution_time=0 /var/www/html/webEdition/cli/recoverBackup.php --all "$BACKUP" > "out/$V-recover.log" 2>&1 || echo "recover exit code $?"
tail -n 3 "out/$V-recover.log"

echo "== [$V] neutralize mail settings of the restored production config (never send real mails from tests)"
# the restored original is kept for an optional local export instance (not web-accessible: conf/ has a deny-all .htaccess)
dc "$SVC" sh -c "cd /var/www/html/webEdition/we/include/conf && cp -p we_conf_global.inc.php we_conf_global.inc.php.restored && sed -i \
	-e \"s/^define('WE_MAILER',.*/define('WE_MAILER', \\\"php\\\");/\" \
	-e \"s/^define('SMTP_SERVER',.*/define('SMTP_SERVER', \\\"smtp.invalid\\\");/\" \
	-e \"s/^define('SMTP_USERNAME',.*/define('SMTP_USERNAME', \\\"\\\");/\" \
	-e \"s/^define('SMTP_PASSWORD',.*/define('SMTP_PASSWORD', \\\"\\\");/\" \
	-e \"s/^define('WE_ERROR_MAIL',.*/define('WE_ERROR_MAIL', 0);/\" we_conf_global.inc.php && grep -E \"WE_MAILER|SMTP_SERVER|SMTP_PASSWORD|WE_ERROR_MAIL'\" we_conf_global.inc.php"

echo "== [$V] rebuild all"
dc -u www-data "$SVC" php -d memory_limit=3G -d max_execution_time=0 /var/www/html/webEdition/cli/rebuild.php -t all > "out/$V-rebuild.log" 2>&1 || echo "rebuild exit code $?"
tail -n 3 "out/$V-rebuild.log"

dc "$SVC" cat /var/log/php_errors.log > "out/$V-php_errors.log"
echo "== [$V] done. php_errors.log: $(wc -l < "out/$V-php_errors.log") lines"
