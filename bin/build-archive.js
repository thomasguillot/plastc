#!/usr/bin/env node
/**
 * Assembles the theme in release/plastc/, without what .distignore
 * lists, zips it to release/plastc.zip and lists its files. Stops when a file
 * that would ship is not in git.
 *
 * Usage: node bin/build-archive.js
 */

/* eslint-disable no-console -- command-line script. */
const fs = require( 'fs' );
const path = require( 'path' );
const { execFileSync } = require( 'child_process' );

const SLUG = 'plastc';

const root = path.join( __dirname, '..' );
const releaseDir = path.join( root, 'release' );
const target = path.join( releaseDir, SLUG );
const zip = path.join( releaseDir, `${ SLUG }.zip` );

fs.rmSync( target, { recursive: true, force: true } );
fs.rmSync( zip, { force: true } );
fs.mkdirSync( target, { recursive: true } );

execFileSync(
	'rsync',
	[ '-a', '--exclude-from=.distignore', './', `${ target }/` ],
	{ cwd: root, stdio: 'inherit' }
);
const files = fs
	.readdirSync( target, { recursive: true, withFileTypes: true } )
	.filter( ( entry ) => entry.isFile() )
	.map( ( entry ) =>
		path.relative( target, path.join( entry.parentPath, entry.name ) )
	)
	.sort();

const tracked = new Set(
	execFileSync( 'git', [ 'ls-files', '-z' ], {
		cwd: root,
		encoding: 'utf8',
	} ).split( '\0' )
);
const untracked = files.filter(
	( file ) => ! tracked.has( file.split( path.sep ).join( '/' ) )
);
if ( untracked.length ) {
	fs.rmSync( target, { recursive: true, force: true } );
	console.error(
		`Not in git, so not packed. Commit or remove:\n${ untracked.join(
			'\n'
		) }`
	);
	process.exit( 1 );
}

execFileSync( 'zip', [ '-rqX', `${ SLUG }.zip`, SLUG ], {
	cwd: releaseDir,
	stdio: 'inherit',
} );
console.log( files.join( '\n' ) );
console.log( `Wrote ${ path.relative( root, zip ) }, ${ files.length } files` );
