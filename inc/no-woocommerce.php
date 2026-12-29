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
	 * Returns the texts that a part of the theme has when it is inserted.
	 *
	 * The patterns cannot be read here, because their PHP calls WooCommerce.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return string[] Texts in English and in the language of the site, or none for a block that is not such a part.
	 */
	function plastc_shop_words( $block ) {
		if ( plastc_block_has_class( $block, 'plastc-device' ) ) {
			$words = array(
				'In the shop' => __( 'In the shop', 'plastc' ),
				'Price'       => __( 'Price', 'plastc' ),
			);
		} elseif ( plastc_block_has_class( $block, 'plastc-shop-section' ) ) {
			$words = array(
				'All products'       => __( 'All products', 'plastc' ),
				'Featured products'  => __( 'Featured products', 'plastc' ),
				'New arrivals'       => __( 'New arrivals', 'plastc' ),
				'Best sellers'       => __( 'Best sellers', 'plastc' ),
				'Browse by category' => __( 'Browse by category', 'plastc' ),
				'Sale'               => __( 'Sale', 'plastc' ),
				'Some prices are down. The price you see is already the lower one.' => __( 'Some prices are down.', 'plastc' ) . ' ' . __( 'The price you see is already the lower one.', 'plastc' ),
				'Go to the shop'     => __( 'Go to the shop', 'plastc' ),
				'What people say'    => __( 'What people say', 'plastc' ),
				'Shipping'           => __( 'Shipping', 'plastc' ),
				'Orders ship within [number] days. You see the cost in the cart before you pay.' => __( 'Orders ship within [number] days. You see the cost in the cart before you pay.', 'plastc' ),
				'Returns'            => __( 'Returns', 'plastc' ),
				'You have [number] days to change your mind. Send it back as it was and we refund [amount].' => __( 'You have [number] days to change your mind. Send it back as it was and we refund [amount].', 'plastc' ),
				'Repairs'            => __( 'Repairs', 'plastc' ),
				'Tell us what broke and we [repair it or send the part].' => __( 'Tell us what broke and we [repair it or send the part].', 'plastc' ),
			);
		} else {
			return array();
		}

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

if ( ! function_exists( 'plastc_chooses_content' ) ) :
	/**
	 * Says whether a block shows posts or terms that it finds itself, so that nothing in it is about a product.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_chooses_content( $block ) {
		return in_array( $block['blockName'], array( 'core/query', 'core/terms-query' ), true );
	}
endif;

if ( ! function_exists( 'plastc_has_content_in_attributes' ) ) :
	/**
	 * Says whether a block has content that is not in its saved markup.
	 *
	 * A color or a gradient is none.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_has_content_in_attributes( $block ) {
		$attributes = $block['attrs'];
		$picture    = $attributes['style']['background']['backgroundImage'] ?? '';
		if ( is_array( $picture ) ) {
			$picture = $picture['url'] ?? '';
		}

		return ! empty( $attributes['metadata']['bindings'] )
			|| ! empty( $attributes['label'] )
			|| ! empty( $attributes['title'] )
			|| ! empty( $attributes['caption'] )
			|| ( is_string( $picture ) && ! preg_match( '#^\s*(?:none\s*)?$|gradient\(#', $picture ) );
	}
endif;

if ( ! function_exists( 'plastc_text_of_block' ) ) :
	/**
	 * Reads the text that a block has saved outside of the blocks in it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return string|null The text, or null when a picture or other media is there, or a text from elsewhere.
	 */
	function plastc_text_of_block( $block ) {
		if ( plastc_has_content_in_attributes( $block ) || preg_match( '#<(?:img|svg|picture|video|audio|iframe|embed|object|canvas|math)\b|background-image:#i', $block['innerHTML'] ) ) {
			return null;
		}

		return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	}
endif;

if ( ! function_exists( 'plastc_is_blank' ) ) :
	/**
	 * Says whether a block is only space, a line, or a text or box without content.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_is_blank( $block ) {
		return in_array( $block['blockName'], array( 'core/separator', 'core/spacer' ), true )
			|| ( in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button', 'core/buttons', 'core/group', 'core/columns', 'core/column' ), true ) && '' === plastc_text_of_block( $block ) && ! array_filter( $block['innerBlocks'], static fn( $inner_block ) => ! plastc_is_blank( $inner_block ) ) );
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
		if ( preg_match( '#^core/(?:post-|query-|comments?(?:-|$)|read-more$)#', (string) $block['blockName'] ) || ( 'core/avatar' === $block['blockName'] && empty( $block['attrs']['userId'] ) ) ) {
			return true;
		}

		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		$shown    = 'core/image' === $block['blockName'] ? array( 'id', 'url' ) : array( 'content', 'text' );
		foreach ( is_array( $bindings ) ? array_intersect_key( $bindings, array_flip( $shown ) ) : array() as $binding ) {
			if ( is_string( $binding['source'] ?? null ) && preg_match( '#^(?:core/post-|woocommerce/)#', $binding['source'] ) ) {
				return true;
			}
		}

		return false;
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
	 * @return array|null The parsed Title block, or null when there is none or the page needs none.
	 */
	function plastc_main_heading_of_list( $block ) {
		if ( plastc_chooses_content( $block ) || ( ! is_front_page() && 'page-no-title' !== get_page_template_slug( get_queried_object_id() ) ) ) {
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

if ( ! function_exists( 'plastc_open_pattern' ) ) :
	/**
	 * Puts the blocks of a pattern in the place of the block that refers to it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $seen  Patterns around it. One that holds itself is empty.
	 * @return array The block, or a block without a name around those of the pattern.
	 */
	function plastc_open_pattern( $block, $seen = array() ) {
		global $wp_embed;

		$is_synced = 'core/block' === $block['blockName'];
		if ( $is_synced || 'core/pattern' === $block['blockName'] ) {
			$reference = $block['attrs'][ $is_synced ? 'ref' : 'slug' ] ?? '';
			$reference = is_scalar( $reference ) ? (string) $reference : '';
			$content   = '';
			if ( ! in_array( $reference, $seen, true ) ) {
				$pattern = $is_synced ? get_post( (int) $reference ) : WP_Block_Patterns_Registry::get_instance()->get_registered( $reference );
				if ( ! $is_synced ) {
					$content = $pattern['content'] ?? '';
				} elseif ( (int) $reference && $pattern && 'wp_block' === $pattern->post_type && 'publish' === $pattern->post_status && ! $pattern->post_password ) {
					$content = $wp_embed->run_shortcode( $pattern->post_content );
				}
			}
			$seen[]                = $reference;
			$block['blockName']    = null;
			$block['innerBlocks']  = parse_blocks( $wp_embed->autoembed( $content ) );
			$block['innerContent'] = array_fill( 0, count( $block['innerBlocks'] ), null );
		}

		if ( plastc_chooses_content( $block ) ) {
			return $block;
		}
		foreach ( $block['innerBlocks'] as $index => $inner_block ) {
			$block['innerBlocks'][ $index ] = plastc_open_pattern( $inner_block, $seen );
		}

		return $block;
	}
endif;

if ( ! function_exists( 'plastc_with_blocks' ) ) :
	/**
	 * Gives a block other blocks, or none in the place of some.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block        The parsed block.
	 * @param array $inner_blocks What is now in the place of each inner block: a parsed block, or null.
	 * @param bool  $is_changed   Whether something was taken off the block itself.
	 * @return array|null The block, or null when it is an empty box now. What is in a box of a plugin is not known, so that stays.
	 */
	function plastc_with_blocks( $block, $inner_blocks, $is_changed = false ) {
		if ( ! $is_changed && $inner_blocks && $inner_blocks === $block['innerBlocks'] ) {
			return $block;
		}

		$left      = array_filter( $inner_blocks );
		$is_plugin = $block['blockName'] && ! preg_match( '#^(?:core|woocommerce)/#', $block['blockName'] );
		if ( ! $is_plugin && '' === plastc_text_of_block( $block ) && ! array_filter( $left, static fn( $inner_block ) => ! plastc_is_blank( $inner_block ) ) ) {
			return null;
		}

		$content = array();
		$index   = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) || $inner_blocks[ $index++ ] ) {
				$content[] = $chunk;
			}
		}
		$block['innerBlocks']  = array_values( $left );
		$block['innerContent'] = $content;

		return 'core/columns' === $block['blockName'] && 1 === count( $left ) && count( $inner_blocks ) > 1 ? plastc_with_one_column( $block ) : $block;
	}
