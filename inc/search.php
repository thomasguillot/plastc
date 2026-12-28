<?php
/**
 * The Icon style of the Search block: a button that opens a search dialog.
 *
 * @package Plastc
 * @since Plastc 1.0.0
 */

if ( ! function_exists( 'plastc_is_search_icon' ) ) :
	/**
	 * Tells whether a block is a Search block with the Icon style.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function plastc_is_search_icon( $block ) {
		$class_name = $block['attrs']['className'] ?? '';

		return 'core/search' === ( $block['blockName'] ?? '' )
			&& is_string( $class_name )
			&& in_array( 'is-style-icon', preg_split( '/\s+/', $class_name ), true );
	}
endif;

if ( ! function_exists( 'plastc_search_icon_attributes' ) ) :
	/**
	 * Makes WordPress print an icon button for the Icon style, whatever button
	 * the block is set to.
	 *
	 * The width belongs to the field, which the header has no room for. So does
	 * the setting that hides the field of an earlier header on phones.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function plastc_search_icon_attributes( $block ) {
		if ( plastc_is_search_icon( $block ) ) {
			$visibility = $block['attrs']['metadata']['blockVisibility'] ?? null;
			if ( 'no-button' === ( $block['attrs']['buttonPosition'] ?? '' ) && array( 'viewport' => array( 'mobile' => false ) ) === $visibility ) {
				unset( $block['attrs']['metadata']['blockVisibility'] );
			}
			$block['attrs']['buttonPosition'] = 'button-outside';
			$block['attrs']['buttonUseIcon']  = true;
			unset( $block['attrs']['width'], $block['attrs']['widthUnit'] );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'plastc_search_icon_attributes' );

if ( ! function_exists( 'plastc_search_icon' ) ) :
	/**
	 * Turns a Search block with the Icon style into a button for the dialog.
	 *
	 * The form stays, with an empty search in place of its field. So the button
	 * leads to the search page until the script has loaded, and without it.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup without the field.
	 */
	function plastc_search_icon( $block_content, $block ) {
		if ( ! plastc_is_search_icon( $block ) ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( preg_replace( '#<label\b.*?</label>#s', '', $block_content, 1 ) );
		if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-search__input' ) ) ) {
			return $block_content;
		}
		foreach ( array( 'class', 'id', 'placeholder', 'required', 'style' ) as $name ) {
			$tags->remove_attribute( $name );
		}
		$tags->set_attribute( 'type', 'hidden' );
		$tags->set_attribute( 'value', '' );

		if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-search__button' ) ) ) {
			return $block_content;
		}
		$tags->set_attribute( 'data-plastc-search', plastc_search_dialog_id( $block['attrs'] ) );
		if ( '' === trim( (string) $tags->get_attribute( 'aria-label' ) ) ) {
			$tags->set_attribute( 'aria-label', __( 'Search', 'plastc' ) );
		}

		plastc_enqueue_search();

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'plastc_search_icon', 20, 2 );

if ( ! function_exists( 'plastc_enqueue_search' ) ) :
	/**
	 * Enqueues what the dialog needs, on a page that has one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_enqueue_search() {
		wp_enqueue_style(
			'plastc-search',
			get_parent_theme_file_uri( 'assets/css/search.css' ),
			array(),
			plastc_asset_version( 'assets/css/search.css' )
		);
		wp_style_add_data( 'plastc-search', 'path', get_parent_theme_file_path( 'assets/css/search.css' ) );
		wp_enqueue_script_module(
			'plastc-search',
			get_parent_theme_file_uri( 'assets/js/search.js' ),
			array(),
			plastc_asset_version( 'assets/js/search.js' )
		);
	}
endif;

if ( ! function_exists( 'plastc_enqueue_search_editor' ) ) :
	/**
	 * Enqueues what the Icon style needs in the editors.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_enqueue_search_editor() {
		wp_enqueue_script(
			'plastc-search-editor',
			get_parent_theme_file_uri( 'assets/js/search-editor.js' ),
			array( 'wp-compose', 'wp-data', 'wp-element', 'wp-hooks' ),
			plastc_asset_version( 'assets/js/search-editor.js' ),
			true
		);
	}
endif;
add_action( 'enqueue_block_editor_assets', 'plastc_enqueue_search_editor' );

if ( ! function_exists( 'plastc_search_dialogs' ) ) :
	/**
	 * Keeps the dialogs of a page until its footer prints them.
	 *
	 * Buttons that search the same things with the same words share one.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array|null $dialog Label, placeholder and query of a dialog to add.
	 * @return array[] The dialogs, by ID.
	 */
	function plastc_search_dialogs( $dialog = null ) {
		static $dialogs = array();

		if ( null !== $dialog && ! in_array( $dialog, $dialogs, true ) ) {
			$dialogs[ 'plastc-search-' . ( count( $dialogs ) + 1 ) ] = $dialog;
		}

		return $dialogs;
	}
endif;

