/**
 * Checks in a browser that the buttons look the way plastc.css draws them, and
 * that a color chosen for buttons shows. The buttons of the theme are opaque
 * gradients, which would cover it, so a button with a color of its own gets
 * translucent light and shade instead, and no other button does.
 *
 * plastc-buttons.json holds what Chromium computes for each button on a page
 * that loads plastc.css 1.0.0. Read it again when the library changes.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/buttons.mjs
 */

import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { after, before, describe, it } from 'node:test';
import { chromium } from 'playwright';
import { SITE, serve, wp } from './site.mjs';

const CHOSEN = { color: { background: '#123456' } };

const button = ( id, style = '', attributes = {} ) =>
	`<!-- wp:button ${ JSON.stringify( {
		className: style,
		...attributes,
	} ) } --><div id="${ id }" class="wp-block-button ${ style }"><a class="wp-block-button__link wp-element-button${
		attributes.style
			? ' has-background" style="background-color:#123456'
			: ''
	}" href="#">${ id }</a></div><!-- /wp:button -->`;
const group = ( id, attributes = {} ) =>
	`<!-- wp:group ${ JSON.stringify( {
		className: 'is-style-well',
		...attributes,
	} ) } --><div class="wp-block-group is-style-well">${ button(
		id
	) }${ button( `${ id }-signal`, 'is-style-signal' ) }${ button(
		`${ id }-danger`,
		'is-style-danger'
	) }</div><!-- /wp:group -->`;
const CONTENT = [
	button( 'plain' ),
	button( 'signal', 'is-style-signal' ),
	button( 'go', 'is-style-go' ),
	button( 'quiet', 'is-style-quiet' ),
	button( 'danger', 'is-style-danger' ),
	button( 'own', '', { style: CHOSEN } ),
	group( 'grouped' ),
	group( 'colored', { style: { elements: { button: CHOSEN } } } ),
	'<!-- wp:search {"label":"Search","buttonText":"Search"} /-->',
].join( '' );

const BUTTONS = {
	plain: '#plain a',
	signal: '#signal a',
	go: '#go a',
	danger: '#danger a',
	own: '#own a',
	grouped: '#grouped a',
	'grouped signal': '#grouped-signal a',
	'grouped danger': '#grouped-danger a',
	colored: '#colored a',
	'colored signal': '#colored-signal a',
	'colored danger': '#colored-danger a',
	search: 'main .wp-block-search__button',
	comment: '.wp-block-post-comments-form [type="submit"]',
};
const ALWAYS = [ 'own', 'colored', 'colored signal', 'colored danger' ];

const read = ( file ) =>
	JSON.parse(
		fs.readFileSync( path.join( import.meta.dirname, file ), 'utf8' )
	);

let stop, browser, page, post;

const choose = async ( styles, settings = {} ) => {
	const json = JSON.stringify( {
		version: 3,
		isGlobalStylesUserThemeJSON: true,
		settings,
		styles,
	} );
	wp(
		'eval',
		`wp_update_post( wp_slash( array( 'ID' => WP_Theme_JSON_Resolver::get_user_global_styles_post_id(), 'post_content' => base64_decode( '${ Buffer.from(
			json
		).toString( 'base64' ) }' ) ) ) );`,
		'--user=admin'
	);
	await page.goto( post );
	await page.addStyleTag( {
		content: '* { transition: none !important }',
	} );
};

before( async () => {
	stop = await serve();
	browser = await chromium.launch();
	page = await browser.newPage();
	const id = wp(
		'eval',
		`echo wp_insert_post( wp_slash( array( 'post_title' => 'Buttons', 'post_status' => 'publish', 'comment_status' => 'open', 'post_content' => '${ CONTENT }' ) ) );`
	);
	post = `${ SITE }/?p=${ id }`;
} );

after( async () => {
	await choose( {} );
	wp( 'post', 'delete', new URL( post ).searchParams.get( 'p' ), '--force' );
	await browser.close();
	stop();
} );

