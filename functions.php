<?php
/**
 * Plastc functions and definitions.
 *
 * @package Plastc
 * @since Plastc 0.1.0
 */

if ( ! function_exists( 'plastc_setup' ) ) :
	/**
	 * Loads the theme stylesheet in the editors too.
	 *
	 * @since Plastc 0.1.0
	 *
	 * @return void
	 */
	function plastc_setup() {
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'plastc_setup' );

if ( ! function_exists( 'plastc_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Plastc 0.1.0
	 *
	 * @return void
	 */
	function plastc_enqueue_styles() {
		wp_register_style(
			'plastc-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);

		// Let WordPress inline the stylesheet, so it is not a render-blocking request.
		wp_style_add_data( 'plastc-style', 'path', get_parent_theme_file_path( 'style.css' ) );

		wp_enqueue_style( 'plastc-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'plastc_enqueue_styles' );

if ( ! function_exists( 'plastc_register_block_styles' ) ) :
	/**
	 * Registers the block styles, named after the parts of the Plastc library they bring.
	 *
	 * Their CSS is in style.css, which is loaded on the front end and in the editors.
	 *
	 * @since Plastc 0.1.0
	 *
	 * @return void
	 */
	function plastc_register_block_styles() {
		$styles = array(
			'core/button'      => array(
				'signal' => __( 'Signal', 'plastc' ),
				'go'     => __( 'Go', 'plastc' ),
				'quiet'  => __( 'Quiet', 'plastc' ),
				'danger' => __( 'Danger', 'plastc' ),
			),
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
	 * @since Plastc 0.1.0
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

if ( ! function_exists( 'plastc_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern category the theme's patterns share.
	 *
	 * @since Plastc 0.1.0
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
	 * @since Plastc 0.1.0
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
			$tags->set_attribute( 'aria-label', $label );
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
	 * @since Plastc 0.1.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable.
	 */
	function plastc_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'plastc_make_table_scrollable_by_keyboard' );
