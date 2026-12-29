#!/usr/bin/env bash
#
# Installs what the tests need: WordPress with WooCommerce and Theme Check, and
# the WordPress test library. The site runs the theme from release/, so build the
# archive first.
#
# Downloads everything again when the versions below are not the ones in the folder.
#
# Needs WP-CLI and an empty MariaDB or MySQL database. Never point it at one that
# is in use: the tests empty their tables.
#
# Usage: bin/install-wordpress.sh
# PLASTC_TESTS_DIR is the folder, for this script and for every test.
# PLASTC_TESTS_PORT is the port of the site, 8889 unless set.

set -euo pipefail

wp_version="7.2"
woocommerce_version="11.4.1"
theme_check_version="20260901"

root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
target="${PLASTC_TESTS_DIR:-/tmp/plastc-tests}"
db_host="${DB_HOST:-127.0.0.1}"
db_name="${DB_NAME:-wordpress_tests}"
db_user="${DB_USER:-root}"
db_password="${DB_PASSWORD:-root}"

mkdir -p "$target"
cd "$target"

versions="WordPress $wp_version, WooCommerce $woocommerce_version, Theme Check $theme_check_version"
if [ "$(cat installed-versions.txt 2>/dev/null)" != "$versions" ]; then
	if [ ! -f installed-versions.txt ] && [ -e wordpress ]; then
		echo "$target/wordpress was not put there by this version of the script. Remove it, or set PLASTC_TESTS_DIR to another folder." >&2
		exit 1
	fi
	echo "incomplete" >installed-versions.txt
	rm -rf wordpress wordpress-develop
fi

if [ ! -d wordpress ]; then
	curl -fsSL "https://wordpress.org/wordpress-$wp_version.tar.gz" | tar -xz
fi
for plugin in "woocommerce.$woocommerce_version" "theme-check.$theme_check_version"; do
	if [ ! -d "wordpress/wp-content/plugins/${plugin%%.*}" ]; then
		curl -fsSL -o plugin.zip "https://downloads.wordpress.org/plugin/$plugin.zip"
		unzip -q plugin.zip -d wordpress/wp-content/plugins
		rm plugin.zip
	fi
done

if [ ! -d wordpress-develop ]; then
	# The tags have three parts, also for a release with two.
	[[ "$wp_version" == *.*.* ]] && wp_tag="$wp_version" || wp_tag="$wp_version.0"
	git -c advice.detachedHead=false clone --quiet --depth 1 --branch "$wp_tag" --filter=blob:none --sparse https://github.com/WordPress/wordpress-develop.git
	git -C wordpress-develop sparse-checkout set tests/phpunit/includes tests/phpunit/data
fi
echo "$versions" >installed-versions.txt

sed \
	-e "s|dirname( __FILE__ ) . '/src/'|'$target/wordpress/'|" \
	-e "s/youremptytestdbnamehere/$db_name/" \
	-e "s/yourusernamehere/$db_user/" \
	-e "s/yourpasswordhere/$db_password/" \
	-e "s/localhost/$db_host/" \
	wordpress-develop/wp-tests-config-sample.php > wordpress-develop/wp-tests-config.php

ln -sfn "$root/release/plastc" "wordpress/wp-content/themes/plastc"

# A database in a new container takes some seconds to answer. An answer that
# refuses the login or does not know the database will not change by waiting.
# DB_HOST is a host, with a port or the path of a socket after a colon.
# shellcheck disable=SC2016 # The variables are of PHP.
connect='mysqli_report( MYSQLI_REPORT_OFF );
list( $host, $at ) = explode( ":", $argv[1], 2 ) + array( 1 => "" );
$socket = str_starts_with( $at, "/" ) ? $at : null;
$port = $socket || ! $at ? null : (int) $at;
$db = mysqli_init();
$db->options( MYSQLI_OPT_CONNECT_TIMEOUT, 5 );
$db->options( MYSQLI_OPT_READ_TIMEOUT, 5 );
if ( ! @$db->real_connect( $host, $argv[2], $argv[3], $argv[4], $port, $socket ) ) {
	fwrite( STDERR, mysqli_connect_error() . PHP_EOL );
	exit( in_array( mysqli_connect_errno(), array( 1044, 1045, 1049, 1130, 1698 ), true ) ? 2 : 1 );
}'
started=""
until error="$(php -r "$connect" -- "$db_host" "$db_user" "$db_password" "$db_name" 2>&1)"; do
	status=$?
	if [ "$status" -eq 2 ]; then
		echo "The database at $db_host refuses. Check DB_HOST, DB_NAME, DB_USER and DB_PASSWORD." >&2
		echo "$error" >&2
		exit 1
	fi
	now="$(date +%s)"
	if [ -z "$started" ]; then
		started="$now"
		echo "Waiting for the database at $db_host, for up to 60 seconds."
	elif [ $((now - started)) -ge 60 ]; then
		echo "No answer from the database at $db_host after 60 seconds. Start one, or check DB_HOST." >&2
		echo "$error" >&2
		exit 1
	fi
	sleep 1
done

cd wordpress
# WooCommerce opens its setup wizard after it is activated, which would end the next command without a word.
mkdir -p wp-content/mu-plugins
echo "<?php add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );" > wp-content/mu-plugins/no-setup-wizard.php
wp config create --force --skip-check --dbhost="$db_host" --dbname="$db_name" --dbuser="$db_user" --dbpass="$db_password"
wp core install --url="http://127.0.0.1:${PLASTC_TESTS_PORT:-8889}" --title="Plastc" --admin_user=admin --admin_password=password --admin_email=admin@example.test --skip-email
wp core update-db
wp theme activate plastc
wp plugin activate woocommerce theme-check
