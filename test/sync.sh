#!/bin/sh
# Copies the current (patched) source tree into the docroots of the fixed environments
# (PHP 8.5: data/www85, PHP 7.4: data/www74fix, export instance: volume in php85export). Installation config files are kept.
cd "$(dirname "$0")"
for d in www85 www74fix; do
	mkdir -p "data/$d"
	cp -a ../webEdition/. "data/$d/webEdition/"
	cp -a ../setup.php "data/$d/"
done
echo "synced to data/www85 and data/www74fix"
# export instance: case-sensitive named volume, copied into the running container
if docker compose ps --status running --services 2>/dev/null | grep -qx php85export; then
	docker compose cp ../webEdition/. php85export:/var/www/html/webEdition/
	docker compose cp ../setup.php php85export:/var/www/html/setup.php
	MSYS_NO_PATHCONV=1 docker compose exec -T php85export chown -R www-data:www-data /var/www/html
	echo "synced to php85export (volume wwwexport)"
fi
