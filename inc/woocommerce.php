<?php
/**
 * WooCommerce support. Loaded only when WooCommerce is active.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_woocommerce_setup' ) ) :
	/**
	 * Declares WooCommerce support and loads the shop stylesheets in the editors.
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
					'default_columns' => 2,
					'default_rows'    => 4,
				),
			)
		);

		add_editor_style(
			array(
				'assets/css/woocommerce.css',
				'assets/css/woocommerce-checkout.css',
				'assets/css/woocommerce-account.css',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'plastc_woocommerce_setup' );

if ( ! function_exists( 'plastc_woocommerce_enqueue_styles' ) ) :
	/**
	 * Enqueues the shop stylesheets after the theme's own.
	 *
	 * The first loads on every page, because the header has the cart on every page
	 * and product blocks can be anywhere. The account pages share their forms,
	 * tables and addresses with the pages that show an order, and with the cart and
	 * checkout shortcodes.
	 *
	 * A block theme renders the page before its head, so what the page holds is
	 * known by now, also when it comes from a template or a synced pattern.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_woocommerce_enqueue_styles() {
		$has_block   = did_filter( 'render_block_woocommerce/cart' ) || did_filter( 'render_block_woocommerce/checkout' );
		$is_checkout = is_cart() || is_checkout() || $has_block;

		$files = array( 'woocommerce' );
		if ( $is_checkout ) {
			$files[] = 'woocommerce-checkout';
		}
		if ( $is_checkout || is_account_page() || did_action( 'plastc_account_shortcode' ) ) {
			$files[] = 'woocommerce-account';
		}

		$after = 'plastc-style';
		foreach ( $files as $file ) {
			wp_enqueue_style(
				"plastc-$file",
				get_parent_theme_file_uri( "assets/css/$file.css" ),
				array( $after ),
				plastc_asset_version( "assets/css/$file.css" )
			);
			$after = "plastc-$file";
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'plastc_woocommerce_enqueue_styles', 20 );

if ( ! function_exists( 'plastc_note_account_shortcode' ) ) :
	/**
	 * Notes that the page has a shortcode that looks like an account page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $output Output of the shortcode.
	 * @param string $tag    Name of the shortcode.
	 * @return string The same output.
	 */
	function plastc_note_account_shortcode( $output, $tag ) {
		if ( in_array( $tag, array( 'woocommerce_my_account', 'woocommerce_order_tracking' ), true ) ) {
			do_action( 'plastc_account_shortcode' );
		}

		return $output;
	}
endif;
add_filter( 'do_shortcode_tag', 'plastc_note_account_shortcode', 10, 2 );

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

if ( ! function_exists( 'plastc_related_products_without_upsells' ) ) :
	/**
	 * Leaves a product's upsells out of its related products.
	 *
	 * The single product template lists both, one under the other.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param int[] $related    Related product IDs.
	 * @param int   $product_id The product they are related to.
	 * @return int[] Related product IDs, without the upsells.
	 */
	function plastc_related_products_without_upsells( $related, $product_id ) {
		$product = wc_get_product( $product_id );

		return $product ? array_values( array_diff( (array) $related, $product->get_upsell_ids() ) ) : $related;
	}
endif;
add_filter( 'woocommerce_related_products', 'plastc_related_products_without_upsells', 10, 2 );

if ( ! function_exists( 'plastc_register_shop_block_styles' ) ) :
	/**
	 * Registers the Key style, which puts a product filter behind a key.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_shop_block_styles() {
		foreach ( array( 'price', 'attribute', 'taxonomy', 'rating', 'status' ) as $filter ) {
			register_block_style(
				'woocommerce/product-filter-' . $filter,
				array(
					'name'  => 'key',
					'label' => __( 'Key', 'plastc' ),
				)
			);
			add_filter( 'render_block_woocommerce/product-filter-' . $filter, 'plastc_render_filter_key', 10, 2 );
		}
	}
endif;
add_action( 'init', 'plastc_register_shop_block_styles' );

if ( ! function_exists( 'plastc_render_filter_key' ) ) :
	/**
	 * Puts a filter in the Key style in a popover, opened by a key with its heading.
	 *
	 * The browser does the rest: the key says whether it is open, Escape or a
	 * click elsewhere closes it, and the focus goes back to the key. On small
	 * screens, where WooCommerce lists the filters in an overlay, the
	 * stylesheet hides the key and shows the filter in place.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the filter.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the key and the popover.
	 */
	function plastc_render_filter_key( $block_content, $block ) {
		$classes = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? explode( ' ', $block['attrs']['className'] ) : array();
		if ( ! in_array( 'is-style-key', $classes, true ) ) {
			return $block_content;
		}

		if ( ! preg_match( '#^(\s*<div[^>]*>)(\s*<h[1-6][^>]*>(.*?)</h[1-6]>.*)(</div>\s*)$#s', $block_content, $parts ) ) {
			return $block_content;
		}

		$id = wp_unique_prefixed_id( 'plastc-filter-' );

		return $parts[1]
			. '<button type="button" class="plastc-key" popovertarget="' . esc_attr( $id ) . '">' . esc_html( wp_strip_all_tags( $parts[3] ) ) . '</button>'
			. '<div class="plastc-key-panel" id="' . esc_attr( $id ) . '" popover>' . $parts[2] . '</div>'
			. $parts[4];
	}