endif;

if ( ! function_exists( 'plastc_with_one_column' ) ) :
	/**
	 * Gives the last column of some the whole width.
	 *
	 * Its blocks take the place of the columns, unless somebody gave one of the two
	 * boxes a look of its own.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $columns The parsed Columns block, with one column in it.
	 * @return array The block, or a block without a name around those of the column.
	 */
	function plastc_with_one_column( $columns ) {
		$column = $columns['innerBlocks'][0];
		$set    = array_diff_key( $columns['attrs'] + $column['attrs'], array_flip( array( 'isStackedOnMobile', 'verticalAlignment', 'width' ) ) );
		if ( ! $set && $column['innerBlocks'] && ! preg_match( '#\sid=#', $columns['innerHTML'] . $column['innerHTML'] ) && '' === plastc_text_of_block( $columns ) . plastc_text_of_block( $column ) ) {
			return array(
				'blockName'    => null,
				'attrs'        => array(),
				'innerBlocks'  => $column['innerBlocks'],
				'innerHTML'    => '',
				'innerContent' => array_fill( 0, count( $column['innerBlocks'] ), null ),
			);
		}

		unset( $column['attrs']['width'] );
		$box = new WP_HTML_Tag_Processor( (string) ( $column['innerContent'][0] ?? '' ) );
		if ( $box->next_tag() ) {
			$style = trim( preg_replace( '#flex-basis:[^;]*;?#', '', (string) $box->get_attribute( 'style' ) ) );
			if ( $style ) {
				$box->set_attribute( 'style', $style );
			} else {
				$box->remove_attribute( 'style' );
			}
			$column['innerContent'][0] = $box->get_updated_html();
		}
		$columns['innerBlocks'][0] = $column;

		return $columns;
	}
