/**
 * The custom properties of a style, for the tests that show one in a browser.
 */

import fs from 'node:fs';
import path from 'node:path';

const root = path.join( import.meta.dirname, '..' );

/**
 * Reads theme.json or a file in styles/.
 *
 * @param {string} file Path from the folder of the theme.
 * @return {Object} What is in it.
 */
export const read = ( file ) =>
	JSON.parse( fs.readFileSync( path.join( root, file ), 'utf8' ) );

// Names a value of settings.custom the way WordPress does: inputBorder becomes input-border.
const kebab = ( key ) =>
	key.replace( /([a-z0-9])([A-Z])/g, '$1-$2' ).toLowerCase();

function flatten( values, prefix = '--wp--custom' ) {
	return Object.entries( values ).flatMap( ( [ key, value ] ) => {
		const name = `${ prefix }--${ kebab( key ) }`;
		return typeof value === 'object'
			? flatten( value, name )
			: [ [ name, String( value ) ] ];
	} );
}

/**
 * The custom properties WordPress prints for the colors and shadows of a file.
 *
 * @param {Object} style            What read() returns.
 * @param {Object} [style.settings] Settings of the file.
 * @return {string[][]} Names and values.
 */
export const properties = ( { settings = {} } ) => [
	...( settings.color?.palette ?? [] ).map( ( { slug, color } ) => [
		`--wp--preset--color--${ slug }`,
		color,
	] ),
	...( settings.shadow?.presets ?? [] ).map( ( { slug, shadow } ) => [
		`--wp--preset--shadow--${ slug }`,
		shadow,
	] ),
	...flatten( settings.custom ?? {} ),
];
