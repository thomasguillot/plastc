<?php
/**
 * Plugin Name: Plastc Static Export Switch
 * Description: Demo only. Lets demo/export-static.py ask for the Light style, or the site without its shop.
 *
 * It does nothing unless the request has the script's cookie, for example
 * wp_static_export=light.noshop, and it changes nothing that is saved.
 * The name starts with "wp" so that page caches leave such requests alone.
 *
 * @package Plastc
 */

if ( ! defined( 'ABSPATH' ) || ! isset( $_COOKIE['wp_static_export'] ) ) {
	return;
}

( static function () {
	$asked  = explode( '.', preg_replace( '/[^a-z.]/', '', (string) wp_unslash( $_COOKIE['wp_static_export'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Checked above, and reduced to letters.
	$wanted = array_values( array_intersect( array( 'light', 'noshop' ), $asked ) );
	if ( ! $wanted ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- Page cache plugins read it.
	}
	if ( ! headers_sent() ) {
		header( 'X-Static-Export: ' . implode( '.', $wanted ) );
	}
	add_action( 'init', 'nocache_headers' );

	// Light is what theme.json says on its own, so the saved style is left out.
	if ( in_array( 'light', $wanted, true ) ) {
		add_filter(
			'wp_theme_json_data_user',
			static function () {
				return new WP_Theme_JSON_Data( array( 'version' => 3 ), 'custom' );
			}
		);
	}

	if ( ! in_array( 'noshop', $wanted, true ) ) {
		return;
	}

	// Must-use plugins load first, so WooCommerce is never loaded for this request.
	add_filter(
		'option_active_plugins',
		static function ( $plugins ) {
			return array_values( array_diff( (array) $plugins, array( 'woocommerce/woocommerce.php' ) ) );
		}
	);

	// Its pages stay published without it.
	$shop_pages = static function () {
		$ids = array();
		foreach ( array( 'shop', 'cart', 'checkout', 'myaccount', 'refund_returns' ) as $name ) {
			$ids[] = (int) get_option( 'woocommerce_' . $name . '_page_id' );
		}
		return array_filter( $ids );
	};

	add_action(
		'pre_get_posts',
		static function ( $query ) use ( $shop_pages ) {
			$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $shop_pages() ) );
		}
	);

	add_filter(
		'render_block_core/navigation-link',
		static function ( $content, $block ) use ( $shop_pages ) {
			$id = isset( $block['attrs']['id'] ) ? (int) $block['attrs']['id'] : 0;
			return in_array( $id, $shop_pages(), true ) ? '' : $content;
		},
		10,
		2
	);
} )();
