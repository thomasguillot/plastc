#!/usr/bin/env bash
#
# Fails when a generated file is not what the scripts in bin/ write, or when they
# no longer write it. Runs them on a copy of the theme without its generated
# files, so the working folder stays as it is.
#
# Usage: bin/check-generated.sh

set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
copy="$(mktemp -d)"
trap 'rm -rf "$copy"' EXIT

generated=(theme.json styles patterns templates parts)
cp -R bin "${generated[@]}" "$copy"
rm -rf "$copy/theme.json" "$copy/styles"
# The patterns written by hand. The scripts write every other one.
find "$copy/patterns" -name '*.php' ! -name 'header.php' ! -name 'checkout-header.php' ! -name 'footer.php' ! -name 'navigation-overlay.php' ! -name 'mini-cart.php' ! -name 'hidden-*' -delete
python3 "$copy/bin/build-theme-json.py"
python3 "$copy/bin/build-patterns.py"

for item in "${generated[@]}"; do
	if ! diff -ru "$item" "$copy/$item"; then
		echo "$item is out of date. Edit the scripts in bin/, not their output, run npm run build, and delete the files the scripts no longer write" >&2
		exit 1
	fi
done
echo "Generated files are up to date"
