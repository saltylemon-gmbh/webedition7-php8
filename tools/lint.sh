#!/bin/sh
# usage (inside a php container): sh tools/lint.sh <path>...   (default: webEdition setup.php)
# prints all lint messages incl. compile time deprecations; no output = clean
[ $# -eq 0 ] && set -- webEdition setup.php
find "$@" -name "*.php" | sort | while read f; do
  php -d error_reporting=-1 -d display_errors=stderr -l "$f" 2>&1 | grep -v -e "^No syntax errors" -e "^Errors parsing" -e "Stack trace" -e "^#0 {main}" -e "^$"
done
