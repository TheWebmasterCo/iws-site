<?php
/**
 * IWS theme bootstrap.
 *
 * The theme is presentation only: tokens in theme.json, templates, parts and
 * core-block patterns. Custom blocks and post types live in the IWS Blocks plugin
 * so content survives a theme change.
 *
 * @package IWS
 */

defined( 'ABSPATH' ) || exit;

define( 'IWS_THEME_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Version for one of the theme's files: its modified time, so a deploy (git
 * pull) changes the URL and caches (WP Engine, browsers) fetch the new copy.
 *
 * @param string $file Path inside the theme.
 * @return string
 */
function iws_theme_asset_version( $file ) {
	$path = get_theme_file_path( $file );
	return file_exists( $path ) ? (string) filemtime( $path ) : IWS_THEME_VERSION;
}

require_once __DIR__ . '/inc/performance.php';
require_once __DIR__ . '/inc/latest-placeholders.php';

/**
 * Theme supports and editor styles.
 */
function iws_theme_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'iws_theme_setup' );

/**
 * Front-end global stylesheet (small; block styles load per block).
 */
function iws_theme_enqueue_styles() {
	wp_enqueue_style(
		'iws-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		iws_theme_asset_version( 'assets/css/theme.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'iws_theme_enqueue_styles' );

/**
 * Preload the two Lato weights used above the fold to avoid a font swap flash.
 */
function iws_theme_preload_fonts() {
	foreach ( array( '400-normal', '900-normal' ) as $weight ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( "assets/fonts/lato/lato-latin-{$weight}.woff2" ) )
		);
	}
}
add_action( 'wp_head', 'iws_theme_preload_fonts', 1 );

/**
 * Pattern category for theme (core-block) patterns. The IWS Blocks plugin puts
 * its section patterns in the same group, so editors find every section in one
 * place.
 */
function iws_theme_register_pattern_category() {
	register_block_pattern_category(
		'iws-sections',
		array(
			'label'       => __( 'IWS Sections', 'iws' ),
			'description' => __( 'Ready-made page sections in the IWS brand.', 'iws' ),
		)
	);
}
add_action( 'init', 'iws_theme_register_pattern_category' );

/**
 * Mega Nav: the "Mega" style for the core Navigation block. Its CSS loads only
 * on pages that render a Navigation block.
 */
function iws_theme_register_mega_nav() {
	register_block_style(
		'core/navigation',
		array(
			'name'  => 'mega',
			'label' => __( 'Mega', 'iws' ),
		)
	);
	wp_enqueue_block_style(
		'core/navigation',
		array(
			'handle' => 'iws-navigation-mega',
			'src'    => get_theme_file_uri( 'assets/css/blocks/navigation-mega.css' ),
			'path'   => get_theme_file_path( 'assets/css/blocks/navigation-mega.css' ),
			'ver'    => iws_theme_asset_version( 'assets/css/blocks/navigation-mega.css' ),
		)
	);
}
add_action( 'init', 'iws_theme_register_mega_nav' );

/**
 * Block styles that need CSS a style variation can't express (sticky
 * positioning, card hover). Editors pick them in the block's Styles panel; the
 * CSS is in assets/css/theme.css, which loads in the editor too.
 */
function iws_theme_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'sticky',
			'label' => __( 'Stays in view', 'iws' ),
		)
	);
	// Textures: a faint pattern drawn in the section's own text colour, so the
	// same style works on light and dark backgrounds. Pick the background in
	// the Color panel. Tiles are in assets/textures/.
	$iws_textures = array(
		'blueprint' => __( 'Texture: Blueprint', 'iws' ),
		'ledger'    => __( 'Texture: Ledger', 'iws' ),
		'contour'   => __( 'Texture: Contour', 'iws' ),
		'network'   => __( 'Texture: Network', 'iws' ),
	);
	foreach ( $iws_textures as $iws_slug => $iws_label ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'texture-' . $iws_slug,
				'label' => $iws_label,
			)
		);
	}
	// A photo that darkens slightly and fades into Cream on its right edge
	// (bottom edge on phones). Set the photo in the Background panel.
	register_block_style(
		'core/group',
		array(
			'name'  => 'photo-fade',
			'label' => __( 'Photo fade', 'iws' ),
		)
	);
	register_block_style(
		'core/list',
		array(
			'name'  => 'tiles',
			'label' => __( 'Numbered tiles', 'iws' ),
		)
	);

	register_block_style(
		'core/post-template',
		array(
			'name'  => 'media-cards',
			'label' => __( 'Media cards', 'iws' ),
		)
	);
}
add_action( 'init', 'iws_theme_register_block_styles' );

/**
 * A Query Loop set to a post type that isn't registered (yet) shows no results.
 * Core would otherwise fall back to blog posts, so the Latest content pattern's
 * podcast row would list articles until the podcast type arrives with the import.
 *
 * @param array    $query Query vars built from the block.
 * @param WP_Block $block Post Template block.
 * @return array
 */
function iws_theme_query_missing_post_type( $query, $block ) {
	$type = $block->context['query']['postType'] ?? '';
	if ( '' !== $type && ! post_type_exists( $type ) ) {
		$query['post__in'] = array( 0 );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'iws_theme_query_missing_post_type', 10, 2 );
