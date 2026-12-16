<?php
/**
 * WP-CLI command class: `wp iws homepage`, `wp iws media` and `wp iws events`.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the homepage from the IWS Homepage pattern and imports its starter images.
 */
class IWS_Blocks_CLI {

	/**
	 * Create or refresh the homepage from the Homepage pattern, on the Builder template.
	 *
	 * Uses the current front page if there is one, otherwise a page with the slug "home", otherwise a new "Home" page.
	 * An existing page with content is only replaced with --force; its old content stays in the page's revisions.
	 * A published page becomes the front page; a draft does not (visitors would get an empty front page), so
	 * review it with the preview link and publish it in the editor, which also makes it the front page.
	 * Run `wp iws media` first so the sections arrive with their images.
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
	 *     wp iws homepage --status=draft
	 *     wp iws media && wp iws homepage --force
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

		$verb = $page ? 'Updated' : 'Created';
		if ( 'publish' !== get_post_status( $id ) ) {
			WP_CLI::success( sprintf( '%s draft page %d on the Builder template. Preview it (logged in): %s', $verb, $id, get_preview_post_link( $id ) ) );
			WP_CLI::line( 'Publish it in the editor when it is approved, then run: wp option update show_on_front page && wp option update page_on_front ' . $id );
			return;
		}

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );

		WP_CLI::success( sprintf( '%s page %d on the Builder template and set it as the front page: %s', $verb, $id, get_permalink( $id ) ) );
	}

	/**
	 * Import the homepage's starter images into the Media Library.
	 *
	 * Loral's portrait, the Big Table video poster and the site logo come from the live site; the press logos and
	 * the hero texture ship with the plugin. Each image is imported once: run it again and images already in the
	 * library are kept (use --force to import fresh copies). Sets the site logo if the site has none.
	 *
	 * Then rebuild the homepage so its sections pick the images up: `wp iws homepage --force`. Sections inserted
	 * from the IWS Sections patterns in the editor get them too.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Import fresh copies even if the images are already in the library, and replace the site logo.
	 *
	 * [--only=<slugs>]
	 * : Comma-separated image slugs to work on (for example logo-forbes,logo-cnbc); the rest are left alone.
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws media
	 *     wp iws media && wp iws homepage --force
	 *
	 *     # Refresh just the press logos after the plugin ships new files.
	 *     wp iws media --force --only=logo-the-view,logo-is,logo-dr-phil,logo-cnbc,logo-fox-business,logo-forbes
	 *
	 * @param array $args       Positional arguments (unused).
	 * @param array $assoc_args Flags.
	 */
	public function media( $args, $assoc_args ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$force = (bool) WP_CLI\Utils\get_flag_value( $assoc_args, 'force', false );
		$map   = get_option( IWS_BLOCKS_SEED_MEDIA_OPTION, array() );
		$added = 0;
		$kept  = 0;
		$fail  = 0;

		$items = iws_blocks_seed_media_manifest();
		$only  = array_filter( array_map( 'trim', explode( ',', (string) ( $assoc_args['only'] ?? '' ) ) ) );
		if ( $only ) {
			$unknown = array_diff( $only, array_keys( $items ) );
			if ( $unknown ) {
				WP_CLI::error( sprintf( 'Unknown image slug(s): %s. Known: %s.', implode( ', ', $unknown ), implode( ', ', array_keys( $items ) ) ) );
			}
			$items = array_intersect_key( $items, array_flip( $only ) );
		}

		foreach ( $items as $slug => $item ) {
			if ( ! $force && iws_blocks_seed_media( $slug ) ) {
				WP_CLI::line( sprintf( '  %-18s already in the library (ID %d)', $slug, $map[ $slug ] ) );
				++$kept;
				continue;
			}

			$id = $this->import_image( $item );
			if ( is_wp_error( $id ) ) {
				WP_CLI::warning( sprintf( '%s: %s', $slug, $id->get_error_message() ) );
				++$fail;
				continue;
			}

			update_post_meta( $id, '_wp_attachment_image_alt', $item['alt'] );
			update_post_meta( $id, '_iws_seed', $slug );
			$map[ $slug ] = $id;
			update_option( IWS_BLOCKS_SEED_MEDIA_OPTION, $map, false );
			WP_CLI::line( sprintf( '  %-18s imported (ID %d)', $slug, $id ) );
			++$added;
		}

		$logo = iws_blocks_seed_media( 'site-logo' );
		if ( $logo && isset( $items['site-logo'] ) && ( $force || ! get_option( 'site_logo' ) ) ) {
			update_option( 'site_logo', $logo['id'] );
			set_theme_mod( 'custom_logo', $logo['id'] );
			WP_CLI::line( '  Site logo set.' );
		}

		$summary = sprintf( '%d imported, %d already there, %d failed.', $added, $kept, $fail );
		if ( $fail ) {
			WP_CLI::error( $summary . ' Fix the warnings above and run it again; images already imported are kept.' );
		}
		WP_CLI::success( $summary . ' Next: wp iws homepage --force (rebuilds the homepage with the images).' );
	}

	/**
	 * Copy one manifest image into the Media Library.
	 *
	 * @param array $item Manifest entry: `url` or `file`, plus `title`.
	 * @return int|WP_Error Attachment ID.
	 */
	private function import_image( array $item ) {
		if ( ! empty( $item['url'] ) ) {
			$tmp  = download_url( $item['url'], 120 );
			$name = basename( wp_parse_url( $item['url'], PHP_URL_PATH ) );
		} else {
			$src = IWS_BLOCKS_DIR . '/' . $item['file'];
			if ( ! is_readable( $src ) ) {
				return new WP_Error( 'iws_seed_missing', sprintf( 'Missing file %s in the plugin.', $item['file'] ) );
			}
			$tmp = wp_tempnam( basename( $src ) );
			if ( ! $tmp || ! copy( $src, $tmp ) ) {
				return new WP_Error( 'iws_seed_copy', sprintf( 'Could not copy %s to a temporary file.', $item['file'] ) );
			}
			$name = basename( $src );
		}

		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}

		$id = media_handle_sideload(
			array(
				'name'     => $name,
				'tmp_name' => $tmp,
			),
			0,
			$item['title']
		);

		if ( is_wp_error( $id ) && file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		return $id;
	}

	/**
	 * Refresh the stored upcoming events from the events feed (Settings → IWS Events), or load them from a file.
	 *
	 * ## OPTIONS
	 *
	 * [--file=<path>]
	 * : Load events from a saved feed response (JSON from /wp-json/tribe/events/v1/events) instead of fetching.
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws events
	 *     wp iws events --file=events.json
	 *
	 * @param array $args       Positional arguments (unused).
	 * @param array $assoc_args Flags.
	 */
	public function events( $args, $assoc_args ) {
		$file = WP_CLI\Utils\get_flag_value( $assoc_args, 'file', '' );
		if ( $file ) {
			$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file given on the command line.
			if ( ! is_array( $data ) ) {
				WP_CLI::error( 'Could not read events JSON from ' . $file );
			}
			$count = iws_blocks_events_store( $data['events'] ?? $data, 'file: ' . basename( $file ) );
			WP_CLI::success( sprintf( 'Stored %d events from %s.', $count, $file ) );
			return;
		}
		if ( iws_blocks_events_local() ) {
			WP_CLI::success( 'The Events Calendar runs on this site; the block reads it directly.' );
			return;
		}
		$result = iws_blocks_events_refresh();
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
		WP_CLI::success( sprintf( 'Stored %d events from %s.', $result, iws_blocks_events_feed_url() ) );
	}
}
