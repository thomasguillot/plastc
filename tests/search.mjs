/**
 * Checks the search dialog in a browser: what it finds and leaves out, its keys,
 * a slow and a broken connection, and the page without JavaScript. Runs with and
 * without WooCommerce.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/search.mjs [chromium] [firefox] [webkit]
 */

/* eslint-disable no-console -- command-line script. */
import assert from 'node:assert/strict';
import * as playwright from 'playwright';
import { SITE, serve, wp } from './site.mjs';

const ENGINES = process.argv.slice( 2 );
const FIELD = '.plastc-search[open] [role="combobox"]';
const ICON = '.wp-site-blocks > header [data-plastc-search]';
const isMac = process.platform === 'darwin';

// Makes something of every kind that a search has to show or to leave out, and prints the IDs.
const CONTENT = `
$ids = array();
foreach ( array(
	array( 'post', 'Zephyr <em>one</em> & two', 'publish', '' ),
	array( 'post', 'Zephyr private', 'private', '' ),
	array( 'post', 'Zephyr draft', 'draft', '' ),
	array( 'post', 'Zephyr protected', 'publish', 'secret' ),
	array( 'page', 'Zephyr page', 'publish', '' ),
	array( 'page', 'Two searches', 'publish', '', '<!-- wp:search {"label":"Things","className":"is-style-icon","query":{"post_type":"post"}} /-->' ),
) as $item ) {
	$ids[] = wp_insert_post( array( 'post_type' => $item[0], 'post_title' => $item[1], 'post_status' => $item[2], 'post_password' => $item[3], 'post_content' => $item[4] ?? '' ) );
}
if ( class_exists( 'WooCommerce' ) ) {
	foreach ( array( 'visible', 'search', 'catalog', 'hidden', 'protected' ) as $kind ) {
		$product = new WC_Product_Simple();
		$product->set_name( "Zephyr $kind" );
		$product->set_regular_price( 'search' === $kind ? '' : '1234.5' );
		$product->set_catalog_visibility( 'protected' === $kind ? 'visible' : $kind );
		$product->set_post_password( 'protected' === $kind ? 'secret' : '' );
		$ids[] = $product->save();
	}
}
echo implode( ' ', $ids );`;

const results = ( page ) =>
	page
		.locator( '[open] [role="group"]' )
		.evaluateAll( ( groups ) =>
			groups.map( ( group ) => [
				group.firstChild.textContent,
				...[ ...group.querySelectorAll( '[role="option"]' ) ]
					.map( ( option ) => option.textContent )
					.sort(),
			] )
		);

const lit = ( page ) =>
	page.evaluate( ( field ) => {
		const id = document
			.querySelector( field )
			.getAttribute( 'aria-activedescendant' );
		const selected = document.querySelectorAll(
			'[open] [aria-selected="true"]'
		);
		return id === ( selected[ 0 ]?.id ?? null ) && selected.length < 2
			? ( selected[ 0 ]?.textContent ?? null )
			: 'the field and the list disagree';
	}, FIELD );

const isRoute = ( url ) => url.searchParams.has( 'rest_route' );

/**
 * Answers the searches of a page in place of WordPress.
 *
 * @param {Object}                                        page   Page.
 * @param {(words: string) => string[]|Promise<string[]>} answer Gets the words, returns a list of titles or throws. May wait.
 * @return {Promise<string[]>} The words that were asked for, added to as they come.
 */
const pretend = async ( page, answer ) => {
	const asked = [];
	await page.route( isRoute, async ( route ) => {
		const { searchParams } = new URL( route.request().url() );
		if ( ! searchParams.has( 'search' ) ) {
			return route.fulfill( { json: [] } );
		}
		if ( searchParams.get( 'subtype' ) !== 'post' ) {
			return route.fulfill( { json: [] } );
		}
		const words = searchParams.get( 'search' );
		asked.push( words );
		try {
			const titles = await answer( words );
			await route
				.fulfill( {
					json: titles.map( ( title, id ) => ( {
						id,
						title,
						url: `${ SITE }/?found=${ id }`,
						subtype: 'post',
					} ) ),
				} )
				.catch( () => {} );
		} catch {
			await route.abort().catch( () => {} );
		}
	} );
	return asked;
};

