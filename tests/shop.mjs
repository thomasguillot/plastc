/**
 * Checks the shop in a browser: on a small screen the overlay shows every filter
 * and each can be used, and no price is cut off. What moves takes its times from
 * the theme, and nothing moves for people who ask for less motion.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import { SHOP, SITE, borrow, serve, wp } from './site.mjs';
import { read } from './styles.mjs';

const OVERLAY = '.wc-block-product-filters__overlay';
const DIALOG = '.wc-block-product-filters__overlay-dialog';

const openFilters = async ( page ) => {
	await page.goto( `${ SITE }/shop/` );
	await page.getByRole( 'button', { name: 'Filter products' } ).click();
	await page.locator( `.is-overlay-opened ${ DIALOG }` ).waitFor();
	await page.waitForTimeout( 700 );
};

// Runs in the page. Says how much of an element shows: its own opacity times that of everything around it.
const opacity = ( element ) => {
	let shown = 1;
	for ( let part = element; part; part = part.parentElement ) {
		shown *= Number( window.getComputedStyle( part ).opacity );
	}
	return shown;
};

// Runs in the page. Counts the prices and the sale badges in a part, and names those that stick out of the space inside its padding or out of the window.
const prices = ( frame ) => {
	const part = [ ...document.querySelectorAll( frame ) ].find( ( element ) =>
		element.checkVisibility()
	);
	const box = part.getBoundingClientRect();
	const style = window.getComputedStyle( part );
	const left = Math.max( box.left + parseFloat( style.paddingLeft ), 0 );
	const right = Math.min(
		box.right - parseFloat( style.paddingRight ),
		document.documentElement.clientWidth
	);
	const found = [
		...part.querySelectorAll(
			'.woocommerce-Price-amount, .wc-block-formatted-money-amount, .wc-block-components-product-badge'
		),
	].filter( ( element ) => element.checkVisibility() );
	return {
		count: found.length,
		cut: found
			.filter( ( element ) => {
				const price = element.getBoundingClientRect();
				return price.left < left - 0.5 || price.right > right + 0.5;
			} )
			.map( ( element ) => element.textContent.trim() ),
	};
};

// Runs in the page. Names what moves in other times than the ones given, in seconds. A load may fade in place, and a label may change in one step.
const moving = ( times ) => {
	const found = new Set();
	const others = ( list ) =>
		list
			.split( ',' )
			.map( parseFloat )
			.filter( ( time ) => time && ! times.includes( time ) );
	for ( const element of document.querySelectorAll( '*' ) ) {
		for ( const part of [ null, '::before', '::after' ] ) {
			const style = window.getComputedStyle( element, part );
			if (
				part &&
				( style.content === 'none' || style.display === 'none' )
			) {
				continue;
			}
			const wrong = [
				...( style.transitionProperty === 'none'
					? []
					: others( style.transitionDuration ) ),
				...( [ 'none', 'plastc-breathe' ].includes(
					style.animationName
				) || style.animationTimingFunction.startsWith( 'steps(' )
					? []
					: others( style.animationDuration ) ),
			];
			if ( wrong.length ) {
				found.add(
					`${ element.tagName.toLowerCase() }.${ [
						...element.classList,
					].join( '.' ) }${ part ?? '' }: ${ wrong }`
				);
			}
		}
	}
	return [ ...found ];
};

/**
 * Goes from the catalog to the checkout and looks for motion on the way.
 *
 * @param {Object}   browser       Browser.
 * @param {string}   reducedMotion What the visitor asks for.
 * @param {number[]} times         The times that are right, in seconds.
 * @return {Promise<string[]>} What moves in other times.
 */
async function visitShop( browser, reducedMotion, times ) {
	const context = await browser.newContext( {
		reducedMotion,
		viewport: { width: 390, height: 844 },
	} );
	const page = await context.newPage();
	const found = [];
	const check = async ( name ) =>
		found.push(
			...( await page.evaluate( moving, times ) ).map(
				( part ) => `${ name }, ${ reducedMotion }: ${ part }`
			)
		);
	await openFilters( page );
	await check( 'the filters' );
	await page.goto( `${ SITE }/product/mug/` );
	await page.waitForLoadState( 'networkidle' );
	await check( 'a product' );

	await page.goto( `${ SITE }/shop/` );
	const add = page
		.locator( '.wc-block-components-product-button__button' )
		.first();
	await add.click();
	await add.getByText( '1 in cart' ).waitFor();
	await check( 'the button of a product' );
	await page.locator( '.wc-block-mini-cart__button' ).click();
	await page
		.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items' )
		.waitFor();
	await check( 'the cart drawer' );

	await page.goto( `${ SITE }/cart/` );
	await page.locator( '.wc-block-cart__submit-button' ).first().waitFor();
	await check( 'the cart' );
	await page.goto( `${ SITE }/checkout/` );
	await page
		.locator( '.wc-block-components-checkout-place-order-button' )
		.waitFor();
	await page
		.locator( '.wc-block-components-checkout-place-order-button' )
		.click();
	await page
		.locator( '.wc-block-components-validation-error' )
		.first()
		.waitFor();
	await check( 'the checkout' );
	await context.close();
	return found;
}

