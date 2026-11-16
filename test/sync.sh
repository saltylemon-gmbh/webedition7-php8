#!/bin/sh
# Copies the current (patched) source tree into the docroots of the fixed environments
# (PHP 8.5: data/www85, PHP 7.4: data/www74fix). Installation config files are kept.
cd "$(dirname "$0")"
for d in www85 www74fix; do
	mkdir -p "data/$d"
	cp -a ../webEdition/. "data/$d/webEdition/"
	cp -a ../setup.php "data/$d/"
done
echo "synced to data/www85 and data/www74fix"
