<?php
/**
 * WP-CLI: `wp iws homepage` builds the homepage from the Homepage pattern;
 * `wp iws media` imports its starter images.
 *
 * Loaded only under WP-CLI (see iws-blocks.php).
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pattern content with every `wp:pattern` reference replaced by that pattern's
 * blocks, so the page holds real, editable blocks rather than references.
 *
 * @param string $slug  Registered pattern slug.
 * @param int    $depth Guard against patterns that include each other.
 * @return string Block markup, or '' when the pattern is not registered.
 */
function iws_blocks_expand_pattern( $slug, $depth = 0 ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
	if ( ! $pattern || $depth > 5 ) {
		return '';
	}

	return preg_replace_callback(
		'#<!--\s+wp:pattern\s+(\{.*?\})\s+/-->#',
		function ( $m ) use ( $depth ) {
			$attrs = json_decode( $m[1], true );
			if ( empty( $attrs['slug'] ) ) {
				return '';
			}
			$inner = iws_blocks_expand_pattern( $attrs['slug'], $depth + 1 );
			if ( '' === $inner ) {
				WP_CLI::warning( sprintf( 'Pattern %s is not registered (is the IWS theme active?); its section was left out.', $attrs['slug'] ) );
			}
			return $inner;
		},
		$pattern['content']
	);
}

require_once __DIR__ . '/class-iws-blocks-cli.php';

WP_CLI::add_command( 'iws', 'IWS_Blocks_CLI' );
