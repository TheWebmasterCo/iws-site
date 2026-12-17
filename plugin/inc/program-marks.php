<?php
/**
 * Program marks: one list of IWS programs with their marks (an icon tile plus a
 * stacked wordmark) and the words that identify their events. The Program
 * Mark and Upcoming Events blocks read it, so a program's look and name stay
 * the same in every place it appears.
 *
 * Add or change a program with the iws_blocks_program_marks filter.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every program, keyed by slug.
 *
 * - name:    Full name.
 * - url:     Program page.
 * - icon:    Key into iws_blocks_program_icon_paths().
 * - top/main/bottom: The three lines of the stacked wordmark (top and bottom optional).
 * - match:   Regular expression that finds the program in an event title.
 * - members: True when its events are for members only (hidden from public lists).
 *
 * @return array<string, array{name:string,url:string,icon:string,top:string,main:string,bottom:string,match:string,members:bool}>
 */
function iws_blocks_program_marks() {
	$programs = array(
		'tmi'                => array(
			'name'    => __( 'The Millionaire Intensive', 'iws-blocks' ),
			'url'     => '/the-millionaire-intensive/',
			'icon'    => 'foundation',
			'top'     => __( 'The', 'iws-blocks' ),
			'main'    => __( 'Millionaire', 'iws-blocks' ),
			'bottom'  => __( 'Intensive', 'iws-blocks' ),
			'match'   => '/millionaire\s+intensive/i',
			'members' => false,
		),
		'big-table'          => array(
			'name'    => __( 'The Big Table', 'iws-blocks' ),
			'url'     => '/the-big-table/',
			'icon'    => 'table',
			'top'     => __( 'The', 'iws-blocks' ),
			'main'    => __( 'Big Table', 'iws-blocks' ),
			'bottom'  => __( 'Members', 'iws-blocks' ),
			'match'   => '/big\s+table/i',
			'members' => true,
		),
		'fast-cash'          => array(
			'name'    => __( 'Fast Cash Coaching', 'iws-blocks' ),
			'url'     => '/fast-cash-coaching/',
			'icon'    => 'cash',
			'top'     => '',
			'main'    => __( 'Fast Cash', 'iws-blocks' ),
			'bottom'  => __( 'Coaching', 'iws-blocks' ),
			// The live calendar also has "Fash Cash".
			'match'   => '/fa(?:st|sh)\s+cash/i',
			'members' => false,
		),
		'money-acceleration' => array(
			'name'    => __( 'Money Acceleration Coaching', 'iws-blocks' ),
			'url'     => '/money-acceleration-coaching/',
			'icon'    => 'acceleration',
			'top'     => __( 'Money', 'iws-blocks' ),
			'main'    => __( 'Acceleration', 'iws-blocks' ),
			'bottom'  => __( 'Coaching', 'iws-blocks' ),
			'match'   => '/money\s+acceleration/i',
			'members' => false,
		),
		'gen-w'              => array(
			'name'    => __( 'Gen W', 'iws-blocks' ),
			'url'     => '/genw/',
			'icon'    => 'gen-w',
			'top'     => '',
			'main'    => __( 'Gen W', 'iws-blocks' ),
			'bottom'  => '',
			'match'   => '/\bgen\s*w\b/i',
			'members' => false,
		),
	);

	/**
	 * Filter the program list.
	 *
	 * @param array $programs Programs keyed by slug.
	 */
	return apply_filters( 'iws_blocks_program_marks', $programs );
}

/**
 * One program, or null.
 *
 * @param string $slug Program slug.
 * @return array|null
 */
function iws_blocks_program_mark( $slug ) {
	$programs = iws_blocks_program_marks();
	return $programs[ $slug ] ?? null;
}

/**
 * The program an event title belongs to.
 *
 * @param string $title Event title.
 * @return string Program slug, or '' when none matches.
 */
function iws_blocks_program_for_title( $title ) {
	foreach ( iws_blocks_program_marks() as $slug => $program ) {
		if ( ! empty( $program['match'] ) && preg_match( $program['match'], (string) $title ) ) {
			return $slug;
		}
	}
	return '';
}

/**
 * Line drawings for the icon tiles, on a 64×64 grid. Stroked shapes use the
 * tile's gold stroke; "dot" circles are filled.
 *
 * @return array<string, string> Icon key => SVG inner markup.
 */
function iws_blocks_program_icon_paths() {
	$seats = '';
	foreach ( array( 0, 60, 120, 180, 240, 300 ) as $deg ) {
		$seats .= sprintf(
			'<circle class="dot" cx="%.1f" cy="%.1f" r="3.2"/>',
			32 + 19 * cos( deg2rad( $deg ) ),
			32 + 19 * sin( deg2rad( $deg ) )
		);
	}
	return array(
		'foundation'   => '<path d="M14 46h36M18 38h28M22 30h20M26 22h12"/><circle class="dot" cx="32" cy="14" r="3"/>',
		'table'        => '<circle cx="32" cy="32" r="11"/>' . $seats,
		'cash'         => '<path d="M14 40c8 0 10-14 18-14s10 10 18 10M42 22h10v10"/><path class="soft" d="M14 48h36"/>',
		'acceleration' => '<path d="M16 42l10-10 10 10M28 30l10-10 10 10"/><path class="soft" d="M16 50h32"/>',
		'gen-w'        => '<path d="M12 20l8 26 12-20 12 20 8-26"/>',
		'event'        => '<rect x="14" y="18" width="36" height="32" rx="4"/><path d="M14 28h36M24 13v9M40 13v9"/><circle class="dot" cx="32" cy="39" r="3"/>',
	);
}

/**
 * An icon tile: a Bedrock rounded square with one gold line icon. Decorative,
 * so it is hidden from screen readers; the name always appears beside it.
 *
 * @param string $icon    Icon key (a program's "icon", or "event").
 * @param int    $size    Tile size in pixels.
 * @param string $variant '' (Bedrock tile, gold line) or 'gold' (metallic gold tile, dark line).
 * @return string Markup.
 */
function iws_blocks_program_tile( $icon, $size = 48, $variant = '' ) {
	$paths = iws_blocks_program_icon_paths();
	$inner = $paths[ $icon ] ?? $paths['event'];
	return sprintf(
		'<span class="iws-tile%3$s" style="--iws-tile:%1$dpx" aria-hidden="true"><svg viewBox="0 0 64 64" focusable="false">%2$s</svg></span>',
		max( 16, (int) $size ),
		$inner, // Fixed markup from iws_blocks_program_icon_paths().
		'gold' === $variant ? ' is-gold' : ''
	);
}
