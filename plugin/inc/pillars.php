<?php
/**
 * Pillar Sequence support: the emblems, and the block context that tells each
 * Pillar where it sits in the sequence so it can draw the step strip.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG emblem for a pillar. Decorative: the pillar's words carry the meaning.
 * Keep in step with plugin/src/pillar/icons.js (the editor's copy).
 *
 * @param string $key  make | keep | invest | team.
 * @param int    $size Width and height in px.
 * @return string SVG markup.
 */
function iws_blocks_pillar_icon( $key, $size = 48 ) {
	$paths = array(
		'make'   => '<path d="M6 36h36"/><rect x="9" y="24" width="7" height="12"/><rect x="20.5" y="17" width="7" height="19"/><rect x="32" y="9" width="7" height="27"/><path d="M8 18l10-8 7 5 13-10"/><path d="M33 5h5v5"/>',
		'keep'   => '<path d="M24 5l15 6v11c0 10-6.5 17-15 21C15.5 39 9 32 9 22V11z"/><rect x="17" y="21" width="14" height="10" rx="1"/><path d="M20 21v-3a4 4 0 0 1 8 0v3"/>',
		'invest' => '<path d="M24 42V22"/><path d="M24 26c0-7-5-11-13-11 0 7 5 11 13 11z"/><path d="M24 22c0-8 5-13 14-13 0 8-5 13-14 13z"/><path d="M14 42h20"/>',
		'team'   => '<ellipse cx="24" cy="26" rx="14" ry="7"/><circle cx="24" cy="10" r="3.5"/><circle cx="8" cy="16" r="3.5"/><circle cx="40" cy="16" r="3.5"/><circle cx="8" cy="38" r="3.5"/><circle cx="40" cy="38" r="3.5"/><circle cx="24" cy="42" r="3.5"/>',
	);
	$key   = isset( $paths[ $key ] ) ? $key : 'make';
	$size  = (int) $size;

	return sprintf(
		'<svg class="iws-pillar-icon" aria-hidden="true" focusable="false" width="%1$d" height="%1$d" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">%2$s</svg>',
		$size,
		$paths[ $key ]
	);
}

/**
 * Hand each Pillar the list of steps in its sequence and its own position.
 *
 * @param array         $context      Context passed to the block.
 * @param array         $parsed_block The block being rendered.
 * @param WP_Block|null $parent_block Its parent, when rendered as an inner block.
 * @return array
 */
function iws_blocks_pillar_context( $context, $parsed_block, $parent_block = null ) {
	if ( 'iws/pillar' !== ( $parsed_block['blockName'] ?? '' ) || ! $parent_block instanceof WP_Block || 'iws/pillars' !== $parent_block->name ) {
		return $context;
	}

	$iws_steps = array();
	$iws_index = 0;
	foreach ( $parent_block->parsed_block['innerBlocks'] as $iws_inner ) {
		if ( 'iws/pillar' !== $iws_inner['blockName'] ) {
			continue;
		}
		// Match on attributes: other plugins may filter the parsed block itself.
		if ( ( $iws_inner['attrs'] ?? array() ) === ( $parsed_block['attrs'] ?? array() ) ) {
			$iws_index = count( $iws_steps );
		}
		$iws_attrs   = $iws_inner['attrs'] ?? array();
		$iws_steps[] = array(
			'short'  => wp_strip_all_tags( $iws_attrs['short'] ?? '' ),
			'icon'   => $iws_attrs['icon'] ?? 'make',
			'anchor' => $iws_attrs['anchor'] ?? '',
		);
	}

	$context['iws/pillarSteps'] = $iws_steps;
	$context['iws/pillarIndex'] = $iws_index;
	return $context;
}
add_filter( 'render_block_context', 'iws_blocks_pillar_context', 10, 3 );
