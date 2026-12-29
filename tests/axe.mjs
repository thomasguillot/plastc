/**
 * Runs axe-core on patterns and pages, in the styles Default and Dark, at 1280, 390
 * and 320 pixels, and looks for sideways scrolling.
 *
 * A pattern is put alone on a page of its own, between the header and the footer.
 * A header, a footer or the small-screen menu takes the place of the part it is
 * made for. An address is opened as it is. The parts in STATES are opened first.
 * Without a name, every pattern that the inserter offers and every part is checked.
 * What the script adds to the site, it removes again.
 *
 * Run bin/install-wordpress.sh first. It needs no other setup, and nothing for an
 * address of another site.
 *
 * Usage: node tests/axe.mjs [pattern, part or address...]
 * Such as: node tests/axe.mjs stats shop-reviews cart-drawer /sample-page/
 */

/* eslint-disable no-console -- command-line script. */
import { createRequire } from 'node:module';
import { chromium } from 'playwright';
import { SHOP, SITE, SLUG, borrow, serve, wp } from './site.mjs';
import { properties, read } from './styles.mjs';

const AXE = createRequire( import.meta.url ).resolve( 'axe-core' );
// The rules that accessibility.txt names.
const TAGS = [
	'wcag2a',
	'wcag2aa',
	'wcag21a',
	'wcag21aa',
	'wcag22aa',
	'best-practice',
];
// The patterns that open a page. They have to bring a level 1 heading.
const OPENERS = [ 'hero-readout', 'shop-hero', 'shop-home' ];
const WIDTHS = [ 1280, 390, 320 ];

// What styles/dark.json changes, and the values the Default style has for it. The
// other values of the Default style would undo the rules for reduced motion.
const dark = properties( read( 'styles/dark.json' ) );
const SCHEMES = {
	light: properties( read( 'theme.json' ) ).filter( ( [ name ] ) =>
		dark.some( ( [ changed ] ) => changed === name )
	),
	dark,
};
const PAGES_AT_ONCE = 4;

// Reports that do not come from the theme. A selector limits one to the elements
// whose markup matches, and closed to patterns that do not open a page.
const EXPECTED = [
	{
		rule: 'page-has-heading-one',
		closed: true,
		why: 'a pattern that does not open a page brings no level 1 heading',
	},
	{
		rule: 'aria-prohibited-attr',
		selector: /rating/,
		why: 'the stars of a rating are markup of WooCommerce',
	},
	{
		rule: 'heading-order',
		selector: /id="reply-title"/,
		why: 'WordPress prints the heading of the comment form at level 3',
	},
	{
		rule: 'region',
		selector: /a11y-speak/,
		why: 'a hidden line that WordPress adds for screen readers',
	},
];

const LIST = `
$list = array();
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	if ( str_starts_with( $pattern['name'], '${ SLUG }/' ) ) {
		$list[] = array( 'name' => substr( $pattern['name'], ${ SLUG.length + 1 } ), 'inserter' => $pattern['inserter'] ?? true, 'types' => $pattern['blockTypes'] ?? array() );
	}
}
echo wp_json_encode( $list );`;

// The last line, because PHP or WP-CLI may print notices before it.
const lastLine = ( output ) => output.trim().split( '\n' ).pop();

const page = ( name ) => `
$content = WP_Block_Patterns_Registry::get_instance()->get_registered( '${ SLUG }/${ name }' )['content'];
$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'pattern-${ name }', 'post_title' => '${ name }', 'post_content' => $content, 'meta_input' => array( '_wp_page_template' => 'page-no-title' ) ) ) );
echo wp_json_encode( array( $id, get_permalink( $id ) ) );`;

const part = ( name, area ) => `
$content = WP_Block_Patterns_Registry::get_instance()->get_registered( '${ SLUG }/${ name }' )['content'];
$id = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template_part', 'post_status' => 'publish', 'post_name' => '${ area }', 'post_title' => '${ area }', 'post_content' => $content ) ) );
wp_set_object_terms( $id, '${ SLUG }', 'wp_theme' );
wp_set_object_terms( $id, '${ area }', 'wp_template_part_area' );
echo wp_json_encode( array( $id, home_url( '/' ) ) );`;

