#!/usr/bin/env bash
#
# Fails when a generated file is not what the scripts in bin/ write. Runs them on
# a copy of the theme, so the working folder stays as it is.
#
# Usage: bin/check-generated.sh

set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
copy="$(mktemp -d)"
trap 'rm -rf "$copy"' EXIT

generated=(theme.json styles patterns templates parts)
cp -R bin "${generated[@]}" "$copy"
python3 "$copy/bin/build-theme-json.py"
python3 "$copy/bin/build-patterns.py"

for item in "${generated[@]}"; do
	if ! diff -ru "$item" "$copy/$item"; then
		echo "$item is out of date. Edit the scripts in bin/, not their output, and run: npm run build" >&2
		exit 1
	fi
done
echo "Generated files are up to date"
