<?php
/**
 * Tests what the theme changes in a store.
 *
 * @package Plastc
 */

/**
 * Store tests.
 *
 * @group shop
 */
class Plastc_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave the tests out on a site without a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
	}

	/**
	 * The header already links to these pages. A Navigation block without a menu
	 * renders the list on its own, past the filters that run before a block.
	 */
	public function test_page_lists_leave_out_the_cart_checkout_and_account() {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			$page = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "Utility $name",
				)
			);
			update_option( "woocommerce_{$name}_page_id", $page );
		}
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'About us',
			)
		);

		foreach ( array( '<!-- wp:page-list /-->', '<!-- wp:navigation /-->' ) as $block ) {
			$html = do_blocks( $block );
			$this->assertStringContainsString( 'About us', $html );
			$this->assertStringNotContainsString( 'Utility', $html );
		}
	}

	/**
	 * A list prints a page under its parent, so a page under a hidden one would vanish with it.
	 */
	public function test_pages_under_the_account_stay_in_page_lists() {
		$create_page = static function ( $title, $parent_id ) {
			return self::factory()->post->create(
				array(
					'post_type'   => 'page',
					'post_title'  => $title,
					'post_parent' => $parent_id,
				)
			);
		};
		$account     = $create_page( 'Utility account', 0 );
		update_option( 'woocommerce_myaccount_page_id', $account );
		$create_page( 'Opening hours', $create_page( 'Help', $account ) );

		$html = do_blocks( '<!-- wp:page-list /-->' );
		$this->assertStringContainsString( 'Help', $html );
		$this->assertStringContainsString( 'Opening hours', $html );
		$this->assertStringNotContainsString( 'Utility', $html );

		$below_account = do_blocks( sprintf( '<!-- wp:page-list {"parentPageID":%d} /-->', $account ) );
		$this->assertStringContainsString( 'Help', $below_account );
	}

	/**
	 * Data for test_pages_load_the_shop_stylesheets_they_use().
	 *
	 * @return array[]
	 */
	public function data_pages_and_stylesheets() {
		return array(
			'an ordinary page'          => array( '', 'Hello', array( 'woocommerce' ) ),
			'the cart'                  => array( 'woocommerce_is_cart', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the checkout'              => array( 'woocommerce_is_checkout', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the account'               => array( 'woocommerce_is_account_page', '', array( 'woocommerce', 'woocommerce-account' ) ),
			'a second page with a cart' => array( '', '<!-- wp:woocommerce/cart /-->', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'a second checkout'         => array( '', '<!-- wp:woocommerce/checkout /-->', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'a page to track an order'  => array( '', '[woocommerce_order_tracking]', array( 'woocommerce', 'woocommerce-account' ) ),
			'a second account page'     => array( '', '[woocommerce_my_account]', array( 'woocommerce', 'woocommerce-account' ) ),
		);
	}

	/**
	 * The content is in a synced pattern, so the page itself does not say what it holds.
	 * Each stylesheet comes after the one before it, because the later ones build on the first.
	 *
	 * @dataProvider data_pages_and_stylesheets
	 *
	 * @param string   $filter   WooCommerce filter that says which page this is, or nothing.
	 * @param string   $content  Content of the page.
	 * @param string[] $expected Stylesheets, in order.
	 */
	public function test_pages_load_the_shop_stylesheets_they_use( $filter, $content, $expected ) {
		$pattern = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => $content,
			)
		);
		$page    = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => sprintf( '<!-- wp:block {"ref":%d} /-->', $pattern ),
			)
		);
		if ( $filter ) {
			add_filter( $filter, '__return_true' );
		}
		$this->go_to( get_permalink( $page ) );
		apply_filters( 'the_content', get_post_field( 'post_content', $page ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- Block themes render the page before they print its head.

		unset( $GLOBALS['wp_styles'] );
		plastc_woocommerce_enqueue_styles();

		$handles = array_map(
			static function ( $name ) {
				return 'plastc-' . $name;
			},
			$expected
		);
		$this->assertSame( $handles, wp_styles()->queue );
	}

	/**
	 * An Alert has a green dot, which says that something is well.
	 */
	public function test_a_customer_without_orders_sees_a_plain_panel() {
		wp_set_current_user( self::factory()->user->create() );

		$dashboard = get_echo( 'do_action', array( 'woocommerce_account_dashboard' ) );
		$this->assertStringContainsString( 'No order has been made yet.', $dashboard );
		$this->assertStringContainsString( 'is-style-panel', $dashboard );
		$this->assertStringNotContainsString( 'is-style-alert', $dashboard );
	}

	/**
	 * WooCommerce saves a draft order for a cart that reached the checkout. The
	 * customer has not placed it, so the dashboard must not call it their last order.
	 */
	public function test_the_account_dashboard_leaves_out_checkout_drafts() {
		$customer = self::factory()->user->create();
		wp_set_current_user( $customer );
		$placed = wc_create_order(
			array(
				'customer_id' => $customer,
				'status'      => 'processing',
			)
		);
		$draft  = wc_create_order(
			array(
				'customer_id' => $customer,
				'status'      => 'checkout-draft',
			)
		);
		$placed->set_date_created( '2026-01-01' );
		$placed->save();

		$dashboard = get_echo( 'do_action', array( 'woocommerce_account_dashboard' ) );
		$this->assertStringContainsString( '<dd>#' . $placed->get_order_number() . '</dd>', $dashboard );
		$this->assertStringContainsString( '<dt>Orders</dt><dd>1</dd>', $dashboard );
		$this->assertStringNotContainsString( '#' . $draft->get_order_number() . '<', $dashboard );
	}

	/**
	 * The theme reads the markup of the filter, which WooCommerce can change. Without
	 * a key the filter still works, so nobody would see an error.
	 */
	public function test_a_filter_in_the_key_style_opens_from_a_key() {
		$product = new WC_Product_Simple();
		$product->set_name( 'Lamp' );
		$product->set_regular_price( '5' );
		$product->save();

		$html = do_blocks( '<!-- wp:pattern {"slug":"plastc/hidden-shop-filters"} /-->' );
		$tags = new WP_HTML_Tag_Processor( $html );
		$this->assertTrue( $tags->next_tag( array( 'class_name' => 'plastc-key' ) ), 'No key' );
		$this->assertSame( 'BUTTON', $tags->get_tag() );
		$opens = $tags->get_attribute( 'popovertarget' );

		$this->assertTrue( $tags->next_tag( array( 'class_name' => 'plastc-key-panel' ) ), 'No panel' );
		$this->assertSame( $opens, $tags->get_attribute( 'id' ) );
		$this->assertNotNull( $tags->get_attribute( 'popover' ) );
	}

	/**
	 * A new store has no reviews, and their heading would stand over nothing.
	 */
	public function test_the_store_home_page_leaves_reviews_to_their_own_pattern() {
		$patterns = WP_Block_Patterns_Registry::get_instance();

		$this->assertStringNotContainsString( 'wp:woocommerce/all-reviews', $patterns->get_registered( 'plastc/shop-home' )['content'] );
		$this->assertStringContainsString( 'wp:woocommerce/all-reviews', $patterns->get_registered( 'plastc/shop-reviews' )['content'] );
	}

	/**
	 * Post content can hold any JSON, and WordPress passes it to block filters as it is.
	 */
	public function test_a_filter_with_a_class_of_the_wrong_type_is_left_alone() {
		foreach ( array( array( 'a', 'b' ), array( 'a' => 'b' ), 7, null ) as $class_name ) {
			$this->assertSame( '<div>Price</div>', plastc_render_filter_key( '<div>Price</div>', array( 'attrs' => array( 'className' => $class_name ) ) ) );
		}
	}

	/**
	 * Create a product.
	 *
	 * @param array $props Properties besides the name and the price.
	 * @return int Product ID.
	 */
	private function create_product( $props = array() ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			$props + array(
				'name'          => 'Lamp',
				'regular_price' => 32,
			)
		);
		$product->save();
		delete_transient( 'wc_products_onsale' );

		return $product->get_id();
	}

	/**
	 * Read the markup a pattern has when it is inserted.
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 * @return string
	 */
	private function saved_pattern( $slug ) {
		ob_start();
		include get_theme_file_path( "patterns/$slug.php" );
		return ob_get_clean();
	}

	/**
	 * Data for test_a_section_waits_until_it_is_true().
	 *
	 * @return array[]
	 */
	public function data_sections_and_what_makes_them_true() {
		return array(
			'the sale band'    => array( 'shop-sale-band', 'Some prices are down.', array( 'sale_price' => 20 ) ),
			'the best sellers' => array( 'shop-best-sellers', 'Best sellers', array( 'total_sales' => 3 ) ),
		);
	}

	/**
	 * A band about a sale that does not exist, or best sellers that nobody bought, is
	 * a claim the shop did not make.
	 *
	 * @dataProvider data_sections_and_what_makes_them_true
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param string $words Words of the section.
	 * @param array  $props What the product needs.
	 */
	public function test_a_section_waits_until_it_is_true( $slug, $words, $props ) {
		$saved = $this->saved_pattern( $slug );
		$this->create_product();
		$this->create_product( $props + array( 'catalog_visibility' => 'hidden' ) );
		$this->create_product( $props + array( 'stock_status' => 'outofstock' ) );
		$this->assertSame( '', trim( do_blocks( $saved ) ) );
		$this->assertStringNotContainsString( $words, do_blocks( $this->saved_pattern( 'shop-home' ) ) );

		$own = '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Owner</li><!-- /wp:list-item --></ul><!-- /wp:list -->';
		$this->assertStringContainsString( 'Owner', do_blocks( preg_replace( '#</div>\s*<!-- /wp:group -->\s*$#', $own . '$0', $saved ) ) );

		$this->create_product( $props );
		$this->assertStringContainsString( $words, do_blocks( $saved ) );
	}

	/**
	 * The home page has the band too, and its hero shows a product before the first sale.
	 */
	public function test_the_store_home_page_claims_nothing_the_shop_did_not_do() {
		$this->create_product();
		$home = do_blocks( $this->saved_pattern( 'shop-home' ) );
		$this->assertStringContainsString( 'Lamp', $home );
		$this->assertStringNotContainsStringIgnoringCase( 'best seller', $home );
		$this->assertStringNotContainsString( 'prices are down', $home );

		$this->create_product( array( 'sale_price' => 20 ) );
		$this->assertStringContainsString( 'Some prices are down.', do_blocks( $this->saved_pattern( 'shop-home' ) ) );
	}

	/**
	 * A shop that publishes the pattern as it is must not promise anything.
	 */
	public function test_terms_are_placeholders_in_brackets() {
		$patterns = WP_Block_Patterns_Registry::get_instance();
		foreach ( array( 'shop-shipping', 'shop-home' ) as $slug ) {
			preg_match_all( '#<p class="has-ink-2-color[^>]*>([^<]*)</p>#', $this->saved_pattern( $slug ), $terms );
			$this->assertCount( 3, $terms[1] );
			foreach ( $terms[1] as $term ) {
				$this->assertMatchesRegularExpression( '/\[.+\]/', $term );
			}
			$this->assertStringContainsString( 'The text in brackets is a placeholder', $patterns->get_registered( "plastc/$slug" )['description'] );
		}
	}

	/**
	 * A headline or a button with a placeholder makes the pattern look unfinished.
	 */
	public function test_brackets_are_only_in_running_text() {
		foreach ( glob( get_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			$slug = basename( $file, '.php' );
			preg_match_all( '#<(h[1-6]|a|button|td|th|li|cite)\b[^>]*>(?:(?!</\1>).)*\[(?:(?!</\1>).)*</\1>#s', $this->saved_pattern( $slug ), $found );
			$this->assertSame( array(), $found[0], $slug );
		}
	}

	/**
	 * The product page lists both, one under the other.
	 */
	public function test_related_products_leave_out_the_upsells() {
		$category = self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) );
		$in_it    = array( 'category_ids' => array( $category ) );
		$upsell   = $this->create_product( $in_it );
		$related  = $this->create_product( $in_it );
		$product  = $this->create_product( $in_it + array( 'upsell_ids' => array( $upsell ) ) );

		$this->assertSame( array( $related ), array_map( 'intval', array_values( wc_get_related_products( $product ) ) ) );
		$this->assertFalse( has_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display' ) );
	}

	/**
	 * WooCommerce adds both after the menu of a block theme, and the header has its
	 * own. The panel of the small-screen menu has the second account link.
	 */
	public function test_the_header_has_no_second_account_link_or_cart() {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- WordPress asks for the blocks to add with it.
		$added = apply_filters( 'hooked_block_types', array( 'woocommerce/customer-account', 'woocommerce/mini-cart', 'core/loginout' ), 'after', 'core/navigation', get_block_template( 'plastc//header', 'wp_template_part' ) );
		$this->assertSame( array( 'core/loginout' ), $added );

		$header   = do_blocks( '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' );
		$expected = array(
			'wp-block-woocommerce-customer-account' => 2,
			'wc-block-mini-cart__button'            => 1,
		);
		foreach ( $expected as $class_name => $times ) {
			$tags  = new WP_HTML_Tag_Processor( $header );
			$count = 0;
			while ( $tags->next_tag( array( 'class_name' => $class_name ) ) ) {
				++$count;
			}
			$this->assertSame( $times, $count, $class_name );
		}
	}

	/**
	 * They belong in the footer or at the checkout. A list in a page can show them.
	 */
	public function test_only_menus_leave_out_the_terms_and_refund_pages() {
		foreach ( array( 'terms', 'refund_returns' ) as $name ) {
			$page = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "Policy $name",
				)
			);
			update_option( "woocommerce_{$name}_page_id", $page );
		}
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'About us',
			)
		);

		$menu = do_blocks( '<!-- wp:navigation /-->' );
		$this->assertStringContainsString( 'About us', $menu );
		$this->assertStringNotContainsString( 'Policy', $menu );
		$this->assertSame( 2, substr_count( do_blocks( '<!-- wp:page-list /-->' ), 'Policy' ) );
	}
}