endif;

if ( ! function_exists( 'plastc_shop_utility_page_ids' ) ) :
	/**
	 * Returns the shop pages that a list of pages leaves out.
	 *
	 * These are the cart, checkout and account pages. A menu leaves out the terms
	 * and refund pages too. The shop page stays.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param bool $in_menu Whether the list is part of a menu.
	 * @return int[] Page IDs, with -1 for a page the shop does not have.
	 */
	function plastc_shop_utility_page_ids( $in_menu ) {
		$names = array( 'cart', 'checkout', 'myaccount' );
		if ( $in_menu ) {
			$names = array_merge( $names, array( 'terms', 'refund_returns' ) );
		}

		return array_map( 'wc_get_page_id', $names );
	}
endif;

if ( ! function_exists( 'plastc_without_pages' ) ) :
	/**
	 * Takes pages out of a list of pages.
	 *
	 * The pages below them move up a level, because a list leaves out a page whose
	 * parent is not in it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Post[] $pages  Pages.
	 * @param int[]     $hidden IDs of the pages to take out.
	 * @return WP_Post[] The other pages.
	 */
	function plastc_without_pages( $pages, $hidden ) {
		$listed = array();
		foreach ( $pages as $page ) {
			if ( in_array( (int) $page->ID, $hidden, true ) ) {
				continue;
			}
			while ( in_array( (int) $page->post_parent, $hidden, true ) ) {
				$page              = clone $page;
				$page->post_parent = (int) get_post_field( 'post_parent', $page->post_parent );
			}
			$listed[] = $page;
		}

		return $listed;
	}
endif;

if ( ! function_exists( 'plastc_page_list_without_utility_pages' ) ) :
	/**
	 * Filters the pages only while the Page List block renders.
	 *
	 * The block takes no list of pages to leave out, and the Navigation block
	 * renders it directly, so its render callback is wrapped. A list of the pages
	 * below one of those pages stays as it is.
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
			// Core's own test for whether the list is inside a Navigation block.
			$in_menu = isset( $params[2] ) && array_key_exists( 'showSubmenuIcon', $params[2]->context );
			$hidden  = plastc_shop_utility_page_ids( $in_menu );
			if ( in_array( (int) ( $params[0]['parentPageID'] ?? 0 ), $hidden, true ) ) {
				return call_user_func_array( $render, $params );
			}

			$exclude = static function ( $pages ) use ( $hidden ) {
				return plastc_without_pages( $pages, $hidden );
			};

			add_filter( 'get_pages', $exclude );
			$output = call_user_func_array( $render, $params );
			remove_filter( 'get_pages', $exclude );

			return $output;
		};

		return $args;
	}
endif;
add_filter( 'register_block_type_args', 'plastc_page_list_without_utility_pages', 10, 2 );

if ( ! function_exists( 'plastc_is_shop_front_page' ) ) :
	/**
	 * Says whether the shop page is the static front page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return bool True when the site opens on the shop page.
	 */
	function plastc_is_shop_front_page() {
		return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === wc_get_page_id( 'shop' );
	}
endif;

if ( ! function_exists( 'plastc_shop_front_page_editor_hierarchy' ) ) :
	/**
	 * Opens the catalog in the Site Editor when the shop page is the static front page.
	 *
	 * The editor looks the front page up as a page once no front page template is listed.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string[] $templates Template file names, by priority.
	 * @return string[] Template file names.
	 */
	function plastc_shop_front_page_editor_hierarchy( $templates ) {
		if ( plastc_is_shop_front_page() && in_array( 'page-' . get_post_field( 'post_name', wc_get_page_id( 'shop' ) ), $templates, true ) ) {
			array_unshift( $templates, 'archive-product' );
		}

		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'plastc_shop_front_page_editor_hierarchy' );

if ( ! function_exists( 'plastc_hide_front_page_template' ) ) :
	/**
	 * Hides the theme's front page template when the shop page is the static front page.
	 *
	 * WordPress and the Site Editor both pick a front page template whenever one
	 * is listed. Without it, visitors get the catalog. One edited by the site
	 * owner is kept.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts found.
	 * @return WP_Block_Template[] The list without the front page template.
	 */
	function plastc_hide_front_page_template( $templates ) {
		if ( ! plastc_is_shop_front_page() ) {
			return $templates;
		}

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) {
					return 'theme' !== $template->source || 'front-page' !== $template->slug;
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'plastc_hide_front_page_template' );

