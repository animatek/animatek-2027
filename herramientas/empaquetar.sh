#!/bin/bash
# Hace en local el mismo zip que .github/workflows/release.yml: ./herramientas/empaquetar.sh <carpeta de salida>
set -euo pipefail
cd "$(dirname "$0")/.."
salida=$(realpath "${1:?Falta la carpeta de salida}")
version=$(sed -n 's/^Version: *//p' style.css)
zip="$salida/animatek-2027-v$version.zip"
obra=$(mktemp -d); trap 'rm -rf "$obra"' EXIT
node node_modules/vite/bin/vite.js build > /dev/null
# Solo lo que está en Git (o por añadir), más lo compilado: nada suelto de esta carpeta se cuela en el zip.
git ls-files -z --cached --others --exclude-standard | while IFS= read -rd '' f; do [ -e "$f" ] && printf '%s\0' "$f" || true; done | sort -zu | rsync -a --from0 --files-from=- . "$obra/todo/"
cp -r dist "$obra/todo/"
docker run --rm --user "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp -v "$obra/todo:/app" composer:2 install --no-dev --optimize-autoloader --quiet --ignore-platform-reqs
rsync -a --exclude-from=.distignore "$obra/todo/" "$obra/animatek-2027/"
rm -f "$zip"; (cd "$obra" && zip -rq "$zip" animatek-2027)
for f in style.css functions.php vendor/autoload_packages.php dist/.vite/manifest.json; do unzip -l "$zip" "animatek-2027/$f" > /dev/null || { echo "Falta $f en el zip"; rm "$zip"; exit 1; }; done
echo "$zip"
