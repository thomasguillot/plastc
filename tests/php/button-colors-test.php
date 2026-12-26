<?php
/**
 * Tests which buttons the theme treats as having a color of their own.
 *
 * @package Plastc
 */

/**
 * Button color tests.
 */
class Plastc_Button_Colors_Test extends WP_UnitTestCase {

	/**
	 * Forget the colors chosen in a test.
	 */
	public function tear_down() {
		wp_deregister_style( 'plastc-button-colors' );
		parent::tear_down();
		WP_Theme_JSON_Resolver::clean_cached_data();
	}

	/**
	 * Choose colors the way the Styles panel saves them.
	 *
	 * @param array $styles The styles part of theme.json.
	 */
	private function choose( $styles ) {
		add_filter(
			'wp_theme_json_data_user',
			static function ( $theme_json ) use ( $styles ) {
				return $theme_json->update_with(
					array(
						'version' => 3,
						'styles'  => $styles,
					)
				);
			}
		);
		WP_Theme_JSON_Resolver::clean_cached_data();
	}

	/**
	 * Print the rules that tell the stylesheets about chosen colors.
	 *
	 * @return string CSS.
	 */
	private function button_css() {
		plastc_enqueue_button_colors();
		return implode( '', (array) wp_styles()->get_data( 'plastc-button-colors', 'after' ) );
	}

	/**
	 * Print a Group in the Well style with a button in it.
	 *
	 * @param array $attributes More attributes of the Group.
	 * @return string HTML.
	 */
	private function group( $attributes = array() ) {
		$attributes += array( 'className' => 'is-style-well' );
		return do_blocks( '<!-- wp:group ' . serialize_block_attributes( $attributes ) . ' --><div class="wp-block-group"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link">Go</a></div><!-- /wp:button --></div><!-- /wp:group -->' );
	}

	/**
	 * The theme's buttons are gradients, and a chosen color would flatten them.
	 */
	public function test_the_colors_of_the_theme_are_not_chosen_colors() {
		$this->assertStringNotContainsString( '--k-button-color:', $this->button_css() );
		$this->assertStringNotContainsString( 'button-color', $this->group() );
	}

	/**
	 * Rules of style.css weigh as much as the ones WordPress prints for layouts, so
	 * the later ones win. The button colors come last, because they build on both.
	 */
	public function test_style_css_comes_after_the_global_styles() {
		unset( $GLOBALS['wp_styles'] );
		$this->go_to( home_url( '/' ) );
		$head = get_echo( 'wp_head' );

		preg_match_all( "/id=['\"](global-styles|plastc-style|plastc-button-colors)(?:-inline)?-css['\"]/", $head, $printed );
		$this->assertSame( array( 'global-styles', 'plastc-style', 'plastc-button-colors' ), $printed[1] );
	}

	/**
	 * The main buttons of the shop have no block style, so Signal lends them its colors.
	 */
	public function test_the_colors_of_signal_reach_the_shop_buttons() {
		$colors = array(
			'background' => '#123456',
			'text'       => '#fedcba',
		);
		$this->choose( array( 'blocks' => array( 'core/button' => array( 'variations' => array( 'signal' => array( 'color' => $colors ) ) ) ) ) );

		$css = $this->button_css();
		$this->assertStringContainsString( '--k-signal-color:#123456;', $css );
		$this->assertStringContainsString( '--k-signal-text:#fedcba;', $css );
	}

	/**
	 * The theme's own custom properties start with btn- and k- too.
	 */
	public function test_palette_slugs_that_look_like_the_theme_are_chosen_colors() {
		foreach ( array( 'btn-sale', 'k-blue' ) as $slug ) {
			$background = array( 'color' => array( 'background' => "var:preset|color|$slug" ) );

			$html = $this->group( array( 'style' => array( 'elements' => array( 'button' => $background ) ) ) );
			$this->assertStringContainsString( 'has-button-color', $html, $slug );

			$this->choose( array( 'elements' => array( 'button' => $background ) ) );
			$this->assertStringContainsString( "--k-button-color:var(--wp--preset--color--$slug);", $this->button_css() );
			wp_deregister_style( 'plastc-button-colors' );
		}
	}

	/**
	 * Data for test_a_color_for_the_buttons_in_a_group_marks_the_group().
	 *
	 * @return array[]
	 */
	public function data_places_of_a_group() {
		$color  = array( 'color' => array( 'background' => '#123456' ) );
		$button = array( 'elements' => array( 'button' => $color ) );
		$block  = array( 'blocks' => array( 'core/button' => $color ) );
		return array(
			'every Group'                          => array( $button, true ),
			'a style of Group'                     => array( array( 'variations' => array( 'well' => $button ) ), false ),
			'the Button block in a style of Group' => array( array( 'variations' => array( 'well' => $block ) ), false ),
		);
	}

	/**
	 * A color chosen in Styles for the buttons in a Group marks that Group. The
	 * theme reads Styles once per page, so each choice needs a process of its own.
	 *
	 * @dataProvider data_places_of_a_group
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 *
	 * @param array $styles         Styles of the Group block.
	 * @param bool  $marks_every_one Whether a Group in another style is marked too.
	 */
	public function test_a_color_for_the_buttons_in_a_group_marks_the_group( $styles, $marks_every_one ) {
		$this->choose( array( 'blocks' => array( 'core/group' => $styles ) ) );

		$this->assertStringContainsString( 'has-plain-button-color', $this->group() );
		$this->assertSame( $marks_every_one, str_contains( $this->group( array( 'className' => 'is-style-panel' ) ), 'has-plain-button-color' ) );
	}
}
