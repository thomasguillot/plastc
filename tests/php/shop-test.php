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
			'a page to track an order'  => array( '', '[woocommerce_order_tracking]', array( 'woocommerce', 'woocommerce-account' ) ),
		);
	}

	/**
	 * Each stylesheet comes after the one before it, because the later ones build on the first.
	 *
	 * @dataProvider data_pages_and_stylesheets
	 *
	 * @param string   $filter   WooCommerce filter that says which page this is, or nothing.
	 * @param string   $content  Content of the page.
	 * @param string[] $expected Stylesheets, in order.
	 */
	public function test_pages_load_the_shop_stylesheets_they_use( $filter, $content, $expected ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		if ( $filter ) {
			add_filter( $filter, '__return_true' );
		}
		$this->go_to( get_permalink( $page ) );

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
	 * Post content can hold any JSON, and WordPress passes it to block filters as it is.
	 */
	public function test_a_filter_with_a_class_of_the_wrong_type_is_left_alone() {
		foreach ( array( array( 'a', 'b' ), array( 'a' => 'b' ), 7, null ) as $class_name ) {
			$this->assertSame( '<div>Price</div>', plastc_render_filter_key( '<div>Price</div>', array( 'attrs' => array( 'className' => $class_name ) ) ) );
		}
	}
}
