/**
 * Copies the Lato weights the brand uses from `@fontsource/lato` into the theme,
 * so fonts are self-hosted (no Google Fonts request) and versioned with the repo.
 *
 * Run: npm run fonts
 */
import { copyFileSync, mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const src = join( root, 'node_modules/@fontsource/lato/files' );
const dest = join( root, 'theme/assets/fonts/lato' );

// Brand sheet: Light 300, Regular 400, Bold 700, Black 900. Italic 400 for <em>.
const files = [
	'lato-latin-300-normal.woff2',
	'lato-latin-400-normal.woff2',
	'lato-latin-400-italic.woff2',
	'lato-latin-700-normal.woff2',
	'lato-latin-900-normal.woff2',
];

mkdirSync( dest, { recursive: true } );
for ( const file of files ) {
	copyFileSync( join( src, file ), join( dest, file ) );
}
// eslint-disable-next-line no-console
console.log( `Copied ${ files.length } Lato files to theme/assets/fonts/lato` );
