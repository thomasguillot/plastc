<?php
/**
 * WooCommerce support. Loaded only when WooCommerce is active.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_woocommerce_setup' ) ) :
	/**
	 * Declares WooCommerce support and loads the shop styles in the editors.
	 *
	 * The gallery features (zoom, lightbox, slider) are not declared here:
	 * WooCommerce adds them to every block theme.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_woocommerce_setup() {
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 1000,
				'product_grid'          => array(
					'default_columns' => 3,
					'default_rows'    => 4,
				),
			)
		);

		add_editor_style( 'assets/css/woocommerce.css' );
	}
endif;
add_action( 'after_setup_theme', 'plastc_woocommerce_setup' );

if ( ! function_exists( 'plastc_woocommerce_enqueue_styles' ) ) :
	/**
	 * Enqueues the shop stylesheet after the theme's own.
	 *
	 * It loads on every page, because the header has the cart on every page
	 * and product blocks can be anywhere.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_woocommerce_enqueue_styles() {
		wp_enqueue_style(
			'plastc-woocommerce',
			get_parent_theme_file_uri( 'assets/css/woocommerce.css' ),
			array( 'plastc-style' ),
			wp_get_theme( get_template() )->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'plastc_woocommerce_enqueue_styles', 20 );

if ( ! function_exists( 'plastc_unhook_header_blocks' ) ) :
	/**
	 * Stops WooCommerce from adding its account link after the menu.
	 *
	 * The theme's header has its own account key and cart key.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string[] $hooked_blocks Blocks to insert at this place.
	 * @return string[] The list without the two header blocks.
	 */
	function plastc_unhook_header_blocks( $hooked_blocks ) {
		return array_values( array_diff( $hooked_blocks, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) ) );
	}
endif;
add_filter( 'hooked_block_types', 'plastc_unhook_header_blocks', 20 );

// The single product template has a block for upsells, so the classic list would repeat them.
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

if ( ! function_exists( 'plastc_exclude_shop_utility_pages' ) ) :
	/**
	 * Leaves the cart, checkout and account pages out of a list of pages.
	 *
	 * The terms and refund pages go too when they are set. The shop page stays.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Post[] $pages Pages.
	 * @return WP_Post[] Pages without the utility ones.
	 */
	function plastc_exclude_shop_utility_pages( $pages ) {
		$utility = array();
		foreach ( array( 'cart', 'checkout', 'myaccount', 'terms', 'refund_returns' ) as $name ) {
			$utility[] = wc_get_page_id( $name );
		}

		return array_values(
			array_filter(
				$pages,
				static function ( $page ) use ( $utility ) {
					return ! in_array( (int) $page->ID, $utility, true );
				}
			)
		);
	}
endif;

if ( ! function_exists( 'plastc_page_list_without_utility_pages' ) ) :
	/**
	 * Filters the pages only while the Page List block renders.
	 *
	 * The block takes no list of pages to leave out, and the Navigation block
	 * renders it directly, so its render callback is wrapped.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array  $args Block type arguments.
	 * @param string $name Block type name.
	 * @return array Block type arguments.
	 */
	function plastc_page_list_without_utility_pages( $args, $name ) {
		if ( 'core/page-list' !== $name || empty( $args['render_callback'] ) ) {
			return $args;
		}

		$render                  = $args['render_callback'];
		$args['render_callback'] = static function ( ...$params ) use ( $render ) {
			add_filter( 'get_pages', 'plastc_exclude_shop_utility_pages' );
			$output = call_user_func_array( $render, $params );
			remove_filter( 'get_pages', 'plastc_exclude_shop_utility_pages' );

			return $output;
		};

		return $args;
	}
endif;
add_filter( 'register_block_type_args', 'plastc_page_list_without_utility_pages', 10, 2 );

if ( ! function_exists( 'plastc_account_dashboard' ) ) :
	/**
	 * Opens the account dashboard with a readout of the customer's orders.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_account_dashboard() {
		$orders = wc_get_orders(
			array(
				'customer' => get_current_user_id(),
				'limit'    => 1,
				'orderby'  => 'date',
				'order'    => 'DESC',
			)
		);

		if ( ! $orders ) {
			printf(
				'<div class="wp-block-group is-style-alert"><p><strong>%1$s</strong></p><p>%2$s</p></div><div class="plastc-account-keys"><a class="button wp-element-button" href="%3$s">%4$s</a></div>',
				esc_html__( 'No orders yet', 'plastc' ),
				esc_html__( 'Your orders and their status show up here.', 'plastc' ),
				esc_url( wc_get_page_permalink( 'shop' ) ),
				esc_html__( 'Go to the shop', 'plastc' )
			);
			return;
		}

		$order = $orders[0];
		$cells = array(
			__( 'Orders', 'plastc' )     => number_format_i18n( wc_get_customer_order_count( get_current_user_id() ) ),
			__( 'Last order', 'plastc' ) => '#' . $order->get_order_number(),
			__( 'Status', 'plastc' )     => wc_get_order_status_name( $order->get_status() ),
			__( 'Total', 'plastc' )      => wp_strip_all_tags( wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) ) ),
		);

		echo '<div class="wp-block-group is-style-lcd"><dl class="plastc-account-readout">';
		foreach ( $cells as $label => $value ) {
			printf( '<div><dt>%1$s</dt><dd>%2$s</dd></div>', esc_html( $label ), esc_html( html_entity_decode( $value, ENT_QUOTES, get_bloginfo( 'charset' ) ) ) );
		}
		printf(
			'</dl></div><div class="plastc-account-keys"><a class="button wp-element-button" href="%1$s">%2$s</a><a class="button wp-element-button" href="%3$s">%4$s</a></div>',
			esc_url( $order->get_view_order_url() ),
			esc_html__( 'View last order', 'plastc' ),
			esc_url( wc_get_account_endpoint_url( 'orders' ) ),
			esc_html__( 'All orders', 'plastc' )
		);
	}
endif;
add_action( 'woocommerce_account_dashboard', 'plastc_account_dashboard' );
