<?php
/**
 * Starter images for the homepage patterns.
 *
 * `wp iws media` imports these into the Media Library once (see
 * class-iws-blocks-cli.php) and records their attachment IDs. Patterns then
 * fill their image slots from that record, so a section inserted in the editor,
 * or a homepage rebuilt with `wp iws homepage --force`, arrives with its images.
 * Before the import (or on a site that never runs it) the slots stay empty and
 * the blocks show their usual "add an image" placeholders.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option that maps each image slug to its attachment ID.
 */
const IWS_BLOCKS_SEED_MEDIA_OPTION = 'iws_blocks_seed_media';

/**
 * The starter images. Each comes from the live site (`url`) or ships with the
 * plugin (`file`, relative to the plugin folder):
 *
 * - Photos and the site logo are the live site's originals.
 * - Press logos are vector traces of the live site's white logos (masters in
 *   assets/press/*.svg), rendered to 240px-tall PNGs so they stay sharp on
 *   high-density screens. The Media Library takes PNGs; SVG uploads stay off.
 * - The hero texture exists only in the approved mockup.
 * - The scholarship photo is a stock photo Patrick supplied (check its licence).
 *
 * @return array<string, array{url?: string, file?: string, title: string, alt: string}>
 */
function iws_blocks_seed_media_manifest() {
	$live = 'https://integratedwealthsystems.com/wp-content/uploads/';

	return array(
		'loral-portrait'       => array(
			'url'   => $live . '2026/07/loral-front-comp.png',
			'title' => 'Loral Langemeier portrait',
			'alt'   => __( 'Loral Langemeier, founder of Integrated Wealth Systems', 'iws-blocks' ),
		),
		'hero-texture'         => array(
			'file'  => 'assets/seed/hero-texture.webp',
			'title' => 'Hero texture',
			'alt'   => '',
		),
		'scholarship-photo'    => array(
			'file'  => 'assets/seed/scholarship-graduates.webp',
			'title' => 'Graduates holding diplomas',
			'alt'   => '',
		),
		'bigtable-poster'      => array(
			'url'   => $live . '2024/09/VS-WhyJoinTheBigTablefromLoralLangemeieronVimeo-207.jpg',
			'title' => 'The Big Table video poster',
			'alt'   => '',
		),
		'alex-ford-poster'     => array(
			'url'   => $live . '2026/08/alex-ford-testimonial-sm.webp',
			'title' => 'Alex Ford testimonial poster',
			'alt'   => '',
		),
		'testimonial-2-poster' => array(
			'url'   => $live . '2026/08/testimonial-2-sm.webp',
			'title' => 'Client testimonial 2 poster',
			'alt'   => '',
		),
		'testimonial-3-poster' => array(
			'url'   => $live . '2026/08/testimonial-3-sm.webp',
			'title' => 'Client testimonial 3 poster',
			'alt'   => '',
		),
		'testimonial-4-poster' => array(
			'url'   => $live . '2026/08/testimonial-4-sm.webp',
			'title' => 'Client testimonial 4 poster',
			'alt'   => '',
		),
		'site-logo'            => array(
			'url'   => $live . '2024/07/iws-new-logo.png',
			'title' => 'Integrated Wealth Systems logo',
			'alt'   => __( 'Integrated Wealth Systems', 'iws-blocks' ),
		),
		'logo-the-view'        => array(
			'file'  => 'assets/seed/logo-the-view.png',
			'title' => 'The View logo',
			'alt'   => 'The View',
		),
		'logo-is'              => array(
			'file'  => 'assets/seed/logo-is.png',
			'title' => 'IS logo',
			'alt'   => 'IS',
		),
		'logo-dr-phil'         => array(
			'file'  => 'assets/seed/logo-dr-phil.png',
			'title' => 'Dr. Phil logo',
			'alt'   => 'Dr. Phil',
		),
		'logo-cnbc'            => array(
			'file'  => 'assets/seed/logo-cnbc.png',
			'title' => 'CNBC logo',
			'alt'   => 'CNBC',
		),
		'logo-fox-business'    => array(
			'file'  => 'assets/seed/logo-fox-business.png',
			'title' => 'Fox Business logo',
			'alt'   => 'Fox Business',
		),
		'logo-forbes'          => array(
			'file'  => 'assets/seed/logo-forbes.png',
			'title' => 'Forbes logo',
			'alt'   => 'Forbes',
		),
	);
}

/**
 * An imported starter image, ready for a block's attributes.
 *
 * @param string $slug Key from iws_blocks_seed_media_manifest().
 * @return array{id: int, url: string, alt: string}|null Null until `wp iws media` has imported it.
 */
function iws_blocks_seed_media( $slug ) {
	$map = get_option( IWS_BLOCKS_SEED_MEDIA_OPTION, array() );
	$id  = (int) ( $map[ $slug ] ?? 0 );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return null;
	}

	return array(
		'id'  => $id,
		'url' => (string) wp_get_attachment_image_url( $id, 'full' ),
		'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}
