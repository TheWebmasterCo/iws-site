<?php
/**
 * Pull side: runs a sync page by page. Used by the "Sync now" buttons (one page
 * per request, so nothing times out), by WP-CLI and by the scheduled pull.
 *
 * Each source type keeps a watermark: the newest "modified" time already
 * pulled. A normal sync asks only for items changed since then, so after the
 * first full copy a resync moves just the new and edited posts. The watermark
 * moves only when a run reaches its last page.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Source type => local type, for the types that exist here.
 *
 * @return array<string,string>
 */
function iws_sync_type_map() {
	return (array) iws_sync_settings()['type_map'];
}

/**
 * Pull and import one page.
 *
 * @param string $src_type Source post type.
 * @param int    $page     Page, from 1.
 * @param array  $args     full, force, dry_run (bool); per_page (int); include (int[]); since (string).
 * @return array|WP_Error page, total_pages, total, counts, log, done.
 */
function iws_sync_step( $src_type, $page, array $args = array() ) {
	$settings = iws_sync_settings();
	$map      = iws_sync_type_map();
	$type     = $map[ $src_type ] ?? '';
	if ( '' === $type || ! post_type_exists( $type ) ) {
		return new WP_Error(
			'iws_sync_local_type',
			sprintf(
				/* translators: 1: local post type, 2: source post type */
				__( 'This site has no "%1$s" post type to put "%2$s" into. Check the type map, and that IWS Blocks is active.', 'iws-sync' ),
				$type,
				$src_type
			)
		);
	}

	$state   = iws_sync_state();
	$include = array_filter( array_map( 'absint', (array) ( $args['include'] ?? array() ) ) );
	$after   = '';
	if ( ! empty( $args['since'] ) ) {
		$after = (string) $args['since'];
	} elseif ( empty( $args['full'] ) && ! $include ) {
		$after = (string) ( $state['types'][ $src_type ]['watermark'] ?? '' );
	}

	$data = iws_sync_remote(
		'items',
		array(
			'type'           => $src_type,
			'page'           => max( 1, (int) $page ),
			'per_page'       => (int) ( $args['per_page'] ?? 10 ),
			'modified_after' => $after ? $after . ' UTC' : '',
			'include'        => implode( ',', $include ),
			'rendered'       => 'rendered' === $settings['content_mode'] ? 1 : 0,
		)
	);
	if ( is_wp_error( $data ) ) {
		return $data;
	}

	$opts = array_merge(
		$settings,
		array(
			'force'   => ! empty( $args['force'] ),
			'dry_run' => ! empty( $args['dry_run'] ),
		)
	);

	$run = 1 === (int) $page ? array(
		'max'    => '',
		'counts' => array(),
	) : ( $state['run'][ $src_type ] ?? array(
		'max'    => '',
		'counts' => array(),
	) );

	$counts = array();
	$log    = array();
	foreach ( (array) $data['items'] as $item ) {
		$done                             = iws_sync_import_item( $item, $type, $opts );
		$counts[ $done['result'] ]        = ( $counts[ $done['result'] ] ?? 0 ) + 1;
		$run['counts'][ $done['result'] ] = ( $run['counts'][ $done['result'] ] ?? 0 ) + 1;
		if ( $item['modified_gmt'] > $run['max'] ) {
			$run['max'] = $item['modified_gmt'];
		}
		$log[] = array(
			'result'  => $done['result'],
			'title'   => wp_strip_all_tags( (string) $item['title'] ),
			'source'  => $item['link'],
			'edit'    => $done['id'] ? get_edit_post_link( $done['id'], 'raw' ) : '',
			'message' => $done['message'],
		);
	}

	$total_pages = (int) $data['total_pages'];
	$finished    = (int) $page >= $total_pages;

	$state = iws_sync_state(); // Re-read: imports can take a while.
	if ( $finished ) {
		unset( $state['run'][ $src_type ] );
		if ( empty( $args['dry_run'] ) && ! $include ) {
			$watermark = (string) ( $state['types'][ $src_type ]['watermark'] ?? '' );
			if ( '' !== $run['max'] && $run['max'] > $watermark ) {
				$state['types'][ $src_type ]['watermark'] = $run['max'];
			}
			$state['types'][ $src_type ]['last_run']    = time();
			$state['types'][ $src_type ]['last_counts'] = $run['counts'];
		}
	} else {
		$state['run'][ $src_type ] = $run;
	}
	iws_sync_save_state( $state );

	return array(
		'type'        => $src_type,
		'page'        => (int) $page,
		'total_pages' => $total_pages,
		'total'       => (int) $data['total'],
		'counts'      => $counts,
		'log'         => $log,
		'done'        => $finished,
	);
}

