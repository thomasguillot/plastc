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
import { SITE, serve, signIn, wp } from './site.mjs';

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
	array( 'page', 'Crowded page', 'publish', '', '', '2020-01-01 00:00:00' ),
	array( 'page', 'Two searches', 'publish', '', '<!-- wp:search {"label":"Things","className":"is-style-icon","query":{"post_type":"post"}} /-->' ),
) as $item ) {
	$ids[] = wp_insert_post( array( 'post_type' => $item[0], 'post_title' => $item[1], 'post_status' => $item[2], 'post_password' => $item[3], 'post_content' => $item[4] ?? '', 'post_date' => $item[5] ?? '' ) );
}
for ( $i = 0; $i < 25; $i++ ) {
	$ids[] = wp_insert_post( array( 'post_type' => 'post', 'post_title' => "Crowded $i", 'post_status' => 'publish' ) );
}
if ( class_exists( 'WooCommerce' ) ) {
	foreach ( array( 'visible', 'search', 'catalog', 'protected', 'hidden', 'hidden', 'hidden', 'hidden', 'hidden' ) as $kind ) {
		$product = new WC_Product_Simple();
		$product->set_name( "Zephyr $kind" );
		$product->set_regular_price( 'search' === $kind ? '' : '1234.5' );
		$product->set_catalog_visibility( 'protected' === $kind ? 'visible' : $kind );
		$product->set_post_password( 'protected' === $kind ? 'secret' : '' );
		$ids[] = $product->save();
	}
	$product = new WC_Product_Simple();
	$product->set_name( 'Lamp' );
	$product->set_description( 'A zephyr of light.' );
	$product->set_regular_price( '20' );
	$product->set_sale_price( '15' );
	$ids[] = $product->save();
	$product = new WC_Product_Simple();
	$product->set_name( 'Lantern' );
	$product->set_description( 'For a crowded table.' );
	$product->set_regular_price( '30' );
	$product->set_date_created( '2020-01-01' );
	$ids[] = $product->save();
}
echo implode( ' ', $ids );`;

// The header of an earlier version, saved in the Site Editor. The menu is the theme's own.
const OLD_HEADER = `
$id = wp_insert_post( array( 'post_type' => 'wp_template_part', 'post_name' => 'header', 'post_title' => 'Header', 'post_status' => 'publish', 'post_content' => '<!-- wp:group {"className":"plastc-header","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group plastc-header"><!-- wp:navigation {"overlay":"navigation-overlay"} /--><!-- wp:search {"label":"Site search","buttonPosition":"no-button","className":"plastc-header-search"} /--></div><!-- /wp:group -->' ) );
wp_set_object_terms( $id, 'plastc', 'wp_theme' );
wp_set_object_terms( $id, 'header', 'wp_template_part_area' );
echo $id;`;

// The header of the first version, as the Site Editor saves it. Its field is hidden on phones.
const FIRST_HEADER = OLD_HEADER.replace(
	/<!-- wp:group [\s\S]*<!-- \/wp:group -->/,
	'<!-- wp:group {"className":"plastc-header","layout":{"type":"constrained"}} --><div class="wp-block-group plastc-header"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} --><div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} --><div class="wp-block-group"><!-- wp:site-title {"level":0} /--><!-- wp:navigation {"overlay":"navigation-overlay"} /--></div><!-- /wp:group --><!-- wp:search {"label":"Site search","buttonPosition":"no-button","metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /--></div><!-- /wp:group --></div><!-- /wp:group -->'
);

// A Search block that WordPress draws with its smallest width in the editor.
const WIDE_SEARCH =
	'<!-- wp:search {"label":"Things","buttonPosition":"button-outside","className":"is-style-icon"} /-->';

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
		if ( ! searchParams.get( 'rest_route' ).startsWith( '/wp/v2/' ) ) {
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
							'Lamp $15.00 incl. VAT',
							'Zephyr search',
							'Zephyr visible $1,234.50 incl. VAT',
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
			store ? 5 : 2
		);
	},

	async 'keeps to the post type of its block'( { page, ids } ) {
		await page.goto( `${ SITE }/?page_id=${ ids[ 6 ] }` );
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
		assert.equal( asked.length, 2 );
	},

	async 'sends one search for a word, and never two at a time'( { page } ) {
		let running = 0;
		let most = 0;
		const asked = await pretend( page, async () => {
			most = Math.max( most, ++running );
			await new Promise( ( resolve ) => setTimeout( resolve, 1200 ) );
			running--;
			return [ 'One' ];
		} );
		await page.goto( SITE );
		await page.click( ICON );
		// Typed by the page itself, so that a slow machine does not look like a slow typist.
		await page.evaluate( async ( field ) => {
			const input = document.querySelector( field );
			for ( const letter of 'accessibility' ) {
				input.value += letter;
				input.dispatchEvent( new window.InputEvent( 'input' ) );
				await new Promise( ( resolve ) => setTimeout( resolve, 250 ) );
			}
		}, FIELD );
		await page.waitForTimeout( 600 );
		assert.deepEqual( asked, [ 'accessibility' ] );
		await page.keyboard.type( ' audits', { delay: 450 } );
		await page.waitForFunction(
			() => document.querySelector( '[open] [role="status"]' ).textContent
		);
		assert.equal( most, 1 );
		assert.equal( asked.at( -1 ), 'accessibility audits' );
		assert.ok( asked.length <= 4, asked.join() );
	},

	async 'shows the one page and the one product among many posts'( {
		page,
		store,
	} ) {
		await page.goto( SITE );
		await page.click( ICON );
		await page.keyboard.type( 'crowded' );
		await page.waitForSelector( '[open] [role="group"]' );
		const found = await results( page );
		const [ pages, posts ] = found.slice( -2 );
		assert.deepEqual(
			found.slice( 0, -2 ),
			store ? [ [ 'Products', 'Lantern $30.00 incl. VAT' ] ] : []
		);
		assert.deepEqual( pages, [ 'Pages', 'Crowded page' ] );
		assert.equal( posts.length, 5 );
	},

	async 'leaves a search at every width to every header'( { page } ) {
		const inHeader = page.locator( `.plastc-header-search, ${ ICON }` );
		const inMenu = page.locator( '.plastc-overlay-search' );
		for ( const header of [ '', OLD_HEADER ] ) {
			const id =
				header && wp( 'eval', header ).trim().split( '\n' ).pop();
			try {
				for ( const width of [ 390, 700 ] ) {
					await page.setViewportSize( { width, height: 800 } );
					await page.goto( SITE );
					const isThere = await inHeader.isVisible();
					await page.click(
						'.wp-block-navigation__responsive-container-open'
					);
					await page.waitForSelector( '[aria-modal="true"]' );
					assert.ok(
						isThere || ( await inMenu.isVisible() ),
						`${ width }, ${ header ? 'saved' : 'new' } header`
					);
					assert.equal( await inMenu.isVisible(), !! header );
				}
			} finally {
				if ( id ) {
					wp( 'post', 'delete', id, '--force' );
				}
			}
		}
	},

	async 'shows the icon picked for the field of an earlier header'( {
		browser,
		page,
	} ) {
		const id = wp( 'eval', FIRST_HEADER ).trim().split( '\n' ).pop();
		const editor = await signIn( browser );
		try {
			await editor.goto(
				`${ SITE }/wp-admin/site-editor.php?p=/wp_template_part/plastc//header&canvas=edit`
			);
			const block = editor
				.frameLocator( 'iframe[name="editor-canvas"]' )
				.locator( '[data-type="core/search"]' );
			await block.waitFor( { state: 'attached' } );
			// The Navigation block picks its menu a moment later, which is a step of its own.
			await editor.waitForFunction( () => {
				const { getBlockAttributes, getBlocksByName } =
					window.wp.data.select( 'core/block-editor' );
				const [ menu ] = getBlocksByName( 'core/navigation' );
				return getBlockAttributes( menu ).ref;
			} );
			await editor.evaluate( async () => {
				const { dispatch, select } = window.wp.data;
				const [ search ] =
					select( 'core/block-editor' ).getBlocksByName(
						'core/search'
					);
				const { className = '' } =
					select( 'core/block-editor' ).getBlockAttributes( search );
				await dispatch( 'core/block-editor' ).updateBlockAttributes(
					search,
					{ className: `${ className } is-style-icon`.trim() }
				);
			} );
			await editor.waitForFunction( () => {
				const { getBlockAttributes, getBlocksByName } =
					window.wp.data.select( 'core/block-editor' );
				const [ search ] = getBlocksByName( 'core/search' );
				return ! getBlockAttributes( search ).metadata?.blockVisibility;
			} );
			const step = ( name ) =>
				editor.evaluate( async ( action ) => {
					const { dispatch, select } = window.wp.data;
					const [ search ] =
						select( 'core/block-editor' ).getBlocksByName(
							'core/search'
						);
					await dispatch( 'core/editor' )[ action ]();
					await new Promise( ( resolve ) =>
						setTimeout( resolve, 300 )
					);
					const { className, metadata } =
						select( 'core/block-editor' ).getBlockAttributes(
							search
						);
					return [
						className ?? '',
						metadata?.blockVisibility?.viewport?.mobile,
					];
				}, name );
			assert.deepEqual( await step( 'undo' ), [ '', false ] );
			const [ redone, onPhones ] = await step( 'redo' );
			assert.equal( redone, 'is-style-icon' );
			assert.notEqual( onPhones, false );
			await editor.evaluate( async () => {
				const { dispatch } = window.wp.data;
				await dispatch( 'core/editor' ).savePost();
				await dispatch( 'core/block-editor' ).clearSelectedBlock();
				dispatch( 'core/editor' ).setDeviceType( 'Mobile' );
			} );
			await editor.waitForTimeout( 1000 );
			const box = await block.boundingBox();
			assert.ok( await block.isVisible(), 'in the editor' );
			assert.ok( box.width >= 24 && box.height >= 24 );

			for ( const width of [ 320, 390, 700, 1200 ] ) {
				await page.setViewportSize( { width, height: 800 } );
				await page.goto( SITE );
				assert.ok( await page.isVisible( ICON ), `at ${ width }` );
				const [ title, icon ] = await Promise.all(
					[ 'header .wp-block-site-title', ICON ].map( ( part ) =>
						page.locator( part ).first().boundingBox()
					)
				);
				assert.ok(
					icon.y < title.y + title.height,
					`in one row at ${ width }`
				);
			}
			await page.setViewportSize( { width: 390, height: 800 } );
			await page.click(
				'.wp-block-navigation__responsive-container-open'
			);
			await page.waitForSelector( '[aria-modal="true"]' );
			assert.equal(
				await page.isVisible( '.plastc-overlay-search' ),
				false
			);
		} finally {
			await editor.close();
			wp( 'post', 'delete', id, '--force' );
		}
	},

	async 'is a round icon in the editor, whatever block it was'( {
		browser,
	} ) {
		const id = wp(
			'post',
			'create',
			'--post_type=page',
			`--post_content=${ WIDE_SEARCH }`,
			'--porcelain'
		).trim();
		const editor = await signIn( browser );
		try {
			await editor.goto(
				`${ SITE }/wp-admin/post.php?post=${ id }&action=edit`
			);
			const box = await editor
				.frameLocator( 'iframe[name="editor-canvas"]' )
				.locator(
					'[data-type="core/search"] .wp-block-search__inside-wrapper'
				)
				.boundingBox();
			assert.deepEqual( [ box.width, box.height ], [ 40, 40 ] );
		} finally {
			await editor.close();
			wp( 'post', 'delete', id, '--force' );
		}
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
		await message.getByText( 'No results found.' ).waitFor();
		assert.equal(
			await page.locator( '[open] [role="option"]' ).count(),
			0
		);
		assert.equal(
			await page.getAttribute( FIELD, 'aria-expanded' ),
			'false'
		);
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

		await page.evaluate( ( isCommand ) => {
			document.dispatchEvent(
				new window.KeyboardEvent( 'keydown', {
					key: 'k',
					metaKey: isCommand,
					ctrlKey: ! isCommand,
				} )
			);
		}, isMac );
		assert.ok( await isOpen() );
		await page.keyboard.press( 'Escape' );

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
			wp( 'option', 'update', 'woocommerce_calc_taxes', 'yes' );
			wp(
				'option',
				'update',
				'woocommerce_price_display_suffix',
				'incl. VAT'
			);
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
			if ( store ) {
				wp( 'option', 'update', 'woocommerce_calc_taxes', 'no' );
				wp( 'option', 'delete', 'woocommerce_price_display_suffix' );
			}
		}
	}
} finally {
	stop();
}