const tests = {
	async 'shows every filter in the overlay, ready to use'( { browser } ) {
		for ( const width of [ 390, 781 ] ) {
			const page = await browser.newPage( {
				viewport: { width, height: 844 },
			} );
			await openFilters( page );
			const panels = page.locator( `${ DIALOG } .plastc-key-panel` );
			const titles = await panels.locator( 'h3' ).allTextContents();
			assert.deepEqual( titles, [ 'Price', 'Color', 'Rating', 'Stock' ] );
			for ( const [ index, title ] of titles.entries() ) {
				const panel = panels.nth( index );
				const control = panel.locator( 'input:visible' ).first();
				await control.scrollIntoViewIfNeeded();
				for ( const part of [ panel.locator( 'h3' ), control ] ) {
					assert.equal(
						await part.evaluate( opacity ),
						1,
						`${ title } at ${ width }`
					);
				}
				const size = await panel.evaluate( ( element ) => [
					element.getBoundingClientRect().width,
					element.offsetWidth,
				] );
				assert.equal( size[ 0 ], size[ 1 ], `${ title } at full size` );
			}

			for ( const [ name, query ] of [
				[ /Moss/, /filter_color=moss/ ],
				[ /5 out of 5|Rated 5/, /rating_filter=5/ ],
				[ /In stock/, /filter_stock_status=instock/ ],
			] ) {
				await openFilters( page );
				await page.getByRole( 'checkbox', { name } ).click();
				await page.waitForURL( query );
			}
			await openFilters( page );
			const price = panels.first().locator( 'input[type="text"]' );
			await price.first().fill( '30' );
			await price.first().press( 'Enter' );
			await page.waitForURL( /min_price=30/ );
			await page.close();
		}
	},

	async 'opens and closes the overlay in the times of the theme'( {
		browser,
	} ) {
		const page = await browser.newPage( {
			viewport: { width: 390, height: 844 },
		} );
		const times = () =>
			page.evaluate(
				( selectors ) =>
					selectors.map(
						( selector ) =>
							window.getComputedStyle(
								document.querySelector( selector )
							).transitionDuration
					),
				[ OVERLAY, DIALOG ]
			);
		await page.goto( `${ SITE }/shop/` );
		assert.deepEqual( await times(), [ '0.15s, 0s', '0.15s' ] );
		await openFilters( page );
		assert.deepEqual( await times(), [ '0.3s, 0s', '0.3s' ] );
		await page.close();
	},

	async 'moves in the times of the theme, and not at all with less motion'( {
		browser,
	} ) {
		const { press, pressDown, hover, small, large, leave, spin } =
			read( 'theme.json' ).settings.custom.motion;
		const theme = [
			press,
			pressDown,
			hover,
			small,
			large,
			leave,
			spin,
		].map( ( time ) => parseFloat( time ) / 1000 );
		for ( const [ reducedMotion, times ] of [
			[ 'no-preference', theme ],
			[ 'reduce', [] ],
		] ) {
			assert.deepEqual(
				await visitShop( browser, reducedMotion, times ),
				[]
			);
		}
	},

	async 'cuts off no price on a phone'( { browser } ) {
		const { products, order } = JSON.parse(
			wp( 'eval', DEAR, '--user=admin' ).trim().split( '\n' ).pop()
		);
		const context = await browser.newContext( { reducedMotion: 'reduce' } );
		const page = await context.newPage();
		for ( const id of products ) {
			await page.goto( `${ SITE }/shop/?add-to-cart=${ id }` );
		}

		const found = [];
		const check = async ( name, width, frame ) => {
			const { count, cut } = await page.evaluate( prices, frame );
			assert.ok( count, `prices in ${ name } at ${ width }` );
			found.push(
				...cut.map( ( price ) => `${ name } at ${ width }: ${ price }` )
			);
		};
		// A window 320 wide with a scrollbar leaves 304 for the page.
		for ( const width of [ 304, 320, 360, 390, 401 ] ) {
			await page.setViewportSize( { width, height: 844 } );

			await page.goto( `${ SITE }/shop/` );
			await page.locator( '.wc-block-mini-cart__button' ).click();
			await page
				.locator(
					'.wc-block-mini-cart__drawer a.wc-block-components-product-name:not([hidden])'
				)
				.first()
				.waitFor();
			await check(
				'the cart drawer',
				width,
				'.wc-block-mini-cart__items'
			);

			await page.goto( `${ SITE }/cart/` );
			await page
				.locator( '.wc-block-cart a.wc-block-components-product-name' )
				.first()
				.waitFor();
			await check( 'the cart', width, '.wc-block-cart__main' );

			await page.goto( `${ SITE }/checkout/` );
			await page
				.locator( '.wc-block-components-order-summary-item' )
				.first()
				.waitFor();
			// On a phone the summary is below the form, above the button.
			await check(
				'the order summary',
				width,
				'.checkout-order-summary-block-fill'
			);

			await page.goto( order );
			await check(
				'the order confirmation',
				width,
				'.wc-block-order-confirmation-totals'
			);
		}
		assert.deepEqual( found, [] );
		await context.close();
	},
};

// Prices with more figures than those of the other products, on sale, and an order with a large total.
const DEAR = `
$products = array();
foreach ( array( 'Bud vase in green' => array( 1500, 1250 ), 'Hand-thrown oil jug' => array( 15345.67, 12345.67 ) ) as $name => $price ) {
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $name, 'regular_price' => $price[0], 'sale_price' => $price[1] ) );
	$products[] = $product->save();
}
$order = wc_create_order();
$order->add_product( wc_get_product( end( $products ) ), 2 );
$order->calculate_totals();
echo wp_json_encode( array( 'products' => $products, 'order' => $order->get_checkout_order_received_url() ) );`;

const stop = await serve();
const giveBack = borrow();
let browser;
try {
	wp( 'eval', SHOP, '--user=admin' );
	browser = await chromium.launch( {
		handleSIGINT: false,
		handleSIGTERM: false,
	} );
	for ( const [ name, test ] of Object.entries( tests ) ) {
		try {
			await test( { browser } );
			console.log( `ok, ${ name }` );
		} catch ( error ) {
			console.error( `FAILED, ${ name }\n${ error.stack }` );
			process.exitCode = 1;
		}
	}
} finally {
	await browser?.close();
	giveBack();
	stop();
}
