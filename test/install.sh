#!/bin/sh
# Runs the webEdition tarball setup (setup.php) non-interactively against the docker test environment.
# usage (from the test/ directory): sh install.sh <base-url> <database>
# example: sh install.sh http://localhost:8085 we85
set -e
URL="$1"
DB="$2"
JAR="out/$DB.cookies"
export MSYS_NO_PATHCONV=1

req() { # step [curl args...]
	step="$1"; shift
	code=$(curl -s -c "$JAR" -b "$JAR" -o "out/$DB-step$step.html" -w '%{http_code}' "$URL/setup.php?step=$step" "$@")
	echo "step $step: HTTP $code"
	[ "$code" = 200 ] || { echo "setup failed at step $step"; exit 1; }
	if grep -qi -e "ERROR:" -e "Fatal error" "out/$DB-step$step.html"; then
		echo "setup reported an error at step $step:"
		sed -e 's/<[^>]*>/ /g' "out/$DB-step$step.html" | grep -i -o ".\{0,80\}error.\{0,160\}" | head -10
		exit 1
	fi
}

mkdir -p out; rm -f "$JAR"
docker compose exec -T db mariadb -uroot -proot -e "DROP DATABASE IF EXISTS \`$DB\`; CREATE DATABASE \`$DB\` CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci"
req 1
req 2
req 3
req 4
req 5 --data-urlencode db_host=db --data-urlencode "db_database=$DB" --data-urlencode db_tableprefix= \
	--data-urlencode db_username=root --data-urlencode db_password=root
req 6
req 7 --data-urlencode we_language=Deutsch --data-urlencode we_language_translation=Deutsch \
	--data-urlencode we_db_collation=utf8_unicode_ci
req 8
req 9
rm -f "$JAR"
echo "setup done: $URL ($DB)"
