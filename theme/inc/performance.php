<?php
/**
 * Front-end weight trims. Each one removes a request or inline payload that
 * the IWS design does not use.
 *
 * @package IWS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove the emoji detection script and styles (about 16 KB inline JS + CSS per page).
 */
function iws_theme_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'iws_theme_disable_emojis' );

/**
 * Drop head tags no visitor or crawler needs.
 */
function iws_theme_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'after_setup_theme', 'iws_theme_clean_head' );

/**
 * Keep jQuery and jQuery Migrate off the front end unless something explicitly needs them.
 * This only deregisters for anonymous visitors so admin-bar tools keep working.
 */
function iws_theme_no_front_end_jquery() {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-migrate' );
}
add_action( 'wp_enqueue_scripts', 'iws_theme_no_front_end_jquery', 100 );
