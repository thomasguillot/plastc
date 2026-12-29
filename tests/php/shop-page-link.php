<?php
/**
 * Stands in for the function of WooCommerce that the shop patterns call.
 *
 * @package Plastc
 */

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	/**
	 * Returns the address of the shop.
	 *
	 * @return string
	 */
	function wc_get_page_permalink() { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		return home_url( '/shop/' );
	}
}
