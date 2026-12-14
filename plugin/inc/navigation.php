<?php
/**
 * Menu descriptions from Program records.
 *
 * A navigation link or Menu Link (Mega Nav) to a program's page shows that
 * program's one-line description under it, unless the link already has its own.
 * Change the description once (Programs → edit) and every menu follows.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map of program page paths and IDs to one-line descriptions.
 *
 * @return array{ids: array<int,string>, paths: array<string,string>}
 */
function iws_blocks_program_descriptions() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = get_transient( 'iws_blocks_program_desc' );
	if ( is_array( $map ) ) {
		return $map;
	}
	$map = array(
		'ids'   => array(),
		'paths' => array(),
	);
	foreach ( iws_blocks_get_programs() as $program ) {
		$summary = (string) get_post_meta( $program->ID, 'iws_summary', true );
		$page    = (int) get_post_meta( $program->ID, 'iws_page', true );
		if ( '' === $summary || ! $page ) {
			continue;
		}
		$map['ids'][ $page ] = $summary;
		$path                = iws_blocks_url_path( get_permalink( $page ) );
		if ( $path ) {
			$map['paths'][ $path ] = $summary;
		}
	}
	set_transient( 'iws_blocks_program_desc', $map, DAY_IN_SECONDS );
	return $map;
}

/**
 * Site-relative path with slashes trimmed, so absolute and relative links match.
 *
 * @param string $url URL.
 * @return string
 */
function iws_blocks_url_path( $url ) {
	$path = wp_parse_url( (string) $url, PHP_URL_PATH );
	return $path ? trim( $path, '/' ) : '';
}

/**
 * Forget the map when a program or page changes.
 */
function iws_blocks_flush_program_descriptions() {
	delete_transient( 'iws_blocks_program_desc' );
}
add_action( 'save_post_iws_program', 'iws_blocks_flush_program_descriptions' );
add_action( 'save_post_page', 'iws_blocks_flush_program_descriptions' );
add_action( 'deleted_post', 'iws_blocks_flush_program_descriptions' );

/**
 * Fill an empty navigation-link or Menu Link description from its program.
 *
 * @param array $block Parsed block.
 * @return array
 */
function iws_blocks_nav_program_description( $block ) {
	if ( ! in_array( $block['blockName'] ?? '', array( 'core/navigation-link', 'iws/menu-link' ), true ) || ! empty( $block['attrs']['description'] ) ) {
		return $block;
	}
	$map = iws_blocks_program_descriptions();
	if ( ! $map['ids'] ) {
		return $block;
	}
	$attrs = $block['attrs'] ?? array();
	$desc  = '';
	if ( ! empty( $attrs['id'] ) && isset( $map['ids'][ (int) $attrs['id'] ] ) ) {
		$desc = $map['ids'][ (int) $attrs['id'] ];
	} elseif ( ! empty( $attrs['url'] ) ) {
		$host = wp_parse_url( $attrs['url'], PHP_URL_HOST );
		$path = iws_blocks_url_path( $attrs['url'] );
		if ( ( ! $host || wp_parse_url( home_url(), PHP_URL_HOST ) === $host ) && isset( $map['paths'][ $path ] ) ) {
			$desc = $map['paths'][ $path ];
		}
	}
	if ( '' !== $desc ) {
		$block['attrs']['description'] = $desc;
	}
	return $block;
}
add_filter( 'render_block_data', 'iws_blocks_nav_program_description' );
