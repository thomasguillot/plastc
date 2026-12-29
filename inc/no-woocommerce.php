<?php
/**
 * Keeps the shop out of sight. Loaded only when WooCommerce is not active.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_unregister_shop_patterns' ) ) :
	/**
	 * Drops the shop patterns when WooCommerce is not active.
	 *
	 * WordPress registers every file in patterns/, and these are made of
	 * blocks that only WooCommerce provides.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_unregister_shop_patterns() {
		// The registry is not read here: listing it runs the PHP of every pattern, and these call WooCommerce.
		foreach ( wp_get_theme( get_template() )->get_block_patterns() as $pattern ) {
			if ( preg_match( '#^plastc/(?:shop-|hidden-shop-|mini-cart$|checkout-header$)#', $pattern['slug'] ) ) {
				unregister_block_pattern( $pattern['slug'] );
			}
		}
	}
endif;
add_action( 'init', 'plastc_unregister_shop_patterns', 11 );

if ( ! function_exists( 'plastc_hide_shop_templates' ) ) :
	/**
	 * Hides the theme's shop templates and parts when WooCommerce is not active.
	 *
	 * Without this, an ordinary page with the slug "cart" would pick the
	 * page-cart template and show nothing. Templates edited by the site owner
	 * are kept.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts found.
	 * @return WP_Block_Template[] The list without the shop ones.
	 */
	function plastc_hide_shop_templates( $templates ) {
		$shop = array(
			'archive-product',
			'product-search-results',
			'single-product',
			'page-cart',
			'page-checkout',
			'order-confirmation',
			'coming-soon',
			'mini-cart',
			'checkout-header',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $shop ) {
					return 'theme' !== $template->source || ! in_array( $template->slug, $shop, true );
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'plastc_hide_shop_templates' );

if ( ! function_exists( 'plastc_shop_words' ) ) :
	/**
	 * Returns the texts of the shop patterns, in English and in the language of the site.
	 *
	 * The patterns cannot be read here, because their PHP calls WooCommerce.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return string[]
	 */
	function plastc_shop_words() {
		$words = array(
			'All products'                                => __( 'All products', 'plastc' ),
			'In the shop'                                 => __( 'In the shop', 'plastc' ),
			'Price'                                       => __( 'Price', 'plastc' ),
			'Featured products'                           => __( 'Featured products', 'plastc' ),
			'New arrivals'                                => __( 'New arrivals', 'plastc' ),
			'Best sellers'                                => __( 'Best sellers', 'plastc' ),
			'Browse by category'                          => __( 'Browse by category', 'plastc' ),
			'Sale'                                        => __( 'Sale', 'plastc' ),
			'Some prices are down.'                       => __( 'Some prices are down.', 'plastc' ),
			'The price you see is already the lower one.' => __( 'The price you see is already the lower one.', 'plastc' ),
			'Go to the shop'                              => __( 'Go to the shop', 'plastc' ),
			'What people say'                             => __( 'What people say', 'plastc' ),
			'Shipping'                                    => __( 'Shipping', 'plastc' ),
			'Orders ship within [number] days. You see the cost in the cart before you pay.' => __( 'Orders ship within [number] days. You see the cost in the cart before you pay.', 'plastc' ),
			'Returns'                                     => __( 'Returns', 'plastc' ),
			'You have [number] days to change your mind. Send it back as it was and we refund [amount].' => __( 'You have [number] days to change your mind. Send it back as it was and we refund [amount].', 'plastc' ),
			'Repairs'                                     => __( 'Repairs', 'plastc' ),
			'Tell us what broke and we [repair it or send the part].' => __( 'Tell us what broke and we [repair it or send the part].', 'plastc' ),
		);

		return array_merge( array_keys( $words ), array_values( $words ) );
	}
endif;

if ( ! function_exists( 'plastc_is_shop_list' ) ) :
	/**
	 * Says whether a block shows products, categories or reviews of the shop.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_is_shop_list( $block ) {
		return in_array( $block['blockName'], array( 'woocommerce/product-collection', 'woocommerce/single-product', 'woocommerce/product-categories', 'woocommerce/all-reviews' ), true );
	}
endif;

if ( ! function_exists( 'plastc_has_shop_list' ) ) :
	/**
	 * Says whether one of the blocks, or a block inside them, is such a list.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return bool
	 */
	function plastc_has_shop_list( $blocks ) {
		foreach ( $blocks as $block ) {
			if ( plastc_is_shop_list( $block ) || plastc_has_shop_list( $block['innerBlocks'] ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'plastc_prints_product' ) ) :
	/**
	 * Says whether a block in a list shows something of the product.
	 *
	 * Without WooCommerce it shows the same of the page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_prints_product( $block ) {
		if ( preg_match( '#^(?:woocommerce/(?!product-template$)|core/(?:post-|comments?(?:-|$)|read-more$|avatar$))#', (string) $block['blockName'] ) ) {
			return true;
		}

		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		foreach ( is_array( $bindings ) ? $bindings : array() as $binding ) {
			if ( 'core/pattern-overrides' !== ( $binding['source'] ?? '' ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'plastc_has_picture' ) ) :
	/**
	 * Says whether markup shows something that is not text.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $html Markup.
	 * @return bool
	 */
	function plastc_has_picture( $html ) {
		return 1 === preg_match( '#<(?:img|svg|picture|video|audio|iframe|embed|object|canvas|math)\b|background-image:#i', $html );
	}
endif;

if ( ! function_exists( 'plastc_is_shop_word' ) ) :
	/**
	 * Says whether a block is a text of a shop pattern that nobody changed.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_is_shop_word( $block ) {
		if ( ! in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button' ), true ) ) {
			return false;
		}
		if ( plastc_has_picture( $block['innerHTML'] ) ) {
			return false;
		}
		$text = html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		return '' === trim( strtr( $text, array_fill_keys( plastc_shop_words(), '' ) ) );
	}
endif;

if ( ! function_exists( 'plastc_main_heading_of_list' ) ) :
	/**
	 * Finds the name of a product that is the main heading of its page.
	 *
	 * Without a product, WordPress prints the title of the page there. That is
	 * the right heading when the page shows its title nowhere else.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array|null The parsed Title block, or null when the page needs none.
	 */
	function plastc_main_heading_of_list( $block ) {
		if ( ! is_front_page() && 'page-no-title' !== get_page_template_slug( get_queried_object_id() ) ) {
			return null;
		}
		foreach ( $block['innerBlocks'] as $inner_block ) {
			if ( 'core/post-title' === $inner_block['blockName'] && 1 === ( $inner_block['attrs']['level'] ?? 2 ) ) {
				unset( $inner_block['attrs']['isLink'] );
				return $inner_block;
			}
			$heading = plastc_main_heading_of_list( $inner_block );
			if ( $heading ) {
				return $heading;
			}
		}

		return null;
	}
endif;

if ( ! function_exists( 'plastc_without_shop' ) ) :
	/**
	 * Takes the shop out of a block, and what the theme says about it.
	 *
	 * A text of the theme stays beside one of the site owner, such as the heading
	 * over their terms. It goes in a section with a list, and a button to the shop
	 * always goes. Of a list, what the site owner put into it stays.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block    The parsed block.
	 * @param bool  $has_list Whether the section around it has a list.
	 * @param bool  $in_list  Whether the block is in a list.
	 * @return array|null The block, or null when nothing of the site owner is in it.
	 */
	function plastc_without_shop( $block, $has_list, $in_list = false ) {
		$is_list = plastc_is_shop_list( $block );
		if ( ! $is_list && ( plastc_is_shop_word( $block ) || ( $in_list && plastc_prints_product( $block ) ) ) ) {
			return null;
		}
		if ( $in_list ) {
			// A Cover would show the picture of the page.
			unset( $block['attrs']['useFeaturedImage'] );
		}
		// These choose their own posts or terms, so what is in them is not about a product.
		if ( ! $is_list && ( ! $block['innerBlocks'] || in_array( $block['blockName'], array( 'core/query', 'core/terms-query' ), true ) ) ) {
			$is_box = in_array( $block['blockName'], array( 'core/group', 'core/columns', 'core/column', 'core/buttons', 'woocommerce/product-template' ), true );
			return $is_box && '' === trim( wp_strip_all_tags( $block['innerHTML'] ) ) && ! plastc_has_picture( $block['innerHTML'] ) ? null : $block;
		}

		$heading = $is_list ? plastc_main_heading_of_list( $block ) : null;
		$content = array();
		$kept    = array();
		$is_left = '' !== trim( wp_strip_all_tags( $block['innerHTML'] ) ) || plastc_has_picture( $block['innerHTML'] );
		$inner   = array_map(
			static function ( $inner_block ) use ( $has_list, $in_list, $is_list ) {
				return plastc_without_shop( $inner_block, $has_list, $in_list || $is_list );
			},
			$block['innerBlocks']
		);
		foreach ( array_filter( $inner ) as $inner_block ) {
			$is_left = $is_left || ! in_array( $inner_block['blockName'], array( 'core/separator', 'core/spacer' ), true );
		}
		if ( ! $is_left ) {
			if ( ! $heading ) {
				return null;
			}
			$block['innerBlocks']  = array( $heading );
			$block['innerContent'] = array( null );
			return $block;
		}

		$index = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) ) {
				$content[] = $chunk;
				continue;
			}
			$source      = $block['innerBlocks'][ $index ];
			$inner_block = $inner[ $index ];
			if ( ! $inner_block && ! $has_list && in_array( $source['blockName'], array( 'core/heading', 'core/paragraph' ), true ) ) {
				$inner_block = $source;
			}
			if ( $inner_block ) {
				$kept[]    = $inner_block;
				$content[] = null;
			}
			++$index;
		}
		if ( $heading ) {
			array_unshift( $kept, $heading );
			array_splice( $content, is_string( $content[0] ) ? 1 : 0, 0, array( null ) );
		}
		$block['innerBlocks']  = $kept;
		$block['innerContent'] = $content;

		return $block;
	}
endif;

if ( ! function_exists( 'plastc_hide_shop_content' ) ) :
	/**
	 * Leaves the shop out of saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "New arrivals". That goes
	 * wherever the list is, and the words around it in the sections of the theme.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array The block without the shop.
	 */
	function plastc_hide_shop_content( $block ) {
		if ( ! plastc_is_shop_list( $block ) && ! ( 'core/group' === $block['blockName'] && plastc_block_has_class( $block, 'plastc-shop-section' ) ) ) {
			return $block;
		}

		$rest = plastc_without_shop( $block, plastc_has_shop_list( array( $block ) ) );
		if ( $rest ) {
			return $rest;
		}

		return array(
			'blockName'    => null,
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			// WordPress keeps the old content when this is empty.
			'innerContent' => array( '' ),
		);
	}
endif;
add_filter( 'render_block_data', 'plastc_hide_shop_content' );
