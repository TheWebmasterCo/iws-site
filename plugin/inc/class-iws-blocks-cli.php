<?php
/**
 * WP-CLI command class: `wp iws homepage`.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the homepage from the IWS Homepage pattern.
 */
class IWS_Blocks_CLI {

	/**
	 * Create or refresh the homepage from the Homepage pattern, on the Builder template, and set it as the front page.
	 *
	 * Uses the current front page if there is one, otherwise a page with the slug "home", otherwise a new "Home" page.
	 * An existing page with content is only replaced with --force; its old content stays in the page's revisions.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Replace the content of an existing homepage.
	 *
	 * [--status=<status>]
	 * : Status for a new page.
	 * ---
	 * default: publish
	 * options:
	 *   - publish
	 *   - draft
	 * ---
	 *
	 * [--dry-run]
	 * : Print the block markup instead of saving it.
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws homepage
	 *     wp iws homepage --force
	 *     wp iws homepage --dry-run > home.html
	 *
	 * @param array $args       Positional arguments (unused).
	 * @param array $assoc_args Flags.
	 */
	public function homepage( $args, $assoc_args ) {
		$content = iws_blocks_expand_pattern( 'iws-blocks/homepage' );
		if ( '' === trim( $content ) ) {
			WP_CLI::error( 'The Homepage pattern is not registered. Is IWS Blocks built (npm run build) and active?' );
		}

		if ( WP_CLI\Utils\get_flag_value( $assoc_args, 'dry-run', false ) ) {
			WP_CLI::line( $content );
			return;
		}

		$page = null;
		if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
			$page = get_post( (int) get_option( 'page_on_front' ) );
		}
		if ( ! $page ) {
			$page = get_page_by_path( 'home' );
		}

		if ( $page && '' !== trim( $page->post_content ) && ! WP_CLI\Utils\get_flag_value( $assoc_args, 'force', false ) ) {
			WP_CLI::error( sprintf( 'Page %d ("%s") already has content. Run again with --force to replace it (the old content stays in its revisions).', $page->ID, $page->post_title ) );
		}

		// The markup is our own pattern; skip the HTML filter so inline styles (rgba(), clamp()) survive a CLI run with no user.
		kses_remove_filters();

		$postarr = array(
			'post_type'    => 'page',
			'post_content' => $content,
			'meta_input'   => array( '_wp_page_template' => 'page-builder' ),
		);
		if ( $page ) {
			$postarr['ID'] = $page->ID;
			$id            = wp_update_post( wp_slash( $postarr ), true );
		} else {
			$postarr['post_title']  = __( 'Home', 'iws-blocks' );
			$postarr['post_name']   = 'home';
			$postarr['post_status'] = WP_CLI\Utils\get_flag_value( $assoc_args, 'status', 'publish' );
			$id                     = wp_insert_post( wp_slash( $postarr ), true );
		}

		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id );
		}

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );

		WP_CLI::success( sprintf( '%s page %d on the Builder template and set it as the front page: %s', $page ? 'Updated' : 'Created', $id, get_permalink( $id ) ) );
	}
}