endif;

if ( ! function_exists( 'plastc_has_typed' ) ) :
	/**
	 * Says whether somebody put something into a part of the theme.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array[]  $blocks Parsed blocks, without those that show a product.
	 * @param string[] $words  Texts of the theme.
	 * @return bool
	 */
	function plastc_has_typed( $blocks, $words ) {
		foreach ( $blocks as $block ) {
			if ( $block['innerBlocks'] ) {
				if ( '' !== plastc_text_of_block( $block ) || plastc_has_typed( $block['innerBlocks'], $words ) ) {
					return true;
				}
			} elseif ( ! plastc_is_blank( $block ) && empty( $block['attrs']['plastcMainHeading'] ) && ! plastc_is_shop_word( $block, $words ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'plastc_is_shop_word' ) ) :
	/**
	 * Says whether a block is a text of the theme that nobody changed.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $words Texts of the theme.
	 * @return bool
	 */
	function plastc_is_shop_word( $block, $words ) {
		return in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button' ), true ) && in_array( plastc_text_of_block( $block ), $words, true );
	}
endif;

if ( ! function_exists( 'plastc_without_shop_words' ) ) :
	/**
	 * Takes the texts of the theme out of a block.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array    $block        The parsed block.
	 * @param string[] $words        Texts of the theme.
	 * @param bool     $only_buttons Whether headings and paragraphs stay.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function plastc_without_shop_words( $block, $words, $only_buttons ) {
		if ( ! $block['innerBlocks'] ) {
			return plastc_is_shop_word( $block, $words ) && ( ! $only_buttons || 'core/button' === $block['blockName'] ) ? null : $block;
		}

		return plastc_with_blocks( $block, array_map( static fn( $inner_block ) => plastc_without_shop_words( $inner_block, $words, $only_buttons ), $block['innerBlocks'] ) );
	}
endif;

if ( ! function_exists( 'plastc_without_shop' ) ) :
	/**
	 * Takes out of a block what shows a product, and what the theme says about it.
	 *
	 * When in doubt, a block stays: a text of the theme that is left is a small
	 * mistake, and words of a person that are gone are a large one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block   The parsed block.
	 * @param bool  $in_list Whether the block is in a list.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function plastc_without_shop( $block, $in_list = false ) {
		$is_list = plastc_is_shop_list( $block );
		if ( 'woocommerce/product-collection-no-results' === $block['blockName'] || ( $in_list && plastc_prints_product( $block ) ) ) {
			return null;
		}
		if ( plastc_chooses_content( $block ) ) {
			return $block;
		}

		// A list in this one adds no main heading of its own.
		$heading = null;
		if ( $is_list && ! $in_list ) {
			$block   = plastc_open_pattern( $block );
			$heading = plastc_main_heading_of_list( $block );
		}
		$had_picture = $in_list && ! empty( $block['attrs']['useFeaturedImage'] );
		if ( $had_picture ) {
			// A Cover would show the picture of the page.
			unset( $block['attrs']['useFeaturedImage'] );
		}
		$is_box = $had_picture || $block['innerBlocks'] || null === $block['blockName'] || str_starts_with( $block['blockName'], 'woocommerce/' );
		if ( ! $is_box ) {
			return $block;
		}

		$inner_blocks = array_map( static fn( $inner_block ) => plastc_without_shop( $inner_block, $in_list || $is_list ), $block['innerBlocks'] );
		$words        = plastc_shop_words( $block );
		if ( $words ) {
			$has_typed    = '' !== plastc_text_of_block( $block ) || plastc_has_typed( array_filter( $inner_blocks ), $words );
			$inner_blocks = array_map( static fn( $inner_block ) => $inner_block ? plastc_without_shop_words( $inner_block, $words, $has_typed ) : null, $inner_blocks );
		}
		$rest = plastc_with_blocks( $block, $inner_blocks, $had_picture );
		if ( ! $heading ) {
			return $rest;
		}

		$heading['attrs']['plastcMainHeading'] = true;
		if ( ! $rest ) {
			$block['innerBlocks']  = array( $heading );
			$block['innerContent'] = array( null );
			return $block;
		}
		array_unshift( $rest['innerBlocks'], $heading );
		array_splice( $rest['innerContent'], 1, 0, array( null ) );

		return $rest;
	}
endif;

if ( ! function_exists( 'plastc_hide_shop_content' ) ) :
	/**
	 * Leaves products, and what the theme says about them, out of saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "New arrivals".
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

		$rest = plastc_without_shop( $block );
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

if ( ! function_exists( 'plastc_keep_pattern_overrides' ) ) :
	/**
	 * Hands the texts typed for one place of a synced pattern on to its blocks.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $context Context of the block.
	 * @param array $block   The parsed block.
	 * @return array
	 */
	function plastc_keep_pattern_overrides( $context, $block ) {
		if ( null === $block['blockName'] && isset( $block['attrs']['ref'] ) ) {
			$context['pattern/overrides'] = $block['attrs']['content'] ?? $block['attrs']['overrides'] ?? array();
		}

		return $context;
	}
endif;
add_filter( 'render_block_context', 'plastc_keep_pattern_overrides', 10, 2 );