if ( ! function_exists( 'plastc_account_dashboard' ) ) :
	/**
	 * Opens the account dashboard with a readout of the customer's orders.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_account_dashboard() {
		$result = wc_get_orders(
			apply_filters(
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WooCommerce leaves checkout drafts out through this filter of its own.
				'woocommerce_my_account_my_orders_query',
				array(
					'customer' => get_current_user_id(),
					'limit'    => 1,
					'paginate' => true,
					'orderby'  => 'date',
					'order'    => 'DESC',
				)
			)
		);

		if ( ! $result->orders ) {
			printf(
				'<div class="wp-block-group is-style-panel"><p><strong>%1$s</strong></p><p>%2$s</p></div><div class="plastc-account-keys"><a class="button wp-element-button" href="%3$s">%4$s</a></div>',
				esc_html__( 'No order has been made yet.', 'plastc' ),
				esc_html__( 'Your orders and their status show up here.', 'plastc' ),
				esc_url( wc_get_page_permalink( 'shop' ) ),
				esc_html__( 'Browse products', 'plastc' )
			);
			return;
		}

		$order = $result->orders[0];
		$cells = array(
			__( 'Orders', 'plastc' )     => number_format_i18n( $result->total ),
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

if ( ! function_exists( 'plastc_shop_section_parts' ) ) :
	/**
	 * Lists the blocks in a section, apart from the ones that only arrange others.
	 *
	 * A product collection goes by the name of its collection. HTML outside a
	 * block is a part of its own.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return string[] Names, one for each block.
	 */
	function plastc_shop_section_parts( $blocks ) {
		$parts = array();
		foreach ( $blocks as $block ) {
			if ( in_array( $block['blockName'], array( 'core/group', 'core/columns', 'core/column', 'core/buttons' ), true ) ) {
				$parts = array_merge( $parts, plastc_shop_section_parts( $block['innerBlocks'] ) );
			} elseif ( null !== $block['blockName'] || '' !== trim( $block['innerHTML'] ) ) {
				$collection = 'woocommerce/product-collection' === $block['blockName'] ? $block['attrs']['collection'] ?? '' : '';
				$parts[]    = $collection && is_string( $collection ) ? $collection : (string) $block['blockName'];
			}
		}

		return $parts;
	}
endif;

if ( ! function_exists( 'plastc_shop_has_product' ) ) :
	/**
	 * Says whether the catalog has a product in stock that is on sale, or that was ever sold.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $state "sale" or "sold".
	 * @return bool
	 */
	function plastc_shop_has_product( $state ) {
		$query = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'has_password'   => false,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_stock_status',
					'value' => array( 'instock', 'onbackorder' ),
				),
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'product_visibility',
					'field'    => 'name',
					'terms'    => 'exclude-from-catalog',
					'operator' => 'NOT IN',
				),
			),
		);
		if ( 'sale' === $state ) {
			// An empty list would find every product.
			$query['post__in'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
		} else {
			$query['meta_query'][] = array(
				'key'     => 'total_sales',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
			);
		}

		return ( new WP_Query( $query ) )->have_posts();
	}
endif;

if ( ! function_exists( 'plastc_hide_untrue_shop_section' ) ) :
	/**
	 * Leaves out the sale band while nothing is on sale, and the best sellers until something is sold.
	 *
	 * A section in which the site owner put something else always shows. Changed
	 * texts do not count, because they are about the sale too.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, or nothing.
	 */
	function plastc_hide_untrue_shop_section( $block_content, $block ) {
		if ( plastc_block_has_class( $block, 'plastc-shop-sale' ) ) {
			$state = 'sale';
			$parts = array(
				'core/paragraph' => 2,
				'core/button'    => 1,
			);
		} elseif ( plastc_block_has_class( $block, 'plastc-shop-best-sellers' ) ) {
			$state = 'sold';
			$parts = array(
				'core/heading' => 1,
				'core/button'  => 1,
				'woocommerce/product-collection/best-sellers' => 1,
			);
		} else {
			return $block_content;
		}

		foreach ( array_count_values( plastc_shop_section_parts( array( $block ) ) ) as $name => $count ) {
			if ( $count > ( $parts[ $name ] ?? 0 ) ) {
				return $block_content;
			}
		}

		return plastc_shop_has_product( $state ) ? $block_content : '';
	}
endif;
add_filter( 'render_block_core/group', 'plastc_hide_untrue_shop_section', 10, 2 );
