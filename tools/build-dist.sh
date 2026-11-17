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
git archive --format=zip --prefix="$NAME/" -o "dist/$NAME.zip" HEAD setup.php webEdition LICENSE LICENSE.txt README.md CHANGES.md docs
git archive --format=tar.gz --prefix="$NAME/" -o "dist/$NAME.tar.gz" HEAD setup.php webEdition LICENSE LICENSE.txt README.md CHANGES.md docs
git diff --name-only --diff-filter=AM "$BASE" HEAD -- webEdition setup.php > dist/changed-files.txt
# (built from the full archive - the file list is too long for a command line on Windows)
PY=$(command -v python || command -v python3)
"$PY" - "dist/$NAME.zip" "dist/${NAME}_changed-files-only.zip" "$NAME" dist/changed-files.txt <<'PY'
import sys, zipfile
src, dst, name, lst = sys.argv[1:5]
keep = set(l.strip() for l in open(lst) if l.strip()) | {"README.md", "CHANGES.md", "docs/UPDATE.md", "LICENSE"}
with zipfile.ZipFile(src) as zi, zipfile.ZipFile(dst, "w", zipfile.ZIP_DEFLATED) as zo:
    for info in zi.infolist():
        rel = info.filename[len(name) + 1:]
        if rel in keep:
            zo.writestr(info.filename.replace(name + "/", name + "_changed-files-only/", 1), zi.read(info))
PY
(cd dist && sha256sum *.zip *.tar.gz > SHA256SUMS.txt)
ls -la dist; echo "files in changed-only package: $(wc -l < dist/changed-files.txt)"
