<?php
/**
 * Tests which template a page gets, for visitors and in the Site Editor.
 *
 * @package Plastc
 */

/**
 * Template tests.
 */
class Plastc_Templates_Test extends WP_UnitTestCase {

	/**
	 * Leave out the tests for the other setup.
	 */
	public function set_up() {
		parent::set_up();
		$groups = $this->getGroups();
		if ( in_array( 'shop', $groups, true ) && ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
		if ( in_array( 'no-shop', $groups, true ) && class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	/**
	 * Visit a page and name the template WordPress shows it with.
	 *
	 * @param string $url Address.
	 * @return string Slug of the template.
	 */
	private function visited_template( $url ) {
		global $_wp_current_template_id;

		$this->go_to( $url );
		$_wp_current_template_id = null;

		// The order of wp-includes/template-loader.php, for the pages of these tests.
		$getters = array(
			'is_front_page'        => 'get_front_page_template',
			'is_home'              => 'get_home_template',
			'is_post_type_archive' => 'get_post_type_archive_template',
			'is_page'              => 'get_page_template',
		);
		foreach ( $getters as $is_shown => $get_template ) {
			if ( $is_shown() && $get_template() ) {
				break;
			}
		}
		return preg_replace( '#^.*//#', '', (string) $_wp_current_template_id );
	}

	/**
	 * Name the template the Site Editor opens for the homepage: a listed front
	 * page template, or else the one of the page.
	 *
	 * @return string Slug of the template.
	 */
	private function edited_home_template() {
		$listed = rest_do_request( '/wp/v2/templates' )->get_data();
		if ( in_array( 'front-page', wp_list_pluck( $listed, 'slug' ), true ) ) {
			return 'front-page';
		}

		$request = new WP_REST_Request( 'GET', '/wp/v2/templates/lookup' );
		$request->set_param( 'slug', 'page-' . get_post_field( 'post_name', get_option( 'page_on_front' ) ) );
		return rest_do_request( $request )->get_data()['slug'];
	}

	/**
	 * Create a page.
	 *
	 * @param string $slug Slug.
	 * @return int
	 */
	private function create_page( $slug ) {
		return self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => $slug,
			)
		);
	}

	/**
	 * Save a template the way the Site Editor does.
	 *
	 * @param string $slug Slug.
	 */
	private function save_template( $slug ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template',
				'post_name'    => $slug,
				'post_content' => '<!-- wp:paragraph --><p>Edited</p><!-- /wp:paragraph -->',
			)
		);
		wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
	}

	/**
	 * Make a page the homepage.
	 *
	 * @param int $page_id Page ID.
	 */
	private function set_home( $page_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}

	/**
	 * Any page but the shop keeps the front page template.
	 */
	public function test_an_ordinary_homepage_uses_the_front_page_template() {
		$this->set_home( $this->create_page( 'welcome' ) );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}

	/**
	 * The front page template does not show products, so the catalog takes its place.
	 *
	 * @group shop
	 */
	public function test_the_shop_as_homepage_shows_the_catalog_to_visitors_and_in_the_editor() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );

		$this->assertSame( 'archive-product', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'archive-product', $this->edited_home_template() );
	}

	/**
	 * Patterns bring large headings of their own, so a page can go without its title.
	 */
	public function test_a_page_can_be_shown_without_its_title() {
		$page = $this->create_page( 'pricing' );
		update_post_meta( $page, '_wp_page_template', 'page-no-title' );

		$this->assertSame( 'Page, no title', wp_get_theme()->get_page_templates()['page-no-title'] );
		$this->assertSame( 'page-no-title', $this->visited_template( get_permalink( $page ) ) );
		$this->assertStringNotContainsString( 'wp-block-post-title', do_blocks( get_block_template( 'plastc//page-no-title' )->content ) );
	}

	/**
	 * Data for test_a_front_page_made_of_a_pattern_has_one_main_heading().
	 *
	 * @return array[]
	 */
	public function data_patterns_for_a_front_page() {
		return array(
			'the hero'            => array( 'hero-readout' ),
			'the product hero'    => array( 'shop-hero' ),
			'the store home page' => array( 'shop-home' ),
		);
	}

	/**
	 * The front page template prints no title, so the pattern at the top has to bring it.
	 *
	 * @dataProvider data_patterns_for_a_front_page
	 *
	 * @param string $pattern Slug of the pattern.
	 */
	public function test_a_front_page_made_of_a_pattern_has_one_main_heading( $pattern ) {
		if ( str_starts_with( $pattern, 'shop-' ) ) {
			if ( ! class_exists( 'WooCommerce' ) ) {
				$this->markTestSkipped( 'Needs WooCommerce.' );
			}
			$product = new WC_Product_Simple();
			$product->set_name( 'Lamp' );
			$product->set_regular_price( '5' );
			$product->save();
		}

		$this->assertSame( 1, substr_count( do_blocks( "<!-- wp:pattern {\"slug\":\"plastc/$pattern\"} /-->" ), '<h1' ) );
	}

	/**
	 * A front page template the site owner edited wins over the catalog.
	 *
	 * @group shop
	 */
	public function test_an_edited_front_page_template_wins_when_the_shop_is_the_homepage() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );
		$this->save_template( 'front-page' );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}

	/**
	 * WordPress uses the front page template for a list of posts too, and it
	 * does not show them.
	 */
	public function test_a_homepage_with_the_latest_posts_uses_the_blog_template() {
		self::factory()->post->create();

		$this->assertSame( 'index', $this->visited_template( home_url( '/' ) ) );
	}

	/**
	 * A post needs no title, and then its date is the only way in.
	 */
	public function test_a_post_without_a_title_can_be_opened_from_a_list() {
		$untitled = self::factory()->post->create( array( 'post_title' => '' ) );
		$this->go_to( home_url( '/' ) );

		$this->assertStringContainsString( 'href="' . get_permalink( $untitled ) . '"', do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->' ) );
	}

	/**
	 * Search and archives share one log, and only a search has words to change.
	 */
	public function test_only_an_empty_search_suggests_other_words() {
		$category = self::factory()->category->create();
		$log      = '<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->';

		$this->go_to( get_term_link( $category ) );
		$archive = do_blocks( $log );
		$this->assertStringContainsString( 'There are no posts here yet.', $archive );
		$this->assertStringNotContainsString( 'try a different word', $archive );

		$this->go_to( home_url( '/?s=zzzz' ) );
		$search = do_blocks( $log );
		$this->assertStringContainsString( 'Check the spelling, or try a different word.', $search );
		$this->assertStringNotContainsString( 'no posts here yet', $search );
	}

	/**
	 * The editor shows the label of a source in place of the text it gives.
	 */
	public function test_the_editor_names_bound_text_as_visitors_see_it() {
		$label = static function ( $source ) {
			return WP_Block_Bindings_Registry::get_instance()->get_registered( "plastc/$source" )->label;
		};
		$this->go_to( get_term_link( self::factory()->category->create() ) );

		$this->assertStringContainsString( '>' . $label( 'empty-log-text' ) . '</p>', do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->' ) );
		$this->assertMatchesRegularExpression( '#<h1[^>]*>' . preg_quote( $label( 'posts-page-title' ), '#' ) . '</h1>#', do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-index"} /-->' ) );
	}

	/**
	 * The status is the main heading of an order confirmation, so no heading under
	 * it can be lower than level 2.
	 *
	 * @group shop
	 */
	public function test_the_order_confirmation_skips_no_heading_level() {
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'plastc/hidden-shop-order' );

		preg_match_all( '#<h([1-6])\b#', $pattern['content'], $headings );
		$this->assertNotEmpty( $headings[1] );
		$this->assertSame( array( '2' ), array_values( array_unique( $headings[1] ) ) );
	}

	/**
	 * WordPress makes an excerpt from the first words of a post, and an article
	 * would open with the same sentence twice. A list does not show the content.
	 */
	public function test_only_an_excerpt_written_by_hand_opens_an_article() {
		$create = static function ( $excerpt ) {
			return self::factory()->post->create(
				array(
					'post_content' => 'The kiln was cold.',
					'post_excerpt' => $excerpt,
				)
			);
		};
		$lead   = static function ( $post ) {
			return ( new WP_Block(
				array(
					'blockName' => 'core/post-excerpt',
					'attrs'     => array( 'className' => 'plastc-lead' ),
				),
				array( 'postId' => $post )
			) )->render();
		};
		$plain  = $create( '' );

		$this->assertSame( '', $lead( $plain ) );
		$this->assertStringContainsString( 'A cold morning.', $lead( $create( 'A cold morning.' ) ) );

		$protected = self::factory()->post->create(
			array(
				'post_excerpt'  => 'A cold morning.',
				'post_password' => 'secret',
			)
		);
		$this->assertSame( '', $lead( $protected ) );

		$this->go_to( home_url( '/' ) );
		$this->assertStringContainsString( 'The kiln was cold.', do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-post-log"} /-->' ) );

		$this->go_to( get_permalink( $plain ) );
		the_post();
		$article = do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-single"} /-->' );
		$this->assertStringNotContainsString( 'The kiln was cold.', substr( $article, 0, strpos( $article, 'wp-block-post-content' ) ) );
	}

	/**
	 * With a static front page and no posts page, "All posts" would open the front page.
	 */
	public function test_links_to_all_posts_need_a_page_that_lists_them() {
		$links = function () {
			$this->go_to( home_url( '/?s=zzzz' ) );
			$found = array();
			foreach ( array( '404', 'archive', 'single', 'index' ) as $pattern ) {
				$found[ $pattern ] = substr_count( do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-' . $pattern . '"} /-->' ), 'plastc-all-posts' );
			}
			return $found;
		};
		$all   = array(
			'404'     => 1,
			'archive' => 1,
			'single'  => 1,
			'index'   => 1,
		);
		$this->assertSame( $all, $links() );

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $this->create_page( 'front' ) );
		$this->assertSame( array_fill_keys( array_keys( $all ), 0 ), $links() );
		$this->assertStringContainsString( '>Home</a>', do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-404"} /-->' ) );
		$this->assertStringContainsString( 'plastc-all-posts', do_blocks( '<!-- wp:button {"className":"plastc-all-posts"} --><div class="wp-block-button plastc-all-posts"><a class="wp-block-button__link" href="https://example.test/news">News</a></div><!-- /wp:button -->' ) );

		update_option( 'page_for_posts', $this->create_page( 'writing' ) );
		$this->assertSame( $all, $links() );
	}

	/**
	 * An old blog can have hundreds of categories, and they come before the posts.
	 */
	public function test_archives_link_the_ten_most_used_categories_and_mark_the_current_one() {
		$categories = array();
		for ( $count = 1; $count <= 11; $count++ ) {
			$categories[ $count ] = self::factory()->category->create( array( 'name' => "Used $count times" ) );
			self::factory()->post->create_many( $count, array( 'post_category' => array( $categories[ $count ] ) ) );
		}
		$this->go_to( get_term_link( $categories[9] ) );

		$html = do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-archive"} /-->' );
		$row  = substr( $html, 0, strpos( $html, 'wp-block-post-template' ) );
		preg_match_all( '#<a [^>]*>Used (\d+) times#', $row, $listed );
		$this->assertSame( array( '11', '10', '9', '8', '7', '6', '5', '4', '3', '2' ), $listed[1] );
		$this->assertSame( array( '9' ), preg_match_all( '#aria-current="page"[^>]*>Used (\d+) times#', $row, $current ) ? $current[1] : array() );
	}

	/**
	 * Without WooCommerce the cart template would show an empty page.
	 *
	 * @group no-shop
	 */
	public function test_a_page_called_cart_is_an_ordinary_page_without_a_shop() {
		$this->assertSame( 'page', $this->visited_template( get_permalink( $this->create_page( 'cart' ) ) ) );
	}

	/**
	 * What the site owner edited stays, also after WooCommerce is gone.
	 *
	 * @group no-shop
	 */
	public function test_only_edited_shop_templates_are_listed_without_a_shop() {
		$this->save_template( 'page-cart' );

		$listed = wp_list_pluck( get_block_templates(), 'slug' );
		$this->assertContains( 'page-cart', $listed );
		$this->assertNotContains( 'page-checkout', $listed );
		$this->assertNotContains( 'single-product', $listed );
	}

	/**
	 * Shop patterns are made of blocks that only WooCommerce has.
	 *
	 * @group no-shop
	 */
	public function test_shop_patterns_are_not_offered_without_a_shop() {
		$names = wp_list_pluck( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), 'name' );

		$this->assertContains( 'plastc/hero-readout', $names );
		$this->assertSame( array(), preg_grep( '#^plastc/shop-#', $names ) );
	}
}
