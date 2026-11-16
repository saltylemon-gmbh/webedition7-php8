#!/bin/sh
# usage (inside php container): sh tools/lint.sh <dir>  -> prints all lint messages incl. deprecations
cd "${1:-.}"
find . -name "*.php" | sort | while read f; do
  php -d error_reporting=-1 -d display_errors=stderr -l "$f" 2>&1 | grep -v -e "^No syntax errors" -e "^Errors parsing" -e "Stack trace" -e "^#0 {main}" -e "^$"
done
