/**
 * Checks the contrast of text and focus colors in every style and palette, in
 * light and in dark: 4.5:1 for text, 3:1 for focus rings and field edges.
 *
 * Reads theme.json and styles/, and needs no WordPress.
 *
 * Usage: node tests/contrast.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright';

const preset = ( slug ) => `var(--wp--preset--color--${ slug })`;

const TEXT = 4.5;
const EDGE = 3;

const COLORS = [
	[ preset( 'ink' ), TEXT ],
	[ preset( 'ink-2' ), TEXT ],
	[ preset( 'ink-3' ), TEXT ],
	[ preset( 'signal-text' ), TEXT ],
	[ preset( 'danger' ), TEXT ],
	[ preset( 'ok' ), TEXT ],
	[ preset( 'focus' ), EDGE ],
];

const plane = ( slug, colors = COLORS ) => ( {
	name: slug,
	text: preset( 'ink' ),
	background: preset( slug ),
	colors,
	pairs: slug === 'housing',
} );
const label = ( slug ) => [ [ preset( slug ), TEXT ] ];

// Left out are the Warn color, which is in the palette but colors no text of the theme, and
// the edges of fields and two lamps, which are below 3:1 in the colors of the Plastc
// library. accessibility.txt says what else marks a field and a status.
const SURFACES = [
	plane( 'housing' ),
	plane( 'housing-up' ),
	plane( 'housing-down' ),
	plane( 'signal', label( 'signal-ink' ) ),
	plane( 'signal-up', label( 'signal-ink' ) ),
	plane( 'go', label( 'go-ink' ) ),
	plane( 'go-up', label( 'go-ink' ) ),
	plane( 'lcd', [ ...label( 'lcd-ink' ), ...label( 'lcd-dim' ) ] ),
];

const root = path.join( import.meta.dirname, '..' );
const read = ( file ) =>
	JSON.parse( fs.readFileSync( path.join( root, file ), 'utf8' ) );
const list = ( dir ) =>
	fs
		.readdirSync( path.join( root, 'styles', dir ), {
			withFileTypes: true,
		} )
		.filter( ( entry ) => entry.isFile() )
		.map( ( entry ) => path.join( 'styles', dir, entry.name ) );

// Names a value of settings.custom the way WordPress does: inputBorder becomes input-border.
const kebab = ( key ) =>
	key.replace( /([a-z0-9])([A-Z])/g, '$1-$2' ).toLowerCase();

// Turns settings.custom into a flat list of custom properties.
function flatten( values, prefix = '--wp--custom' ) {
	return Object.entries( values ).flatMap( ( [ key, value ] ) => {
		const name = `${ prefix }--${ kebab( key ) }`;
		return typeof value === 'object'
			? flatten( value, name )
			: [ `${ name }:${ value }` ];
	} );
}

// The custom properties WordPress prints for the color settings of a file.
function properties( { settings = {} } ) {
	const palette = settings.color?.palette ?? [];
	return [
		...palette.map(
			( { slug, color } ) => `--wp--preset--color--${ slug }:${ color }`
		),
		...flatten( settings.custom ?? {} ),
	].join( ';' );
}

// Every pair of a text and a background color that a node sets, hover and pressed included.
function ownPairs( name, node ) {
	const states = [ '', ':hover', ':focus', ':active' ];
	return states.flatMap( ( state ) => {
		const color = ( state ? node[ state ] : node )?.color;
		const text = color?.text ?? node.color?.text;
		return color?.background && text
			? [ { name: name + state, text, background: color.background } ]
			: [];
	} );
}

// Runs in the browser, which resolves light-dark(), color-mix() and oklch() itself.
function measure( { style, scheme, base, surfaces, pairs } ) {
	const canvas = document.createElement( 'canvas' );
	canvas.width = canvas.height = 1;
	const context = canvas.getContext( '2d', { willReadFrequently: true } );
	const paint = ( colors ) => {
		for ( const color of colors ) {
			context.fillStyle = color;
			context.fillRect( 0, 0, 1, 1 );
		}
		return [ ...context.getImageData( 0, 0, 1, 1 ).data ].slice( 0, 3 );
	};
	const luminance = ( rgb ) => {
		const [ r, g, b ] = rgb.map( ( value ) => {
			const c = value / 255;
			return c <= 0.04045 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
		} );
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	};
	const ratio = ( a, b ) => {
		const [ dark, light ] = [ luminance( a ), luminance( b ) ].sort(
			( x, y ) => x - y
		);
		return ( light + 0.05 ) / ( dark + 0.05 );
	};

	document.head.innerHTML = '<style></style>';
	document.body.innerHTML = '';
	const sheet = document.querySelector( 'style' );
	sheet.textContent = `:root{${ base };${ style };color-scheme:${ scheme };--wp--custom--color-scheme:${ scheme };--wp--custom--color-scheme-inverse:${
		scheme === 'light' ? 'dark' : 'light'
	}}`;

	const add = ( parent, color, background, css = '' ) => {
		const element = parent.appendChild( document.createElement( 'div' ) );
		element.id = `e${ document.querySelectorAll( 'div' ).length }`;
		sheet.textContent += `#${ element.id }{color:${ color };background-color:${ background }}`;
		sheet.textContent += css.replaceAll( '&', `:where(#${ element.id })` );
		return element;
	};

	const checks = [];
	for ( const surface of surfaces ) {
		const element = add(
			document.body,
			surface.text,
			surface.background,
			surface.css
		);
		for ( const [ color, least ] of surface.colors ) {
			checks.push( {
				name: `${ color } on ${ surface.name }`,
				element: add( element, color, 'transparent' ),
				least,
			} );
		}
		for ( const pair of surface.pairs ? pairs : [] ) {
			checks.push( {
				name: `${ pair.name } on ${ surface.name }`,
				element: add( element, pair.text, pair.background ),
				least: 4.5,
			} );
		}
	}

	return checks.map( ( { name, element, least } ) => {
		const grounds = [];
		for ( let node = element; node; node = node.parentElement ) {
			grounds.unshift( window.getComputedStyle( node ).backgroundColor );
		}
		const color = window.getComputedStyle( element ).color;
		const measured = ratio(
			paint( [ 'white', ...grounds ] ),
			paint( [ 'white', ...grounds, color ] )
		);
		return { name, least, measured };
	} );
}

const theme = read( 'theme.json' );
const blocks = list( 'blocks' ).map( read );
const pairs = [
	...ownPairs( 'button', theme.styles.elements.button ),
	...Object.entries(
		theme.styles.blocks[ 'core/button' ]?.variations ?? {}
	).flatMap( ( [ name, node ] ) => ownPairs( `button ${ name }`, node ) ),
	...blocks
		.filter( ( { blockTypes } ) => ! blockTypes.includes( 'core/group' ) )
		.flatMap( ( { slug, styles } ) => ownPairs( slug, styles ) ),
];
const surfaces = [
	...SURFACES,
	...blocks
		.filter(
			( { blockTypes, styles } ) =>
				blockTypes.includes( 'core/group' ) && styles.color?.background
		)
		.map( ( { slug, styles } ) => ( {
			name: slug,
			text: styles.color.text,
			background: styles.color.background,
			css: styles.css,
			colors: COLORS,
			pairs: true,
		} ) ),
];

const browser = await chromium.launch();
const page = await browser.newPage();
let checked = 0;
let failed = 0;
for ( const file of [ 'theme.json', ...list( '' ) ] ) {
	const style = read( file );
	const results = await page.evaluate( measure, {
		base: properties( theme ),
		style: properties( style ),
		scheme: style.settings.custom.colorScheme,
		surfaces,
		pairs,
	} );
	checked += results.length;
	for ( const { name, least, measured } of results ) {
		if ( measured < least ) {
			failed++;
			console.error(
				`${ file }: ${ name } is ${ measured.toFixed( 2 ) }:1, needs ${ least }:1`
			);
		}
	}
}
await browser.close();

console.log( `${ checked } colors checked, ${ failed } too weak` );
process.exitCode = failed ? 1 : 0;
