#!/bin/sh
# copies the current (patched) source tree into the PHP 8.5 docroot, keeps the installation's config files
cd "$(dirname "$0")"
cp -a ../webEdition/. data/www85/webEdition/
cp -a ../setup.php data/www85/ 2>/dev/null || true
echo "synced to data/www85"
