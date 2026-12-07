<?php
/**
 * Plugin Name:       IWS Blocks
 * Plugin URI:        https://github.com/TheWebmasterCo/iws-site
 * Description:       Custom blocks and patterns for Integrated Wealth Systems. Pairs with the IWS theme; content keeps working if the theme changes.
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            The Webmaster Company
 * Author URI:        https://webmaster.company
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iws-blocks
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

define( 'IWS_BLOCKS_VERSION', '0.1.0' );
define( 'IWS_BLOCKS_DIR', __DIR__ );

require_once IWS_BLOCKS_DIR . '/inc/video.php';
require_once IWS_BLOCKS_DIR . '/inc/google-reviews.php';
require_once IWS_BLOCKS_DIR . '/inc/schema.php';
require_once IWS_BLOCKS_DIR . '/inc/post-types.php';
require_once IWS_BLOCKS_DIR . '/inc/navigation.php';

/**
 * Stop scheduled jobs when the plugin is turned off.
 */
function iws_blocks_deactivate() {
	wp_clear_scheduled_hook( IWS_BLOCKS_GOOGLE_CRON );
}
register_deactivation_hook( __FILE__, 'iws_blocks_deactivate' );

/**
 * Register every block in build/ from the generated manifest (one file read, no per-block scans).
 */
function iws_blocks_register() {
	$build    = IWS_BLOCKS_DIR . '/build';
	$manifest = $build . '/blocks-manifest.php';

	if ( ! file_exists( $manifest ) ) {
		return; // Not built yet: run `npm run build`.
	}

	wp_register_block_types_from_metadata_collection( $build, $manifest );
}
add_action( 'init', 'iws_blocks_register' );

/**
 * Put IWS blocks first in the inserter under their own category.
 *
 * @param array[] $categories Registered block categories.
 * @return array[]
 */
function iws_blocks_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'iws',
			'title' => __( 'IWS', 'iws-blocks' ),
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'iws_blocks_category' );

/**
 * Patterns built from IWS blocks live in the plugin (not the theme) so they never
 * reference blocks that might be missing.
 */
function iws_blocks_register_patterns() {
	register_block_pattern_category(
		'iws-blocks',
		array( 'label' => __( 'IWS Components', 'iws-blocks' ) )
	);

	$patterns = array(
		'iws-blocks/hero-home'  => array(
			'title'       => __( 'Homepage hero', 'iws-blocks' ),
			'description' => __( 'Dark hero with headline, quiz button and Loral portrait.', 'iws-blocks' ),
		),
		'iws-blocks/stats-row'  => array(
			'title'       => __( 'Stats row (4 tiles)', 'iws-blocks' ),
			'description' => __( 'Four proof numbers on Parchment.', 'iws-blocks' ),
		),
		'iws-blocks/video-band' => array(
			'title'       => __( 'Featured video band', 'iws-blocks' ),
			'description' => __( 'Dark section with a headline and a click-to-play video.', 'iws-blocks' ),
		),
	);

	foreach ( $patterns as $slug => $args ) {
		$file = IWS_BLOCKS_DIR . '/patterns/' . basename( $slug ) . '.php';
		if ( ! file_exists( $file ) ) {
			continue;
		}
		register_block_pattern(
			$slug,
			array_merge(
				$args,
				array(
					'categories' => array( 'iws-blocks' ),
					'filePath'   => $file,
				)
			)
		);
	}
}
add_action( 'init', 'iws_blocks_register_patterns' );