const tests = {
	async 'finds what a visitor may see'( { page, store } ) {
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'zephyr' );
		await page.waitForSelector( '[open] [role="group"]' );
		assert.deepEqual( await results( page ), [
			...( store
				? [
						[
							'Products',
							'Zephyr search',
							'Zephyr visible $1,234.50',
						],
					]
				: [] ),
			[ 'Pages', 'Zephyr page' ],
			[ 'Posts', 'Zephyr one & two' ],
		] );
		await page.waitForFunction(
			( count ) =>
				document.querySelector( '[open] [role="status"]' )
					.textContent === `Results: ${ count }`,
			store ? 4 : 2
		);
	},

	async 'keeps to the post type of its block'( { page, ids } ) {
		await page.goto( `${ SITE }/?page_id=${ ids[ 5 ] }` );
		assert.equal( await page.locator( '.plastc-search' ).count(), 2 );
		await page.click( 'main [data-plastc-search]' );
		await page.keyboard.type( 'zephyr' );
		await page.waitForSelector( '[open] [role="group"]' );
		assert.deepEqual( await results( page ), [
			[ 'Posts', 'Zephyr one & two' ],
		] );
		await page.keyboard.press( 'Enter' );
		await page.waitForURL( /s=zephyr&post_type=post$/ );
	},

	async 'asks once for words typed fast, and forgets late answers'( {
		page,
	} ) {
		const asked = await pretend( page, async ( words ) => {
			if ( words === 'first' ) {
				await new Promise( ( resolve ) => setTimeout( resolve, 900 ) );
			}
			return [ `About ${ words }` ];
		} );
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'first', { delay: 30 } );
		await page.waitForSelector( '[data-looking]' );
		await page.fill( FIELD, 'second' );
		await page.waitForSelector( '[open] [role="group"]' );
		await page.waitForTimeout( 1000 );
		assert.deepEqual( asked, [ 'first', 'second' ] );
		assert.deepEqual( await results( page ), [
			[ 'Posts', 'About second' ],
		] );

		await page.fill( FIELD, 'first' );
		await page.waitForFunction( () =>
			document
				.querySelector( '[open] [role="group"]' )
				?.textContent.includes( 'About first' )
		);
		await page.fill( FIELD, 'second' );
		assert.deepEqual( await results( page ), [
			[ 'Posts', 'About second' ],
		] );
		assert.equal( asked.length, 3 );
	},

	async 'says when it finds nothing, and when it cannot look'( { page } ) {
		await pretend( page, ( words ) => {
			if ( words === 'broken' ) {
				throw new Error();
			}
			return [];
		} );
		const message = page.locator( '[open] .plastc-search-message' );
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'nothing' );
		await message.getByText( 'Nothing found.' ).waitFor();
		await page.fill( FIELD, 'broken' );
		await message.getByText( 'did not load' ).waitFor();
		assert.equal(
			await page.locator( '[open] [role="option"]' ).textContent(),
			'See all results for “broken”'
		);
		await page.fill( FIELD, '' );
		assert.equal( await message.isVisible(), false );
		assert.equal(
			await page.locator( '[open] [role="option"]' ).count(),
			0
		);
		await page.keyboard.press( 'Enter' );
		assert.equal( await page.locator( FIELD ).isVisible(), true );
		await page.fill( FIELD, 'broken' );
		await page.keyboard.press( 'Enter' );
		await page.waitForURL( /s=broken$/ );
	},

	async 'does not run markup in a title or leave the web'( { page } ) {
		await page.route( isRoute, ( route ) =>
			route.fulfill( {
				json: [
					{
						title: '<img src=x onerror="window.ran=1">Safe',
						url: `${ SITE }/?found=1`,
						subtype: 'post',
					},
					{
						title: 'Unsafe',
						url: 'javascript:window.ran=1',
						subtype: 'post',
					},
				],
			} )
		);
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'safe' );
		await page.waitForSelector( '[open] [role="group"]' );
		const [ [ , ...titles ] ] = await results( page );
		assert.deepEqual( [ ...new Set( titles ) ], [ 'Safe' ] );
		assert.equal( await page.evaluate( () => window.ran ), undefined );
	},

	async 'follows the arrows and opens what they chose'( { page } ) {
		await pretend( page, () => [ 'One', 'Two' ] );
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'word' );
		await page.waitForSelector( '[open] [role="group"]' );
		const all = 'See all results for “word”';
		const seen = [ await lit( page ) ];
		for ( const key of [ 'Down', 'Down', 'Down', 'Down', 'Up', 'Up' ] ) {
			await page.keyboard.press( `Arrow${ key }` );
			seen.push( await lit( page ) );
		}
		assert.deepEqual( seen, [ null, 'One', 'Two', all, null, all, 'Two' ] );
		await page.hover( '[open] [role="option"]' );
		assert.equal( await lit( page ), null );
		await page.keyboard.press( 'ArrowDown' );
		await page.keyboard.press( 'ArrowDown' );
		await page.keyboard.press( 'Enter' );
		await page.waitForURL( /found=1$/ );
	},

	async 'opens and closes with the keys and gives the focus back'( {
		page,
	} ) {
		const shortcut = isMac ? 'Meta+k' : 'Control+k';
		const isOpen = () => page.locator( FIELD ).isVisible();
		const focused = ( selector ) =>
			page.evaluate(
				( wanted ) =>
					document.querySelector( ':focus' )?.matches( wanted ),
				selector
			);
		await page.goto( SITE );
		await page.waitForSelector( `${ ICON }[aria-haspopup="dialog"]` );

		await page.keyboard.press( shortcut );
		assert.ok( await isOpen() );
		assert.ok( await focused( '[role="combobox"]' ) );
		await page.keyboard.press( shortcut );
		await page.waitForFunction(
			() => ! document.querySelector( '.plastc-search[open]' )
		);

		await page.click( ICON );
		await page.keyboard.type( 'word' );
		await page.keyboard.press( 'Escape' );
		assert.equal( await isOpen(), false );
		assert.ok( await focused( '[data-plastc-search]' ) );

		await page.click( ICON );
		await page.mouse.click( 5, 700 );
		assert.equal( await isOpen(), false );

		await page.evaluate( () => {
			document
				.querySelector( 'main' )
				.append( document.createElement( 'textarea' ) );
		} );
		await page.focus( 'textarea' );
		await page.keyboard.press( shortcut );
		assert.equal( await isOpen(), false );

		await page.setViewportSize( { width: 700, height: 800 } );
		await page.click( '.wp-block-navigation__responsive-container-open' );
		await page.waitForSelector( '[aria-modal="true"]' );
		await page.keyboard.press( shortcut );
		assert.equal( await isOpen(), false );
	},

	async 'closes with a cross on a touch screen and with Esc elsewhere'( {
		browser,
	} ) {
		const seen = [];
		// Firefox has no emulation of a touch screen.
		const screens =
			browser.browserType().name() === 'firefox'
				? [ false ]
				: [ false, true ];
		for ( const isTouch of screens ) {
			const page = await browser.newPage( {
				hasTouch: isTouch,
				isMobile: isTouch || undefined,
				viewport: { width: 390, height: 760 },
			} );
			await page.goto( SITE );
			await page.click( ICON );
			const close = page.getByRole( 'button', {
				name: 'Close',
				exact: true,
			} );
			assert.equal( await close.locator( 'kbd' ).isVisible(), ! isTouch );
			assert.equal( await close.locator( 'svg' ).isVisible(), isTouch );
			await page.waitForTimeout( 300 );
			seen.push( await close.boundingBox() );
			await close.click();
			assert.equal( await page.locator( FIELD ).isVisible(), false );
			await page.close();
		}
		assert.ok( seen[ 0 ].width >= 24 && seen[ 0 ].height >= 24 );
		assert.deepEqual( seen.at( -1 ), seen[ 0 ] );
	},

	async 'leads to the search page without JavaScript'( { browser } ) {
		const page = await browser.newPage( { javaScriptEnabled: false } );
		await page.goto( SITE );
		await page.click( ICON );
		await page.waitForURL( /\?s=$/ );
		assert.ok(
			await page.locator( 'main .wp-block-search__input' ).isVisible()
		);
		await page.close();
	},
};

