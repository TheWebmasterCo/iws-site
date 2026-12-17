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
require_once IWS_BLOCKS_DIR . '/inc/seed-media.php';
require_once IWS_BLOCKS_DIR . '/inc/pillars.php';
require_once IWS_BLOCKS_DIR . '/inc/reach.php';
require_once IWS_BLOCKS_DIR . '/inc/program-marks.php';
require_once IWS_BLOCKS_DIR . '/inc/events.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once IWS_BLOCKS_DIR . '/inc/cli.php';
}

/**
 * Stop scheduled jobs when the plugin is turned off.
 */
function iws_blocks_deactivate() {
	wp_clear_scheduled_hook( IWS_BLOCKS_GOOGLE_CRON );
	wp_clear_scheduled_hook( IWS_BLOCKS_REACH_CRON );
	wp_clear_scheduled_hook( IWS_BLOCKS_EVENTS_CRON );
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
	iws_blocks_version_styles();

	// Image style for menu panels: a play mark over a still that links to a video.
	// Quote style for review cards (Reviews Feed fallback).
	register_block_style(
		'core/quote',
		array(
			'name'  => 'review',
			'label' => __( 'Review', 'iws-blocks' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'play',
			'label' => __( 'Play mark', 'iws-blocks' ),
		)
	);
}
add_action( 'init', 'iws_blocks_register' );

/**
 * Give each IWS block stylesheet its file's modified time as its version.
 *
 * Block styles take block.json's "version", which doesn't change between
 * deploys, so caches (WP Engine, browsers) would keep serving old CSS. The
 * file time changes on every pull that changes the file. (Scripts already
 * carry a content hash from the build.)
 */
function iws_blocks_version_styles() {
	$styles = wp_styles();
	foreach ( $styles->registered as $handle => $style ) {
		if ( 0 !== strpos( $handle, 'iws-' ) ) {
			continue;
		}
		$path = $styles->get_data( $handle, 'path' );
		if ( $path && file_exists( $path ) ) {
			$style->ver = (string) filemtime( $path );
		}
	}
}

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
 * Block attributes for a block comment in a pattern file. Translated strings may
 * hold quotes or inline HTML (<em>, <br>); core's serializer escapes them so they
 * survive the block parser unchanged.
 *
 * @param array $attrs Block attributes.
 * @return string JSON for the block comment.
 */
function iws_blocks_attrs( array $attrs ) {
	return serialize_block_attributes( $attrs );
}

/**
 * Patterns built from IWS blocks live in the plugin (not the theme) so they never
 * reference blocks that might be missing.
 */
function iws_blocks_register_patterns() {
	// One "IWS Sections" group for every section pattern, shared with the theme's
	// own patterns, plus "IWS Pages" for ready-made full pages.
	register_block_pattern_category(
		'iws-sections',
		array(
			'label'       => __( 'IWS Sections', 'iws-blocks' ),
			'description' => __( 'Ready-made page sections in the IWS brand.', 'iws-blocks' ),
		)
	);
	register_block_pattern_category(
		'iws-pages',
		array(
			'label'       => __( 'IWS Pages', 'iws-blocks' ),
			'description' => __( 'Whole pages built from IWS sections.', 'iws-blocks' ),
		)
	);

	$patterns = array(
		'iws-blocks/homepage'          => array(
			'title'         => __( 'Homepage (full page)', 'iws-blocks' ),
			'description'   => __( 'Every homepage section in the approved order, from the hero to the final call to action and disclaimer.', 'iws-blocks' ),
			'postTypes'     => array( 'page' ),
			'blockTypes'    => array( 'core/post-content' ),
			'viewportWidth' => 1400,
			'categories'    => array( 'iws-pages' ),
		),
		'iws-blocks/hero-home'         => array(
			'title'       => __( 'Homepage hero', 'iws-blocks' ),
			'description' => __( 'Dark hero with headline, quiz button, Google rating and Loral portrait.', 'iws-blocks' ),
		),
		'iws-blocks/seen-band'         => array(
			'title'       => __( 'As seen on band', 'iws-blocks' ),
			'description' => __( 'Dark band of press logos, placed right under the hero.', 'iws-blocks' ),
		),
		'iws-blocks/proof'             => array(
			'title'       => __( 'Proof: client stories and reviews', 'iws-blocks' ),
			'description' => __( 'Client videos (one large, more as thumbnails) beside the Google rating and reviews, with links to all stories and all reviews, on Parchment.', 'iws-blocks' ),
		),
		'iws-blocks/stats-row'         => array(
			'title'       => __( 'Stats row (4 tiles)', 'iws-blocks' ),
			'description' => __( 'Four proof numbers on Parchment, the last one the live Google rating.', 'iws-blocks' ),
		),
		'iws-blocks/quiz-architecture' => array(
			'title'       => __( 'Financial architecture + quiz card', 'iws-blocks' ),
			'description' => __( 'Why making more isn\'t enough in three beats, the four traps as numbered tiles, then the quiz as a full-width Bedrock band.', 'iws-blocks' ),
		),
		'iws-blocks/how-it-works'      => array(
			'title'       => __( 'How it works', 'iws-blocks' ),
			'description' => __( 'What makes IWS different, the team diagram and Corporate Life on Cream, then the four pillars as a Pillar Sequence and the quiz band.', 'iws-blocks' ),
		),
		'iws-blocks/four-pillars'      => array(
			'title'       => __( 'Four pillars', 'iws-blocks' ),
			'description' => __( 'Section heading and four numbered cards: Make, Keep, Invest, Team.', 'iws-blocks' ),
		),
		'iws-blocks/programs'          => array(
			'title'       => __( 'Programs by goal', 'iws-blocks' ),
			'description' => __( 'The Millionaire Intensive ticket, then "Not ready for The Big Table yet?" with a Program Path of four programs leading to The Big Table.', 'iws-blocks' ),
		),
		'iws-blocks/upcoming-events'   => array(
			'title'       => __( 'Upcoming events', 'iws-blocks' ),
			'description' => __( 'The next four public events from the calendar, with program marks and a link to the full calendar, on Cream.', 'iws-blocks' ),
		),
		'iws-blocks/video-band'        => array(
			'title'       => __( 'The Big Table video band', 'iws-blocks' ),
			'description' => __( 'Dark section with headline, community copy, click-to-play video and the apply button.', 'iws-blocks' ),
		),
		'iws-blocks/meet-loral'        => array(
			'title'       => __( 'Meet Loral', 'iws-blocks' ),
			'description' => __( 'Portrait and video that stay in view beside Loral\'s letter, credentials and signature.', 'iws-blocks' ),
		),
		'iws-blocks/reach'             => array(
			'title'       => __( 'Reach band', 'iws-blocks' ),
			'description' => __( 'Subscriber, follower and Big Table member figures on Bedrock. Figures live under Settings → IWS Reach.', 'iws-blocks' ),
		),
		'iws-blocks/reviews'           => array(
			'title'       => __( 'Client reviews', 'iws-blocks' ),
			'description' => __( 'Heading, Google rating and the reviews feed (the reviews plugin once connected, sample cards until then), on Cream.', 'iws-blocks' ),
		),
		'iws-blocks/scholarship'       => array(
			'title'       => __( 'Scholarship', 'iws-blocks' ),
			'description' => __( 'The Loral Langemeier Scholarship: the 2026 recipient over a photo that fades into Cream, the copy with one Apply button, and a share bar.', 'iws-blocks' ),
		),
		'iws-blocks/site-nav'          => array(
			'title'       => __( 'Site menu (Mega Nav)', 'iws-blocks' ),
			'description' => __( 'The main menu as the header uses it: wide panels, The Big Table dark, small dropdowns, and the full-page menu extras.', 'iws-blocks' ),
			'inserter'    => false,
		),
		'iws-blocks/disclaimer'        => array(
			'title'       => __( 'Disclaimer fine print', 'iws-blocks' ),
			'description' => __( 'Education, not tax or investment advice. Small centered text on Bedrock, above the footer.', 'iws-blocks' ),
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
				array( 'categories' => array( 'iws-sections' ) ),
				$args,
				array( 'filePath' => $file )
			)
		);
	}
}
add_action( 'init', 'iws_blocks_register_patterns' );
