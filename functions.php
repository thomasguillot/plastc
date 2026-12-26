<?php
/**
 * Plastc functions and definitions.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_setup' ) ) :
	/**
	 * Loads the theme stylesheet in the editors too.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_setup() {
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'plastc_setup' );

if ( ! function_exists( 'plastc_asset_version' ) ) :
	/**
	 * Returns a version for a stylesheet that changes when the file does.
	 *
	 * With the theme version alone, browsers keep an edited file from their
	 * cache until the next release.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $file Path of the file, from the theme folder.
	 * @return string The theme version, followed by when the file last changed.
	 */
	function plastc_asset_version( $file ) {
		$version = wp_get_theme( get_template() )->get( 'Version' );
		$path    = get_parent_theme_file_path( $file );

		return is_readable( $path ) ? $version . '-' . filemtime( $path ) : $version;
	}
endif;

if ( ! function_exists( 'plastc_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_enqueue_styles() {
		wp_enqueue_style(
			'plastc-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			plastc_asset_version( 'style.css' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'plastc_enqueue_styles' );

if ( ! function_exists( 'plastc_register_block_styles' ) ) :
	/**
	 * Registers the block styles, named after the parts of the Plastc library they bring.
	 *
	 * Their CSS is in style.css, which is loaded on the front end and in the editors.
	 * The button styles are not here: they are theme.json partials in styles/blocks/.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_block_styles() {
		$styles = array(
			'core/group'       => array(
				'panel'          => __( 'Panel', 'plastc' ),
				'panel-featured' => __( 'Panel, featured', 'plastc' ),
				'well'           => __( 'Well', 'plastc' ),
				'lcd'            => __( 'LCD', 'plastc' ),
				'alert'          => __( 'Alert', 'plastc' ),
				'alert-danger'   => __( 'Alert, danger', 'plastc' ),
			),
			'core/column'      => array(
				'panel'          => __( 'Panel', 'plastc' ),
				'panel-featured' => __( 'Panel, featured', 'plastc' ),
				'well'           => __( 'Well', 'plastc' ),
				'lcd'            => __( 'LCD', 'plastc' ),
			),
			'core/columns'     => array(
				'seams' => __( 'Seams', 'plastc' ),
				'bays'  => __( 'Bays', 'plastc' ),
			),
			'core/paragraph'   => array(
				'badge'        => __( 'Badge', 'plastc' ),
				'badge-ok'     => __( 'Badge, OK lamp', 'plastc' ),
				'badge-warn'   => __( 'Badge, warn lamp', 'plastc' ),
				'badge-danger' => __( 'Badge, danger lamp', 'plastc' ),
				'badge-signal' => __( 'Badge, signal lamp', 'plastc' ),
				'tag'          => __( 'Tag', 'plastc' ),
				'engraved'     => __( 'Engraved', 'plastc' ),
				'hint'         => __( 'Hint', 'plastc' ),
			),
			'core/heading'     => array(
				'display'  => __( 'Display', 'plastc' ),
				'engraved' => __( 'Engraved', 'plastc' ),
			),
			'core/post-title'  => array(
				'display' => __( 'Display', 'plastc' ),
			),
			'core/query-title' => array(
				'display' => __( 'Display', 'plastc' ),
			),
			'core/list'        => array(
				'check-list' => __( 'Check list', 'plastc' ),
				'timeline'   => __( 'Timeline', 'plastc' ),
				'desc-list'  => __( 'Description list', 'plastc' ),
				'logo-strip' => __( 'Logo strip', 'plastc' ),
			),
			'core/quote'       => array(
				'testimonial' => __( 'Testimonial', 'plastc' ),
			),
			'core/table'       => array(
				'compare' => __( 'Compare', 'plastc' ),
			),
			'core/post-terms'  => array(
				'tags' => __( 'Tags', 'plastc' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'plastc_register_block_styles' );

if ( ! function_exists( 'plastc_block_type_metadata' ) ) :
	/**
	 * Drops the core Outline button style: in Plastc a button is a raised part or a quiet one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $metadata Metadata of a block type being registered.
	 * @return array Metadata, without the Outline style for buttons.
	 */
	function plastc_block_type_metadata( $metadata ) {
		if ( isset( $metadata['name'], $metadata['styles'] ) && 'core/button' === $metadata['name'] ) {
			$metadata['styles'] = array_values(
				array_filter(
					$metadata['styles'],
					static function ( $style ) {
						return 'outline' !== $style['name'];
					}
				)
			);
		}

		return $metadata;
	}
endif;
add_filter( 'block_type_metadata', 'plastc_block_type_metadata' );

if ( ! function_exists( 'plastc_apply_button_colors' ) ) :
	/**
	 * Carries the button colors chosen in Styles to the places Styles does not reach.
	 *
	 * The main buttons of the shop and the comment form look like Signal but do
	 * not have its block style, so they get its colors as custom properties.
	 *
	 * Colored buttons also get the pressed shadow of Signal. The one of the
	 * default button leaves a bright line around other colors in Dark, and CSS
	 * cannot tell whether a color comes from the theme or from Styles.
	 *
	 * Add to cart buttons have no border, and Chrome draws the edge of their light
	 * differently over a plain background color, so they get the translucent
	 * layers only when they need them.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param WP_Theme_JSON_Data $theme_json What the site owner set in Styles.
	 * @return WP_Theme_JSON_Data The same, with what the button colors need.
	 */
	function plastc_apply_button_colors( $theme_json ) {
		$styles  = $theme_json->get_data()['styles'] ?? array();
		$button  = $styles['blocks']['core/button'] ?? array();
		$colored = static function ( $node ) {
			return isset( $node['color']['background'] ) || isset( $node['color']['gradient'] ) || isset( $node['background']['gradient'] );
		};
		$press   = static function ( $node ) use ( $colored ) {
			return $colored( $node ) && ! isset( $node[':active']['shadow'] )
				? array( ':active' => array( 'shadow' => 'var(--wp--custom--shadow--color-pressed)' ) )
				: array();
		};

		$block      = $press( $button );
		$variations = array_filter( array_map( $press, $button['variations'] ?? array() ) );
		if ( $variations ) {
			$block['variations'] = $variations;
		}

		$added = array_filter(
			array(
				'elements' => array_filter( array( 'button' => $press( $styles['elements']['button'] ?? array() ) ) ),
				'blocks'   => array_filter( array( 'core/button' => $block ) ),
			)
		);

		$node_colors = static function ( $node ) {
			$colors = array_filter(
				array(
					'background' => $node['color']['background'] ?? null,
					'text'       => $node['color']['text'] ?? null,
				),
				'is_string'
			);
			return preg_replace( '#^var:preset\|color\|(.+)$#', 'var(--wp--preset--color--$1)', $colors );
		};

		$custom = array_filter(
			array(
				'button' => $node_colors( $button ) + $node_colors( $styles['elements']['button'] ?? array() ),
				'signal' => $node_colors( $button['variations']['signal'] ?? array() ),
			)
		);
		foreach ( $custom as $look => $colors ) {
			if ( isset( $colors['background'] ) ) {
				$custom[ $look ]['cast'] = "var(--wp--custom--cast--$look)";
			}
		}

		if ( ! $added && ! $custom ) {
			return $theme_json;
		}

		return $theme_json->update_with(
			array(
				'version'  => 3,
				'settings' => $custom ? array( 'custom' => array( 'colored' => $custom ) ) : array(),
				'styles'   => $added,
			)
		);
	}
endif;
add_filter( 'wp_theme_json_data_user', 'plastc_apply_button_colors' );

if ( ! function_exists( 'plastc_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern category the theme's patterns share.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_pattern_categories() {
		register_block_pattern_category(
			'plastc',
			array(
				'label'       => _x( 'Plastc', 'Block pattern category', 'plastc' ),
				'description' => __( 'Sections built from panels, readouts and pressable parts.', 'plastc' ),
			)
		);
	}
endif;
add_action( 'init', 'plastc_register_pattern_categories' );

if ( ! function_exists( 'plastc_name_search_landmark' ) ) :
	/**
	 * Names each search form after its own label.
	 *
	 * A page often has more than one search form: the one in the header and
	 * another in the content. Each is a landmark, and landmarks of one kind
	 * need names to be told apart by people who move between them.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the form named.
	 */
	function plastc_name_search_landmark( $block_content, $block ) {
		$label = isset( $block['attrs']['label'] ) ? wp_strip_all_tags( $block['attrs']['label'] ) : '';
		if ( '' === $label ) {
			$label = __( 'Search', 'plastc' );
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'form' ) && null === $tags->get_attribute( 'aria-label' ) ) {
			$tags->set_attribute( 'aria-label', html_entity_decode( $label, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'plastc_name_search_landmark', 10, 2 );

if ( ! function_exists( 'plastc_make_table_scrollable_by_keyboard' ) ) :
	/**
	 * Lets the keyboard reach a table that scrolls sideways.
	 *
	 * On a narrow screen a wide table scrolls inside its figure. Without a
	 * tab stop there, some browsers give keyboard users no way to scroll it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable, and named after its caption.
	 */
	function plastc_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );

			// Chrome does not name a figure after its caption, so the label repeats it.
			$name = preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $block_content, $caption ) ? trim( wp_strip_all_tags( $caption[1] ) ) : '';
			$tags->set_attribute( 'aria-label', '' === $name ? __( 'Table', 'plastc' ) : html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'plastc_make_table_scrollable_by_keyboard' );

if ( ! function_exists( 'plastc_front_page_template_hierarchy' ) ) :
	/**
	 * Keeps the front page template to a static front page.
	 *
	 * WordPress also picks it when the front page lists the latest posts,
	 * which belong to the blog templates.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string[] $templates Template file names, by priority.
	 * @return string[] Template file names.
	 */
	function plastc_front_page_template_hierarchy( $templates ) {
		return 'page' === get_option( 'show_on_front' ) ? $templates : array_values( array_diff( $templates, array( 'front-page', 'front-page.php' ) ) );
	}
endif;
add_filter( 'frontpage_template_hierarchy', 'plastc_front_page_template_hierarchy' );

if ( ! function_exists( 'plastc_register_block_bindings' ) ) :
	/**
	 * Registers the source that gives the blog heading the name of the posts page.
	 *
	 * No core block or binding prints that title, and a bound value stays
	 * current after the template is saved in the Site Editor.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_register_block_bindings() {
		register_block_bindings_source(
			'plastc/posts-page-title',
			array(
				'label'              => __( 'Posts page title', 'plastc' ),
				'get_value_callback' => 'plastc_get_posts_page_title',
			)
		);
	}
endif;
add_action( 'init', 'plastc_register_block_bindings' );

if ( class_exists( 'WooCommerce' ) ) {
	require get_parent_theme_file_path( 'inc/woocommerce.php' );
} else {
	add_action( 'init', 'plastc_unregister_shop_patterns', 11 );
	add_filter( 'get_block_templates', 'plastc_hide_shop_templates' );
}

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

if ( ! function_exists( 'plastc_get_posts_page_title' ) ) :
	/**
	 * Returns the title of the page assigned as the posts page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return string|null The title, or null to keep the block's own text.
	 */
	function plastc_get_posts_page_title() {
		$posts_page = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
		$title      = $posts_page ? get_the_title( $posts_page ) : '';

		return '' === $title ? null : wp_kses_post( $title );
	}
endif;