const isAddress = ( name ) => name.startsWith( '/' ) || name.includes( '://' );

const MENU = 'header .wp-block-navigation__responsive-container-open';

// The parts that show only after a click. open() says whether the part exists at this width.
const STATES = {
	'open-menu': {
		path: '/',
		open: async ( tab ) => {
			if ( ! ( await tab.locator( MENU ).isVisible() ) ) {
				return false;
			}
			await tab.click( MENU );
			await tab.waitForSelector( '[aria-modal="true"]' );
			return true;
		},
	},
	'search-panel': {
		path: '/',
		open: async ( tab ) => {
			await tab.click( 'header [data-plastc-search]' );
			await tab.keyboard.type( 'mug' );
			await tab.waitForSelector( '[open] [role="option"]' );
			return true;
		},
	},
	filters: {
		path: '/shop/',
		open: async ( tab, width ) => {
			if ( width > 781 ) {
				return false;
			}
			await tab
				.getByRole( 'button', { name: 'Filter products' } )
				.click();
			await tab.waitForSelector( '.is-overlay-opened' );
			return true;
		},
	},
	'open-filter': {
		path: '/shop/',
		open: async ( tab, width ) => {
			if ( width <= 781 ) {
				return false;
			}
			await tab.locator( '.plastc-key', { hasText: 'Price' } ).click();
			await tab.waitForSelector( '.plastc-key-panel:popover-open' );
			return true;
		},
	},
	'cart-drawer': {
		path: '/shop/',
		open: async ( tab ) => {
			const add = tab
				.locator( '.wc-block-components-product-button__button' )
				.first();
			await add.click();
			await add.getByText( '1 in cart' ).waitFor();
			await tab.click( '.wc-block-mini-cart__button' );
			await tab.waitForSelector(
				'.wc-block-mini-cart__drawer .wc-block-cart-items'
			);
			return true;
		},
	},
};

/**
 * Checks one address at every width and in both styles.
 *
 * @param {Object}                                           browser Browser.
 * @param {string}                                           url     Address.
 * @param {(tab: Object, width: number) => Promise<boolean>} open    Gets the page and the width. Opens a part of the page, or returns false when there is none.
 * @return {Promise<Object>} The status of the page, what is wrong, each with the
 *                           places it was found, how many elements each rule could
 *                           not decide, and why the check stopped early, if it did.
 */
