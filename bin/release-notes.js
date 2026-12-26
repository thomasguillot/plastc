/**
 * Writes the notes of a release, as a semantic-release plugin.
 *
 * The first release would list every commit since the theme began, so it takes
 * its entry from the changelog in readme.txt. Later ones list their commits.
 */

const fs = require( 'fs' );
const path = require( 'path' );

/**
 * Pull one version's entry out of the changelog in readme.txt.
 *
 * @param {string} readme  Contents of readme.txt.
 * @param {string} version Version to look for.
 * @return {string} The entry without its heading.
 */
function readmeEntry( readme, version ) {
	const [ , entry ] = readme.split( `\n= ${ version } =\n` );
	if ( ! entry ) {
		throw new Error( `No changelog entry for ${ version } in readme.txt.` );
	}
	return entry.split( /\n==? / )[ 0 ].trim();
}

async function generateNotes( options, context ) {
	const { cwd, lastRelease, nextRelease } = context;
	if ( lastRelease.version ) {
		const generator =
			await import( '@semantic-release/release-notes-generator' );
		return generator.generateNotes( options, context );
	}

	const readme = fs.readFileSync( path.join( cwd, 'readme.txt' ), 'utf8' );
	const date = new Date().toISOString().slice( 0, 10 );
	const [ stable ] = nextRelease.version.split( '-' );
	return `## ${ nextRelease.version } (${ date })\n\n${ readmeEntry( readme, stable ) }\n`;
}

module.exports = { generateNotes, readmeEntry };
