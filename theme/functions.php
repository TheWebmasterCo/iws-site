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

require_once __DIR__ . '/inc/performance.php';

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
		IWS_THEME_VERSION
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
 * Pattern category for theme (core-block) patterns.
 */
function iws_theme_register_pattern_category() {
	register_block_pattern_category(
		'iws-sections',
		array( 'label' => __( 'IWS Sections', 'iws' ) )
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
			'ver'    => IWS_THEME_VERSION,
		)
	);
}
add_action( 'init', 'iws_theme_register_mega_nav' );
