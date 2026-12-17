<?php
/**
 * WP-CLI: `wp iws-sync …`.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pull posts and podcasts from the live site.
 */
class IWS_Sync_CLI {

	/**
	 * Show the live site's shared types and counts.
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws-sync check
	 */
	public function check() {
		$info = iws_sync_remote( 'info' );
		if ( is_wp_error( $info ) ) {
			WP_CLI::error( $info->get_error_message() );
		}
		WP_CLI::log( sprintf( '%s (%s), IWS Content Sync %s', $info['name'], $info['url'], $info['version'] ) );
		$rows = array();
		foreach ( $info['types'] as $type => $t ) {
			$rows[] = array_merge(
				array(
					'type'   => $type,
					'mapped' => iws_sync_type_map()[ $type ] ?? '',
				),
				$t['counts'],
				array( 'taxonomies' => implode( ', ', $t['taxonomies'] ) )
			);
		}
		WP_CLI\Utils\format_items( 'table', $rows, array_keys( $rows[0] ?? array( 'type' => '' ) ) );
	}

	/**
	 * Pull new and changed items (or everything with --full).
	 *
	 * ## OPTIONS
	 *
	 * [--type=<type>]
	 * : Only this live post type (e.g. podcasts). Default: every mapped type.
	 *
	 * [--full]
	 * : Re-check every item, not just those changed since the last sync. Unchanged items are still skipped.
	 *
	 * [--force]
	 * : Overwrite posts that were edited on this site, and re-save unchanged ones.
	 *
	 * [--since=<date>]
	 * : Only items changed on the live site since this date (e.g. 2026-12-01).
	 *
	 * [--ids=<ids>]
	 * : Only these live post IDs (comma separated). Needs --type.
	 *
	 * [--dry-run]
	 * : Report what would happen without saving anything.
	 *
	 * [--per-page=<n>]
	 * : Items per request.
	 * ---
	 * default: 20
	 * ---
	 *
	 * [--verbose]
	 * : List every item, not just changes.
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws-sync run
	 *     wp iws-sync run --type=podcasts --full
	 *     wp iws-sync run --type=post --ids=61720 --force
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Named args.
	 */
	public function run( $args, $assoc_args ) {
		$type = $assoc_args['type'] ?? '';
		if ( ! empty( $assoc_args['ids'] ) && '' === $type ) {
			WP_CLI::error( '--ids needs --type.' );
		}
		$verbose = ! empty( $assoc_args['verbose'] );
		$summary = iws_sync_run(
			array(
				'types'    => $type ? array( $type ) : array(),
				'full'     => ! empty( $assoc_args['full'] ),
				'force'    => ! empty( $assoc_args['force'] ),
				'dry_run'  => ! empty( $assoc_args['dry-run'] ),
				'since'    => $assoc_args['since'] ?? '',
				'include'  => isset( $assoc_args['ids'] ) ? explode( ',', $assoc_args['ids'] ) : array(),
				'per_page' => (int) ( $assoc_args['per-page'] ?? 20 ),
			),
			function ( $step ) use ( $verbose ) {
				WP_CLI::log( sprintf( '%s: page %d of %d', $step['type'], $step['page'], max( 1, $step['total_pages'] ) ) );
				foreach ( $step['log'] as $entry ) {
					if ( $verbose || ! in_array( $entry['result'], array( 'unchanged' ), true ) ) {
						WP_CLI::log( sprintf( '  %-9s %s%s', $entry['result'], $entry['title'], $entry['message'] ? ' (' . $entry['message'] . ')' : '' ) );
					}
				}
			}
		);

		$failed = false;
		foreach ( $summary as $src_type => $result ) {
			if ( is_wp_error( $result ) ) {
				WP_CLI::warning( $src_type . ': ' . $result->get_error_message() );
				$failed = true;
				continue;
			}
			WP_CLI::log( $src_type . ': ' . iws_sync_counts_text( $result ) );
		}
		if ( $failed ) {
			WP_CLI::halt( 1 );
		}
		WP_CLI::success( ! empty( $assoc_args['dry-run'] ) ? 'Dry run finished; nothing was saved.' : 'Sync finished.' );
	}

	/**
	 * List (or trash) local copies of items that were deleted on the live site.
	 *
	 * ## OPTIONS
	 *
	 * [--type=<type>]
	 * : Live post type. Default: every mapped type.
	 *
	 * [--trash]
	 * : Move them to the trash here.
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Named args.
	 */
	public function prune( $args, $assoc_args ) {
		$types = isset( $assoc_args['type'] ) ? array( $assoc_args['type'] ) : array_keys( iws_sync_type_map() );
		$trash = ! empty( $assoc_args['trash'] );
		foreach ( $types as $type ) {
			$gone = iws_sync_prune( $type, $trash );
			if ( is_wp_error( $gone ) ) {
				WP_CLI::warning( $type . ': ' . $gone->get_error_message() );
				continue;
			}
			foreach ( $gone as $row ) {
				WP_CLI::log( sprintf( '  %s #%d %s (%s)', $trash ? 'trashed' : 'gone', $row['id'], $row['title'], $row['link'] ) );
			}
			WP_CLI::log( sprintf( '%s: %d no longer on the live site.', $type, count( $gone ) ) );
		}
	}

	/**
	 * Old address => new address for imported posts whose URL changed, for the
	 * redirect plugin at launch.
	 *
	 * ## OPTIONS
	 *
	 * [--format=<format>]
	 * : table, csv or json.
	 * ---
	 * default: csv
	 * ---
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Named args.
	 */
	public function redirects( $args, $assoc_args ) {
		$rows = array();
		foreach ( iws_sync_redirects() as $from => $to ) {
			$rows[] = array(
				'from' => $from,
				'to'   => $to,
			);
		}
		WP_CLI\Utils\format_items( $assoc_args['format'] ?? 'csv', $rows, array( 'from', 'to' ) );
	}

	/**
	 * Set the live site address and access key from the command line.
	 *
	 * ## OPTIONS
	 *
	 * --key=<key>
	 * : The access key shown on the live site.
	 *
	 * [--source=<url>]
	 * : The live site address (default: https://integratedwealthsystems.com).
	 *
	 * ## EXAMPLES
	 *
	 *     wp iws-sync connect --key=abc123
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Named args.
	 */
	public function connect( $args, $assoc_args ) {
		$changes = array( 'source_key' => sanitize_text_field( $assoc_args['key'] ) );
		if ( ! empty( $assoc_args['source'] ) ) {
			$changes['source_url'] = esc_url_raw( $assoc_args['source'] );
		}
		iws_sync_update_settings( $changes );
		WP_CLI::success( 'Saved. Run `wp iws-sync check` to test it.' );
	}
}