async function audit( browser, url, open = async () => true ) {
	const found = new Map();
	const undecided = new Map();
	let checked = 0;
	let status;
	let failed;
	const add = ( key, place, nodes = [] ) => {
		const report = found.get( key ) ?? {
			places: new Set(),
			nodes: new Map(),
		};
		report.places.add( place );
		nodes.forEach( ( [ target, html ] ) =>
			report.nodes.set( target, html )
		);
		found.set( key, report );
	};

	const visit = async ( width ) => {
		const tab = await browser.newPage( {
			viewport: { width, height: width > 600 ? 900 : 844 },
			reducedMotion: 'reduce',
		} );
		const response = await tab.goto( url, { waitUntil: 'load' } );
		status = response.status();
		if ( status >= 400 && status !== 404 ) {
			throw new Error( `${ url } answered ${ status }.` );
		}
		await tab.evaluate( () => window.document.fonts.ready );
		await tab.waitForLoadState( 'networkidle' );
		if ( ! ( await open( tab, width ) ) ) {
			await tab.close();
			return;
		}
		checked++;
		await tab.addScriptTag( { path: AXE } );

		for ( const [ scheme, values ] of Object.entries( SCHEMES ) ) {
			await tab.evaluate( ( list ) => {
				const { style } = window.document.documentElement;
				list.forEach( ( [ name, value ] ) =>
					style.setProperty( name, value )
				);
			}, values );
			const place = `${ width } ${ scheme }`;
			const { violations, incomplete, sideways } = await tab.evaluate(
				async ( tags ) => {
					const { axe, document } = window;
					const results = await axe.run( document, {
						runOnly: { type: 'tag', values: tags },
						resultTypes: [ 'violations', 'incomplete' ],
					} );
					const { clientWidth, scrollWidth } =
						document.documentElement;
					return {
						violations: results.violations.map(
							( { id, help, nodes } ) => ( {
								id,
								help,
								nodes: nodes.map( ( { target, html } ) => [
									target.join( ' ' ),
									html,
								] ),
							} )
						),
						incomplete: results.incomplete.map(
							( { id, nodes } ) => ( {
								id,
								targets: nodes.map( ( { target } ) =>
									target.join( ' ' )
								),
							} )
						),
						sideways: scrollWidth - clientWidth,
					};
				},
				TAGS
			);
			for ( const { id, help, nodes } of violations ) {
				add( `${ id }: ${ help }`, place, nodes );
			}
			for ( const { id, targets } of incomplete ) {
				undecided.set(
					id,
					new Set( [ ...( undecided.get( id ) ?? [] ), ...targets ] )
				);
			}
			if ( sideways > 0 ) {
				add( 'sideways scrolling', place );
			}
		}
		await tab.close();
	};
	try {
		for ( const width of WIDTHS ) {
			await visit( width );
		}
	} catch ( error ) {
		failed = error.message.split( '\n' )[ 0 ];
	}
	if ( ! checked && ! failed ) {
		failed = 'the part opens at no width.';
	}
	return { status, failed, found, undecided, checked };
}

/**
 * Says what was found, and returns how many reports are not expected.
 *
 * @param {string}  name             Pattern or address.
 * @param {Object}  result           Result of audit().
 * @param {number}  result.status    Status of the page.
 * @param {string}  result.failed    Why the check stopped early.
 * @param {Map}     result.found     What is wrong.
 * @param {Map}     result.undecided What could not be decided.
 * @param {number}  result.checked   Number of widths.
 * @param {boolean} closed           Whether it is a pattern that does not open a page.
 * @return {number} Reports that are not expected.
 */
function print( name, { status, failed, found, undecided, checked }, closed ) {
	let count = 0;
	const lines = [];
	if ( failed ) {
		count++;
		lines.push( `  not checked to the end: ${ failed }` );
	}
	for ( const [ key, { places, nodes } ] of found ) {
		const expected = EXPECTED.find(
			( item ) =>
				key.startsWith( `${ item.rule }:` ) &&
				( ! item.closed || closed ) &&
				( ! item.selector ||
					[ ...nodes.values() ].every( ( html ) =>
						item.selector.test( html )
					) )
		);
		if ( expected ) {
			lines.push(
				`  expected, ${ key.split( ':' )[ 0 ] }: ${ expected.why }`
			);
			continue;
		}
		count++;
		const where =
			places.size === checked * Object.keys( SCHEMES ).length
				? 'everywhere'
				: [ ...places ].join( ', ' );
		lines.push( `  ${ key } (${ where })` );
		lines.push(
			...[ ...nodes.keys() ]
				.slice( 0, 5 )
				.map( ( target ) => `    ${ target }` )
		);
	}
	for ( const [ rule, targets ] of undecided ) {
		const unit = targets.size === 1 ? 'element' : 'elements';
		lines.push( `  not decided, ${ rule }: ${ targets.size } ${ unit }` );
	}
	const title = ! status || status === 200 ? name : `${ name } (${ status })`;
	console.log( [ `${ title }: ${ count || 'ok' }`, ...lines ].join( '\n' ) );
	return count;
}

const args = process.argv.slice( 2 );
const addresses = args.filter( isAddress );
const states = args.length
	? args.filter( ( name ) => STATES[ name ] )
	: Object.keys( STATES );
