import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { spawnSync } from 'node:child_process';
import { after, describe, it } from 'node:test';
import { serve } from './site.mjs';

const root = path.join( import.meta.dirname, '..' );
const temporary = fs.mkdtempSync( path.join( os.tmpdir(), 'plastc-' ) );
after( () => fs.rmSync( temporary, { recursive: true } ) );

const folder = ( name ) => {
	const created = path.join( temporary, name );
	fs.mkdirSync( created, { recursive: true } );
	return created;
};

describe( 'serve', () => {
	it( 'refuses a port that is in use and leaves nothing running', async () => {
		const site = folder( 'site' );
		fs.writeFileSync( path.join( site, 'index.php' ), '<?php echo 1;' );
		const port = 8898;

		const stop = await serve( site, port );
		assert.equal(
			await ( await fetch( `http://127.0.0.1:${ port }` ) ).text(),
			'1'
		);
		await assert.rejects( serve( site, port ), /in use/ );

		stop();
		await new Promise( ( resolve ) => setTimeout( resolve, 500 ) );
		await assert.rejects( fetch( `http://127.0.0.1:${ port }` ) );
	} );
} );

describe( 'bin/check-generated.sh', () => {
	const check = ( copy ) =>
		spawnSync( path.join( copy, 'bin/check-generated.sh' ), {
			encoding: 'utf8',
		} );
	const copyTheme = ( name ) => {
		const copy = folder( name );
		for ( const item of [
			'bin',
			'parts',
			'patterns',
			'styles',
			'templates',
			'theme.json',
		] ) {
			fs.cpSync( path.join( root, item ), path.join( copy, item ), {
				recursive: true,
			} );
		}
		return copy;
	};

	for ( const [ stale, source ] of [
		[ 'patterns/hero-old.php', 'patterns/hero-readout.php' ],
		[ 'styles/old.json', 'styles/dark.json' ],
	] ) {
		it( `finds ${ stale }, which no script writes`, () => {
			const copy = copyTheme( path.basename( stale ) );
			fs.copyFileSync(
				path.join( copy, source ),
				path.join( copy, stale )
			);

			const { status, stdout } = check( copy );
			assert.equal( status, 1 );
			assert.match( stdout, new RegExp( path.basename( stale ) ) );
		} );
	}
} );

describe( 'bin/build-archive.js', () => {
	it( 'packs only files that are in git', () => {
		const copy = folder( 'archive' );
		for ( const item of [ 'bin/build-archive.js', '.distignore' ] ) {
			fs.cpSync( path.join( root, item ), path.join( copy, item ) );
		}
		fs.writeFileSync( path.join( copy, 'style.css' ), '' );
		const run = ( command, ...args ) =>
			spawnSync( command, args, { cwd: copy, encoding: 'utf8' } );
		run( 'git', 'init', '--quiet' );
		run( 'git', 'add', '.' );
		assert.equal( run( 'node', 'bin/build-archive.js' ).status, 0 );

		fs.writeFileSync( path.join( copy, 'notes.txt' ), '' );
		const { status, stderr } = run( 'node', 'bin/build-archive.js' );
		assert.equal( status, 1 );
		assert.match( stderr, /notes\.txt/ );
		assert.ok( ! fs.existsSync( path.join( copy, 'release/plastc.zip' ) ) );
	} );
} );

describe( 'bin/install-wordpress.sh', () => {
	// Stand-ins for the commands that download, which write down what they were asked for.
	const commands = folder( 'commands' );
	const downloads = path.join( temporary, 'downloads.txt' );
	const clock = path.join( temporary, 'clock.txt' );
	for ( const [ name, script ] of Object.entries( {
		curl: `echo "$*" >>"${ downloads }"`,
		tar: 'mkdir -p wordpress/wp-content/plugins wordpress/wp-content/themes',
		unzip: `slug="$(tail -1 "${ downloads }" | sed 's|.*/||; s|\\..*||')"; mkdir "wordpress/wp-content/plugins/$slug"; touch plugin.zip`,
		git: `case "$*" in *clone*) echo "$*" >>"${ downloads }"; mkdir wordpress-develop; touch wordpress-develop/wp-tests-config-sample.php;; esac`,
		wp: 'exit 0',
		php: 'exit "${DATABASE_STATUS:-0}"',
		sleep: 'exit 0',
		// A clock that moves 30 seconds each time it is read.
		date: `now=$(cat "${ clock }" 2>/dev/null || echo 0); echo $((now + 30)) | tee "${ clock }"`,
	} ) ) {
		fs.writeFileSync(
			path.join( commands, name ),
			`#!/bin/sh\n${ script }\n`,
			{ mode: 0o755 }
		);
	}

	const install = ( versions = {}, database = 0 ) => {
		let script = fs.readFileSync(
			path.join( root, 'bin/install-wordpress.sh' ),
			'utf8'
		);
		for ( const [ name, version ] of Object.entries( versions ) ) {
			script = script.replace(
				new RegExp( `^${ name }_version=.*$`, 'm' ),
				`${ name }_version="${ version }"`
			);
		}
		const file = path.join( folder( 'theme/bin' ), 'install-wordpress.sh' );
		fs.writeFileSync( file, script );
		fs.writeFileSync( downloads, '' );
		const { status, stderr } = spawnSync( 'bash', [ file ], {
			encoding: 'utf8',
			env: {
				...process.env,
				PLASTC_TESTS_DIR: path.join( temporary, 'installed' ),
				PATH: `${ commands }:${ process.env.PATH }`,
				DATABASE_STATUS: String( database ),
			},
		} );
		if ( database ) {
			assert.equal( status, 1 );
			return stderr;
		}
		assert.equal( status, 0, stderr );
		return fs.readFileSync( downloads, 'utf8' );
	};

	it( 'installs again only when a version changes', () => {
		assert.match(
			install( { woocommerce: '11.0.0' } ),
			/woocommerce\.11\.0\.0/
		);
		assert.equal( install( { woocommerce: '11.0.0' } ), '' );
		assert.match(
			install( { woocommerce: '11.0.1' } ),
			/woocommerce\.11\.0\.1/
		);
	} );

	it( 'asks for the test library by a tag of three parts', () => {
		assert.match( install( { wp: '7.2' } ), /--branch 7\.2\.0 / );
		assert.match( install( { wp: '7.2.1' } ), /--branch 7\.2\.1 / );
	} );

	it( 'gives up with a message when no database answers', () => {
		assert.match( install( {}, 1 ), /No answer from the database/ );
	} );

	it( 'does not wait when the database refuses', () => {
		fs.rmSync( clock, { force: true } );
		assert.match( install( {}, 2 ), /refuses/ );
		assert.ok( ! fs.existsSync( clock ) );
	} );
} );
