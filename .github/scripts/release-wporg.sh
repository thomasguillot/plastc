#!/usr/bin/env bash
#
# Publish a built release to the WordPress.org theme repository (SVN).
#
# Each version is a folder of its own, release/<slug>/ copied to <version>/, and
# WordPress.org never accepts a change to a published one. A version that is
# there already is left alone, so a re-run is safe.
#
# Run from the repository root, after `npm run release:archive`.
#
# Required environment:
#   WP_ORG_THEME_SLUG       WordPress.org slug; also the release/ subdirectory.
#   WP_ORG_THEME_VERSION    Version being published, e.g. 1.2.3.
#   WP_ORG_USERNAME         WordPress.org username of the theme's author (not needed for a dry run).
#   WP_ORG_PASSWORD         WordPress.org SVN password (not needed for a dry run).
# Optional:
#   WP_ORG_DRY_RUN          "true" prints the pending SVN changes and commits
#                           nothing.
#   WP_ORG_SVN_URL          Another repository, for a test.

set -euo pipefail

: "${WP_ORG_THEME_SLUG:?WP_ORG_THEME_SLUG is required}"
: "${WP_ORG_THEME_VERSION:?WP_ORG_THEME_VERSION is required}"
DRY_RUN="${WP_ORG_DRY_RUN:-false}"
if [ "$DRY_RUN" != "true" ]; then
  : "${WP_ORG_USERNAME:?WP_ORG_USERNAME is required}"
  : "${WP_ORG_PASSWORD:?WP_ORG_PASSWORD is required}"
fi

SVN_URL="${WP_ORG_SVN_URL:-https://themes.svn.wordpress.org/$WP_ORG_THEME_SLUG}"
SVN_DIR="release/svn"
BUILD_DIR="release/$WP_ORG_THEME_SLUG"
VERSION="$WP_ORG_THEME_VERSION"

if [ ! -d "$BUILD_DIR" ]; then
  echo "::error::$BUILD_DIR not found. Run release:archive before this script."
  exit 1
fi

# WordPress.org reads the version from style.css. Refuse to publish a build
# where it disagrees with the folder.
header_version=$( sed -nE 's/^Version:[[:space:]]*([^[:space:]]+).*/\1/p' "$BUILD_DIR/style.css" )
if [ "$header_version" != "$VERSION" ]; then
  echo "::error::$BUILD_DIR/style.css declares version '${header_version:-none}' but this deploy is publishing $VERSION."
  exit 1
fi

# Only a "not found" answer means the version is missing: any other failure
# (network, rate limit) must stop the run.
if ls_error=$( svn ls "$SVN_URL/$VERSION" 2>&1 >/dev/null ); then
  echo "::notice::Version $VERSION is already on WordPress.org. Nothing to commit."
  exit 0
elif ! printf '%s' "$ls_error" | grep -qE 'E200009|W160013|non-existent'; then
  echo "::error::Could not check WordPress.org for version $VERSION: $ls_error"
  exit 1
fi

# Brief pause to avoid a 429 from the WordPress.org SVN server.
sleep 3

rm -rf "$SVN_DIR"
svn checkout -q --depth empty "$SVN_URL" "$SVN_DIR"
cp -R "$BUILD_DIR" "$SVN_DIR/$VERSION"
svn add -q "$SVN_DIR/$VERSION"

echo "Pending changes (version $VERSION):"
svn stat "$SVN_DIR"

if [ "$DRY_RUN" = "true" ]; then
  echo "::notice::Dry run. Nothing was committed to WordPress.org."
  exit 0
fi

svn ci -q --non-interactive --no-auth-cache --username "$WP_ORG_USERNAME" --password "$WP_ORG_PASSWORD" -m "Deploy version $VERSION" "$SVN_DIR"
echo "::notice::Committed version $VERSION to WordPress.org."