let names = args.filter( ( name ) => ! isAddress( name ) && ! STATES[ name ] );
const local =
	! args.length ||
	names.length ||
	states.length ||
	addresses.some(
		( url ) => url.startsWith( '/' ) || url.startsWith( SITE )
	);

const started = Date.now();
let stop;
let browser;
let giveBack;
let reports = 0;
try {
	if ( local ) {
		stop = await serve();
		wp( 'plugin', 'activate', 'woocommerce', '--quiet' );
	}

	let patterns = [];
	if ( names.length || ! args.length ) {
		// WordPress registers the cached patterns before the code of an eval runs,
		// so the list has to come from a run of its own.
		wp( 'eval', 'wp_get_theme()->delete_pattern_cache();' );
		const all = JSON.parse( lastLine( wp( 'eval', LIST ) ) );
		names = names.map( ( name ) => name.replace( `${ SLUG }/`, '' ) );
		const unknown = names.filter(
			( name ) => ! all.some( ( pattern ) => pattern.name === name )
		);
		if ( unknown.length ) {
			throw new Error(
				`No pattern called ${ unknown.join(
					', '
				) }. A new one is on the test site after npm run release:archive.`
			);
		}
		patterns = all.filter( ( { name, inserter } ) =>
			names.length ? names.includes( name ) : inserter
		);
	}
	if ( local ) {
		giveBack = borrow();
		wp( 'eval', SHOP, '--user=admin' );
	}
	// Playwright would end the script itself, before the server is stopped.
	browser = await chromium.launch( {
		handleSIGINT: false,
		handleSIGTERM: false,
	} );
	const partOf = ( { types } ) =>
		types
			.find( ( type ) => type.startsWith( 'core/template-part/' ) )
			?.split( '/' )
			.pop();

	// Pages of their own can be checked side by side.
	const queue = addresses.map( ( url ) => ( {
		name: url,
		url: url.startsWith( '/' ) ? `${ SITE }${ url }` : url,
	} ) );
	for ( const name of states ) {
		const { path, open } = STATES[ name ];
		queue.push( { name, url: `${ SITE }${ path }`, open } );
	}
	for ( const pattern of patterns.filter( ( each ) => ! partOf( each ) ) ) {
		// WP-CLI blocks the script, so this is when Ctrl+C can get through.
		await new Promise( setImmediate );
		const [ , url ] = JSON.parse(
			lastLine( wp( 'eval', page( pattern.name ) ) )
		);
		queue.push( {
			name: pattern.name,
			url,
			closed: ! OPENERS.includes( pattern.name ),
		} );
	}
	const results = new Array( queue.length );
	let next = 0;
	await Promise.all(
		Array.from( { length: PAGES_AT_ONCE }, async () => {
			while ( next < queue.length ) {
				const index = next++;
				results[ index ] = await audit(
					browser,
					queue[ index ].url,
					queue[ index ].open
				);
			}
		} )
	);
	queue.forEach( ( { name, closed }, index ) => {
		reports += print( name, results[ index ], closed );
	} );

	// A part shows on every page, so these go one at a time.
	for ( const pattern of patterns.filter( partOf ) ) {
		const area = partOf( pattern );
		const [ id, url ] = JSON.parse(
			lastLine( wp( 'eval', part( pattern.name, area ) ) )
		);
		const result = await audit(
			browser,
			url,
			area === 'navigation-overlay'
				? STATES[ 'open-menu' ].open
				: undefined
		);
		wp( 'post', 'delete', String( id ), '--force' );
		reports += print( pattern.name, result, true );
	}

	console.log(
		`${ queue.length + patterns.filter( partOf ).length } checked in ${ Math.round(
			( Date.now() - started ) / 1000
		) } seconds, ${ reports } reports`
	);
	process.exitCode = reports ? 1 : 0;
} finally {
	await browser?.close();
	giveBack?.();
	stop?.();
}
