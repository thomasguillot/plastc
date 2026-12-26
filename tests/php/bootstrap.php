<?php
/**
 * Loads the WordPress test library with the theme, and with WooCommerce when WITH_WOOCOMMERCE is 1.
 *
 * @package Plastc
 */

$plastc_tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $plastc_tests_dir ) {
	$plastc_tests_dir = '/tmp/plastc-tests/wordpress-develop/tests/phpunit';
}
if ( ! file_exists( $plastc_tests_dir . '/includes/functions.php' ) ) {
	echo 'WordPress test library not found. Run bin/install-wordpress.sh, or set WP_TESTS_DIR.' . PHP_EOL;
	exit( 1 );
}

require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require_once $plastc_tests_dir . '/includes/functions.php';

// The roots keep the tests off the copy in wp-content/themes, which is the last archive.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- The test library reads it.
$GLOBALS['wp_tests_options'] = array(
	'template'        => basename( dirname( __DIR__, 2 ) ),
	'template_root'   => dirname( __DIR__, 3 ),
	'stylesheet'      => basename( dirname( __DIR__, 2 ) ),
	'stylesheet_root' => dirname( __DIR__, 3 ),
);

tests_add_filter(
	'muplugins_loaded',
	static function () {
		register_theme_directory( dirname( __DIR__, 3 ) );
		if ( getenv( 'WITH_WOOCOMMERCE' ) ) {
			require WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
			tests_add_filter( 'setup_theme', array( 'WC_Install', 'install' ) );
		}
	}
);

require $plastc_tests_dir . '/includes/bootstrap.php';