if ( ! function_exists( 'plastc_search_dialog_id' ) ) :
	/**
	 * Returns the ID of the dialog for a Search block.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $attributes Attributes of the block.
	 * @return string
	 */
	function plastc_search_dialog_id( $attributes ) {
		$text = static function ( $name ) use ( $attributes ) {
			$value = $attributes[ $name ] ?? '';

			return is_string( $value ) ? trim( html_entity_decode( wp_strip_all_tags( $value ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) : '';
		};

		$dialog = array(
			'label'       => '' === $text( 'label' ) ? __( 'Search', 'plastc' ) : $text( 'label' ),
			'placeholder' => '' === $text( 'placeholder' ) ? __( 'Search…', 'plastc' ) : $text( 'placeholder' ),
			'query'       => array_filter( (array) ( $attributes['query'] ?? array() ), 'is_scalar' ),
		);

		return array_search( $dialog, plastc_search_dialogs( $dialog ), true );
	}
endif;

if ( ! function_exists( 'plastc_search_types' ) ) :
	/**
	 * Returns the post types that a search of the site covers, in the order the
	 * dialog lists them.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return string[] Plural names, by post type.
	 */
	function plastc_search_types() {
		$types = get_post_types(
			array(
				'public'              => true,
				'show_in_rest'        => true,
				'exclude_from_search' => false,
			),
			'objects'
		);
		unset( $types['attachment'] );

		// A shop that is not open yet keeps its products to itself.
		if ( 'yes' === get_option( 'woocommerce_coming_soon' ) ) {
			unset( $types['product'] );
		}

		$first = array_intersect_key( array_flip( array( 'product', 'page', 'post' ) ), $types );

		return array_map(
			static function ( $type ) {
				return $type->labels->name;
			},
			array_merge( $first, $types )
		);
	}
endif;

if ( ! function_exists( 'plastc_print_search_dialogs' ) ) :
	/**
	 * Prints the dialogs of the page.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @return void
	 */
	function plastc_print_search_dialogs() {
		foreach ( plastc_search_dialogs() as $id => $dialog ) {
			$types = array_keys( plastc_search_types() );
			if ( isset( $dialog['query']['post_type'] ) ) {
				$types = array_values( array_intersect( $types, array( $dialog['query']['post_type'] ) ) );
			}
			?>
<dialog class="plastc-search" id="<?php echo esc_attr( $id ); ?>" aria-label="<?php echo esc_attr( $dialog['label'] ); ?>" data-types="<?php echo esc_attr( implode( ' ', $types ) ); ?>">
	<form class="plastc-search-form" role="search" aria-label="<?php echo esc_attr( $dialog['label'] ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<svg class="plastc-search-icon" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z"></path></svg>
		<input class="plastc-search-field" type="text" name="s" enterkeyhint="search" autocomplete="off" autocapitalize="none" spellcheck="false" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-results" aria-label="<?php echo esc_attr( $dialog['label'] ); ?>" placeholder="<?php echo esc_attr( $dialog['placeholder'] ); ?>">
			<?php foreach ( $dialog['query'] as $name => $value ) : ?>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<?php endforeach; ?>
		<button class="plastc-search-close" type="button"><span class="screen-reader-text"><?php echo esc_html_x( 'Close', 'Button of the search dialog', 'plastc' ); ?></span><kbd aria-hidden="true"><?php echo esc_html_x( 'Esc', 'Name of the Escape key', 'plastc' ); ?></kbd><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M13 11.8l6.1-6.3-1.1-1-6.1 6.2-6.1-6.2-1.1 1 6.1 6.3-6.5 6.7 1.1 1 6.5-6.6 6.5 6.6 1.1-1z"></path></svg></button>
	</form>
	<div class="plastc-search-body">
		<div class="plastc-search-scroller">
			<p class="plastc-search-message" hidden></p>
			<div class="plastc-search-results" id="<?php echo esc_attr( $id ); ?>-results" role="listbox" aria-label="<?php esc_attr_e( 'Results', 'plastc' ); ?>"></div>
		</div>
	</div>
	<p class="screen-reader-text" role="status"></p>
</dialog>
			<?php
		}
	}
endif;
add_action( 'wp_footer', 'plastc_print_search_dialogs' );

if ( ! function_exists( 'plastc_search_script_data' ) ) :
	/**
	 * Gives the script its addresses and words.
	 *
	 * @since Plastc 1.0.0
	 *
	 * @param array $data Data for the script module.
	 * @return array
	 */
	function plastc_search_script_data( $data ) {
		$types = plastc_search_types();

		$data['search']   = rest_url( 'wp/v2/search' );
		$data['products'] = isset( $types['product'] ) && class_exists( 'WooCommerce' ) ? rest_url( 'wc/store/v1/products' ) : '';
		$data['types']    = $types;
		$data['text']     = array(
			/* translators: %s: The words somebody searches for. */
			'all'      => __( 'See all results for “%s”', 'plastc' ),
			/* translators: %d: Number of search results. */
			'count'    => __( 'Results: %d', 'plastc' ),
			'none'     => __( 'No results found.', 'plastc' ),
			'failed'   => __( 'The suggestions did not load. Press Enter to search the site.', 'plastc' ),
			'untitled' => __( '(no title)', 'plastc' ),
			/* translators: 1: Name of the button, 2: Keyboard shortcut, such as Ctrl+K. */
			'shortcut' => __( '%1$s (%2$s)', 'plastc' ),
			'ctrl'     => _x( 'Ctrl', 'Name of the Control key', 'plastc' ),
		);

		return $data;
	}
endif;
add_filter( 'script_module_data_plastc-search', 'plastc_search_script_data' );