describe( 'The buttons look like plastc.css', () => {
	// Runs in the page. The color under a gradient does not show, so it is left out.
	const look = ( node ) => {
		const style = window.getComputedStyle( node );
		const image = style.backgroundImage;
		return Object.fromEntries( [
			[ 'background', image === 'none' ? style.backgroundColor : image ],
			...[
				'color',
				'boxShadow',
				'border',
				'borderRadius',
				'outline',
				'height',
				'paddingLeft',
				'paddingRight',
				'fontSize',
				'fontWeight',
				'translate',
				'scale',
			].map( ( name ) => [ name, style[ name ] ] ),
		] );
	};
	const states = {
		rest: () => {},
		hovered: ( element ) => element.hover(),
		pressed: async ( element ) => {
			await element.hover();
			await page.mouse.down();
		},
		focused: ( element ) =>
			element.evaluate( ( node ) =>
				node.focus( { focusVisible: true } )
			),
		disabled: ( element ) =>
			element.evaluate( ( node ) =>
				node.setAttribute( 'aria-disabled', 'true' )
			),
	};
	const library = read( 'plastc-buttons.json' );
	const dark = read( '../styles/dark.json' );

	for ( const [ scheme, { styles, settings } ] of Object.entries( {
		light: {},
		dark,
	} ) ) {
		it( `in the ${ scheme } style`, async () => {
			await choose( styles ?? {}, settings );
			for ( const [ name, looks ] of Object.entries(
				library[ scheme ]
			) ) {
				const element = page.locator( `#${ name } a` );
				for ( const [ state, enter ] of Object.entries( states ) ) {
					await enter( element );
					assert.deepEqual(
						await element.evaluate( look ),
						looks[ state ],
						`${ name }, ${ state }`
					);
					await page.mouse.move( 0, 0 );
					await page.mouse.up();
					await element.evaluate( ( node ) => node.blur() );
				}
			}
		} );
	}
} );

describe( 'A color chosen for', () => {
	let shade, defaults;

	const looks = async ( { hover } = {} ) => {
		const found = {};
		for ( const [ name, selector ] of Object.entries( BUTTONS ) ) {
			const element = page.locator( selector );
			if ( hover ) {
				await element.hover();
			}
			found[ name ] = await element.evaluate( ( node ) => {
				const { backgroundColor, backgroundImage } =
					window.getComputedStyle( node );
				return [ backgroundColor, backgroundImage ];
			} );
		}
		return found;
	};
	const expected = ( chosen ) => ( {
		...defaults,
		...Object.fromEntries(
			chosen.map( ( name ) => [ name, [ 'rgb(18, 52, 86)', shade ] ] )
		),
	} );
	// The comment button has the color of Signal, whatever the other buttons have.
	const shaded = ( chosen ) => ( {
		...expected( chosen ),
		comment: [ defaults.comment[ 0 ], shade ],
	} );

	before( async () => {
		await choose( {} );
		shade = await page.evaluate( () => {
			document.body.style.backgroundImage = 'var(--k-shade)';
			return window.getComputedStyle( document.body ).backgroundImage;
		} );
		await page.goto( post );
		defaults = await looks();
	} );

	it( 'a button or the buttons of a block shows there, and nowhere else', () => {
		for ( const [ name, [ color, image ] ] of Object.entries( defaults ) ) {
			if ( ALWAYS.includes( name ) ) {
				assert.deepEqual(
					[ color, image ],
					[ 'rgb(18, 52, 86)', shade ],
					name
				);
			} else {
				assert.doesNotMatch(
					color + image,
					/rgba/,
					`${ name } is solid`
				);
				assert.match( image, /gradient/, name );
			}
		}
	} );

	it( 'every button shows on all but the ones with a style', async () => {
		await choose( { elements: { button: CHOSEN } } );
		assert.deepEqual(
			await looks(),
			shaded( [ 'plain', 'grouped', 'search' ] )
		);
	} );

	for ( const [ place, blocks, chosen ] of [
		[
			'the Button block',
			{ 'core/button': CHOSEN },
			[ 'plain', 'grouped', 'comment' ],
		],
		[
			'the Signal style',
			{ 'core/button': { variations: { signal: CHOSEN } } },
			[ 'signal', 'grouped signal', 'comment' ],
		],
		[
			'the Danger style',
			{ 'core/button': { variations: { danger: CHOSEN } } },
			[ 'danger', 'grouped danger' ],
		],
		[
			'the buttons in a style of Group',
			{
				'core/group': {
					variations: { well: { elements: { button: CHOSEN } } },
				},
			},
			[ 'grouped' ],
		],
	] ) {
		it( `${ place } shows there, and nowhere else`, async () => {
			await choose( { blocks } );
			assert.deepEqual( await looks(), expected( chosen ) );
		} );
	}

	it( 'the Signal style keeps the shadow of a colored button when hovered', async () => {
		await choose( {
			blocks: { 'core/button': { variations: { signal: CHOSEN } } },
		} );
		for ( const name of [ 'signal', 'comment' ] ) {
			const element = page.locator( BUTTONS[ name ] );
			await element.hover();
			assert.match(
				await element.evaluate(
					( node ) => window.getComputedStyle( node ).boxShadow
				),
				/^rgba\(255, 255, 255, 0\.34\)/,
				name
			);
		}
	} );

	it( 'hovered buttons shows only while they are hovered', async () => {
		await choose( { elements: { button: { ':hover': CHOSEN } } } );
		assert.deepEqual( await looks(), defaults );
		assert.deepEqual(
			await looks( { hover: true } ),
			shaded( [ 'plain', 'grouped', 'search' ] )
		);
	} );
} );