/**
 * Sync every mapped type to the end (or until the time budget runs out).
 *
 * @param array         $args     As iws_sync_step(), plus types (string[]) and budget (seconds, 0 = none).
 * @param callable|null $on_page  Called with each page's result.
 * @return array<string,array|WP_Error> Per type: counts, or the error.
 */
function iws_sync_run( array $args = array(), $on_page = null ) {
	$start   = time();
	$budget  = (int) ( $args['budget'] ?? 0 );
	$types   = ! empty( $args['types'] ) ? (array) $args['types'] : array_keys( iws_sync_type_map() );
	$summary = array();

	foreach ( $types as $src_type ) {
		$page   = 1;
		$counts = array();
		do {
			$step = iws_sync_step( $src_type, $page, $args );
			if ( is_wp_error( $step ) ) {
				$summary[ $src_type ] = $step;
				continue 2;
			}
			foreach ( $step['counts'] as $result => $n ) {
				$counts[ $result ] = ( $counts[ $result ] ?? 0 ) + $n;
			}
			if ( $on_page ) {
				call_user_func( $on_page, $step );
			}
			++$page;
		} while ( ! $step['done'] && ( ! $budget || time() - $start < $budget ) );
		$summary[ $src_type ] = $counts;
	}
	return $summary;
}

/**
 * The scheduled pull: new and changed items only, within a time budget.
 */
function iws_sync_cron_run() {
	$summary = iws_sync_run( array( 'budget' => 240 ) );
	$state   = iws_sync_state();
	$errors  = array();
	foreach ( $summary as $type => $result ) {
		if ( is_wp_error( $result ) ) {
			$errors[ $type ] = $result->get_error_message();
		}
	}
	$state['last_cron'] = array(
		'time'   => time(),
		'errors' => $errors,
	);
	iws_sync_save_state( $state );
}
add_action( IWS_SYNC_CRON, 'iws_sync_cron_run' );

/**
 * Local posts whose source post no longer exists (deleted or trashed there).
 *
 * @param string $src_type Source type.
 * @param bool   $trash    Move them to the trash.
 * @return array|WP_Error List of [id, title, link].
 */
function iws_sync_prune( $src_type, $trash = false ) {
	$ids = iws_sync_remote( 'ids', array( 'type' => $src_type ) );
	if ( is_wp_error( $ids ) ) {
		return $ids;
	}
	$alive = array_flip( array_map( 'intval', $ids ) );
	$type  = iws_sync_type_map()[ $src_type ] ?? '';
	$local = get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'meta_key'         => IWS_SYNC_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Admin-only tool.
			'meta_value'       => $src_type . ':', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Admin-only tool.
			'meta_compare'     => 'LIKE',
			'suppress_filters' => true,
		)
	);
	$gone  = array();
	foreach ( $local as $id ) {
		$src = (string) get_post_meta( $id, IWS_SYNC_META, true );
		if ( ! str_starts_with( $src, $src_type . ':' ) ) {
			continue;
		}
		if ( ! isset( $alive[ (int) substr( $src, strlen( $src_type ) + 1 ) ] ) ) {
			$gone[] = array(
				'id'    => (int) $id,
				'title' => get_the_title( $id ),
				'link'  => (string) get_post_meta( $id, '_iws_sync_link', true ),
			);
			if ( $trash ) {
				wp_trash_post( $id );
			}
		}
	}
	return $gone;
}

/**
 * Old path => new path for every imported, published post whose address
 * changed (e.g. /podcasts/x/ => /podcast/x/). For the redirect plugin at launch.
 *
 * @return array<string,string>
 */
function iws_sync_redirects() {
	$ids = get_posts(
		array(
			'post_type'        => array_values( iws_sync_type_map() ),
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'meta_key'         => '_iws_sync_link', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Admin-only tool.
			'suppress_filters' => true,
		)
	);
	$map = array();
	foreach ( $ids as $id ) {
		$old = (string) wp_parse_url( (string) get_post_meta( $id, '_iws_sync_link', true ), PHP_URL_PATH );
		$new = (string) wp_parse_url( (string) get_permalink( $id ), PHP_URL_PATH );
		if ( '' !== $old && $old !== $new ) {
			$map[ $old ] = $new;
		}
	}
	ksort( $map );
	return $map;
}