const stop = await serve();
try {
	for ( const store of [ false, true ] ) {
		wp( 'plugin', store ? 'activate' : 'deactivate', 'woocommerce' );
		if ( store ) {
			wp( 'option', 'update', 'woocommerce_coming_soon', 'no' );
		}
		const ids = wp( 'eval', CONTENT )
			.trim()
			.split( '\n' )
			.pop()
			.split( ' ' );
		try {
			for ( const engine of ENGINES.length ? ENGINES : [ 'chromium' ] ) {
				const browser = await playwright[ engine ].launch();
				for ( const [ name, test ] of Object.entries( tests ) ) {
					const page = await browser.newPage();
					const label = `${ engine }, ${ store ? 'with' : 'without' } a store: ${ name }`;
					page.setDefaultTimeout( 10000 );
					page.on( 'pageerror', ( error ) => {
						console.error( `${ label }: ${ error }` );
						process.exitCode = 1;
					} );
					try {
						await test( { browser, page, store, ids } );
						console.log( `ok, ${ label }` );
					} catch ( error ) {
						console.error( `FAILED, ${ label }\n${ error.stack }` );
						process.exitCode = 1;
					}
					await page.close();
				}
				await browser.close();
			}
		} finally {
			wp( 'post', 'delete', ...ids, '--force' );
		}
	}
} finally {
	stop();
}
