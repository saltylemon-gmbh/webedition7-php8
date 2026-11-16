#!/bin/sh
# Builds the upload packages from the committed state (git archive, reproducible).
# usage: sh tools/build-dist.sh            -> dist/
#   webEdition_7.0.4.0_php8-fix-<v>.zip / .tar.gz   complete package (setup.php + webEdition/ + docs)
#   webEdition_7.0.4.0_php8-fix-<v>_changed-files-only.zip   only files that differ from the original 7.0.4.0
#   SHA256SUMS.txt
set -e
cd "$(dirname "$0")/.."
V=$(sed -n "s/.*define('WE_PHP8_FIX_VERSION', '\([^']*\)').*/\1/p" webEdition/we/include/fixOldPhp.inc.php)
BASE=37fea23   # original webEdition 7.0.4.0
NAME="webEdition_7.0.4.0_php8-fix-$V"
[ -z "$(git status --porcelain -- webEdition setup.php)" ] || { echo "uncommitted changes in webEdition/ or setup.php - commit first"; exit 1; }
rm -rf dist; mkdir -p dist
git archive --format=zip --prefix="$NAME/" -o "dist/$NAME.zip" HEAD setup.php webEdition LICENSE.txt README.md CHANGES.md docs
git archive --format=tar.gz --prefix="$NAME/" -o "dist/$NAME.tar.gz" HEAD setup.php webEdition LICENSE.txt README.md CHANGES.md docs
git diff --name-only --diff-filter=AM "$BASE" HEAD -- webEdition setup.php > dist/changed-files.txt
git archive --format=zip --prefix="${NAME}_changed-files-only/" -o "dist/${NAME}_changed-files-only.zip" HEAD $(cat dist/changed-files.txt) README.md CHANGES.md docs
(cd dist && sha256sum *.zip *.tar.gz > SHA256SUMS.txt)
ls -la dist; echo "files in changed-only package: $(wc -l < dist/changed-files.txt)"
