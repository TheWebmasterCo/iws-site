<?php
/**
 * Share side (runs on the live site).
 *
 * Read-only REST routes, off until a key is generated under Settings → IWS
 * Content Sync. Every request must send that key in the X-IWS-Sync-Key header.
 * Nothing is written on this side.
 *
 * GET /iws-sync/v1/info                 Types and counts, for "Test connection".
 * GET /iws-sync/v1/items?type=&page=    Full posts, oldest change first.
 * GET /iws-sync/v1/ids?type=            Every ID of a type, to spot removals.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Statuses that are shared. Trash and auto-drafts never are.
 *
 * @return string[]
 */
function iws_sync_export_statuses() {
	return array( 'publish', 'future', 'draft', 'pending', 'private' );
}

/**
 * Post types this site will share.
 *
 * @return string[]
 */
function iws_sync_exportable_types() {
	$skip  = array( 'attachment', 'elementor_library', 'e-floating-buttons', 'tcb_symbol', 'tve_lead_shortcode', 'tve_saved_lp', 'tqb_quiz', 'tvd_content_set' );
	$types = array_diff( get_post_types( array( 'public' => true ) ), $skip );

	/**
	 * Filter the post types another site may pull.
	 *
	 * @param string[] $types Post type names.
	 */
	return array_values( apply_filters( 'iws_sync_exportable_types', $types ) );
}

/**
 * Register the share routes.
 */
function iws_sync_source_routes() {
	$type_arg = array(
		'type'              => 'string',
		'required'          => true,
		'sanitize_callback' => 'sanitize_key',
	);

	register_rest_route(
		'iws-sync/v1',
		'/info',
		array(
			'methods'             => 'GET',
			'callback'            => 'iws_sync_source_info',
			'permission_callback' => 'iws_sync_source_permission',
		)
	);

	register_rest_route(
		'iws-sync/v1',
		'/items',
		array(
			'methods'             => 'GET',
			'callback'            => 'iws_sync_source_items',
			'permission_callback' => 'iws_sync_source_permission',
			'args'                => array(
				'type'           => $type_arg,
				'page'           => array(
					'type'    => 'integer',
					'default' => 1,
					'minimum' => 1,
				),
				'per_page'       => array(
					'type'    => 'integer',
					'default' => 20,
					'minimum' => 1,
					'maximum' => 100,
				),
				'modified_after' => array(
					'type'    => 'string',
					'default' => '',
				),
				'include'        => array(
					'type'    => 'string',
					'default' => '',
				),
				'rendered'       => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
		)
	);

	register_rest_route(
		'iws-sync/v1',
		'/ids',
		array(
			'methods'             => 'GET',
			'callback'            => 'iws_sync_source_ids',
			'permission_callback' => 'iws_sync_source_permission',
			'args'                => array( 'type' => $type_arg ),
		)
	);
}
add_action( 'rest_api_init', 'iws_sync_source_routes' );

/**
 * Only callers with the key. With no key set, sharing is off.
 *
 * @param WP_REST_Request $request Request.
 * @return true|WP_Error
 */
function iws_sync_source_permission( WP_REST_Request $request ) {
	$key = (string) iws_sync_settings()['export_key'];
	if ( '' === $key ) {
		return new WP_Error( 'iws_sync_off', __( 'Sharing is turned off on this site. Generate a key under Settings → IWS Content Sync.', 'iws-sync' ), array( 'status' => 403 ) );
	}
	$sent = (string) $request->get_header( 'x_iws_sync_key' );
	if ( '' === $sent || ! hash_equals( $key, $sent ) ) {
		return new WP_Error( 'iws_sync_key', __( 'The access key does not match.', 'iws-sync' ), array( 'status' => 403 ) );
	}
	nocache_headers();
	return true;
}

/**
 * Reject types this site does not share.
 *
 * @param string $type Post type.
 * @return true|WP_Error
 */
function iws_sync_source_check_type( $type ) {
	if ( ! in_array( $type, iws_sync_exportable_types(), true ) ) {
		return new WP_Error( 'iws_sync_type', sprintf( /* translators: %s: post type */ __( 'Post type "%s" is not shared.', 'iws-sync' ), $type ), array( 'status' => 400 ) );
	}
	return true;
}

/**
 * Site details, shared types and counts.
 *
 * @return WP_REST_Response
 */
function iws_sync_source_info() {
	$types = array();
	foreach ( iws_sync_exportable_types() as $type ) {
		$object  = get_post_type_object( $type );
		$counts  = (array) wp_count_posts( $type );
		$current = array();
		foreach ( iws_sync_export_statuses() as $status ) {
			$current[ $status ] = (int) ( $counts[ $status ] ?? 0 );
		}
		$types[ $type ] = array(
			'label'      => $object ? $object->labels->name : $type,
			'counts'     => $current,
			'taxonomies' => get_object_taxonomies( $type ),
		);
	}
	return rest_ensure_response(
		array(
			'name'    => get_bloginfo( 'name' ),
			'url'     => home_url( '/' ),
			'version' => IWS_SYNC_VERSION,
			'types'   => $types,
		)
	);
}

/**
 * One page of full items, least recently changed first.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function iws_sync_source_items( WP_REST_Request $request ) {
	$type  = $request['type'];
	$check = iws_sync_source_check_type( $type );
	if ( is_wp_error( $check ) ) {
		return $check;
	}

	$args = array(
		'post_type'        => $type,
		'post_status'      => iws_sync_export_statuses(),
		'posts_per_page'   => (int) $request['per_page'],
		'paged'            => (int) $request['page'],
		'orderby'          => array(
			'modified' => 'ASC',
			'ID'       => 'ASC',
		),
		'suppress_filters' => true,
	);

	$include = array_filter( array_map( 'absint', explode( ',', (string) $request['include'] ) ) );
	if ( $include ) {
		$args['post__in'] = $include;
	}

	$after = (string) $request['modified_after'];
	if ( '' !== $after && strtotime( $after ) ) {
		$args['date_query'] = array(
			array(
				'column'    => 'post_modified_gmt',
				'after'     => gmdate( 'Y-m-d H:i:s', strtotime( $after ) ),
				'inclusive' => true,
			),
		);
	}

	$query = new WP_Query( $args );
	$items = array();
	foreach ( $query->posts as $post ) {
		$items[] = iws_sync_source_item( $post, (bool) $request['rendered'] );
	}

	return rest_ensure_response(
		array(
			'type'        => $type,
			'page'        => (int) $request['page'],
			'total'       => (int) $query->found_posts,
			'total_pages' => (int) $query->max_num_pages,
			'items'       => $items,
		)
	);
}

/**
 * Every ID of a type that is still shared (any shared status).
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function iws_sync_source_ids( WP_REST_Request $request ) {
	$check = iws_sync_source_check_type( $request['type'] );
	if ( is_wp_error( $check ) ) {
		return $check;
	}
	$ids = get_posts(
		array(
			'post_type'        => $request['type'],
			'post_status'      => iws_sync_export_statuses(),
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	return rest_ensure_response( array_map( 'intval', $ids ) );
}

/**
 * Which page builder made a post, if any. Builder posts keep little or nothing
 * useful in post_content, so their rendered HTML is sent as well.
 *
 * @param int $post_id Post ID.
 * @return string '' when none.
 */
function iws_sync_source_builder( $post_id ) {
	$data = (string) get_post_meta( $post_id, '_elementor_data', true );
	if ( 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) && '' !== $data && '[]' !== $data ) {
		return 'elementor';
	}
	if ( get_post_meta( $post_id, 'tcb_editor_enabled', true ) ) {
		return 'thrive';
	}
	if ( get_post_meta( $post_id, '_op3_mode', true ) || get_post_meta( $post_id, '_op3_summary', true ) ) {
		return 'optimizepress';
	}
	return '';
}

/**
 * Whether a meta key is worth sending. Builder data, caches, locks and
 * revision bookkeeping stay behind; SEO fields and plain custom fields go.
 *
 * @param string $key Meta key.
 * @return bool
 */
function iws_sync_source_meta_allowed( $key ) {
	$seo = array( '_yoast_wpseo_title', '_yoast_wpseo_metadesc', '_yoast_wpseo_focuskw', '_yoast_wpseo_canonical', '_yoast_wpseo_meta-robots-noindex', '_yoast_wpseo_opengraph-title', '_yoast_wpseo_opengraph-description', '_yoast_wpseo_twitter-title', '_yoast_wpseo_twitter-description' );
	if ( in_array( $key, $seo, true ) || str_starts_with( $key, 'rank_math_' ) ) {
		return true;
	}
	if ( str_starts_with( $key, '_' ) ) {
		return false;
	}
	foreach ( array( 'tve_', 'tcb', 'tva_', 'tqb_', 'thrive', 'elementor', 'op3', 'optimizepress', 'wp_rocket', 'rocket_', 'ao_', 'spay_', 'jetpack', 'nf_', 'wpcode' ) as $prefix ) {
		if ( str_starts_with( $key, $prefix ) ) {
			return false;
		}
	}

	/**
	 * Filter whether a meta key is shared.
	 *
	 * @param bool   $allowed Whether to share it.
	 * @param string $key     Meta key.
	 */
	return (bool) apply_filters( 'iws_sync_source_meta_allowed', true, $key );
}

/**
 * Everything the other site needs to recreate one post.
 *
 * @param WP_Post $post     Post.
 * @param bool    $rendered Also send the rendered content.
 * @return array
 */
function iws_sync_source_item( WP_Post $post, $rendered ) {
	$author = get_userdata( (int) $post->post_author );

	$terms = array();
	foreach ( get_object_taxonomies( $post->post_type ) as $taxonomy ) {
		$list = wp_get_object_terms( $post->ID, $taxonomy );
		if ( is_wp_error( $list ) || ! $list ) {
			continue;
		}
		foreach ( $list as $term ) {
			$parent               = $term->parent ? get_term( $term->parent, $taxonomy ) : null;
			$terms[ $taxonomy ][] = array(
				'name'        => $term->name,
				'slug'        => $term->slug,
				'description' => $term->description,
				'parent'      => ( $parent && ! is_wp_error( $parent ) ) ? array(
					'name' => $parent->name,
					'slug' => $parent->slug,
				) : null,
			);
		}
	}

	$featured = null;
	$thumb_id = (int) get_post_thumbnail_id( $post );
	if ( $thumb_id ) {
		$thumb    = get_post( $thumb_id );
		$featured = array(
			'url'     => wp_get_original_image_url( $thumb_id ) ? wp_get_original_image_url( $thumb_id ) : wp_get_attachment_url( $thumb_id ),
			'alt'     => (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ),
			'title'   => $thumb ? $thumb->post_title : '',
			'caption' => $thumb ? $thumb->post_excerpt : '',
		);
	}

	$meta = array();
	foreach ( get_post_meta( $post->ID ) as $key => $values ) {
		if ( iws_sync_source_meta_allowed( $key ) ) {
			$meta[ $key ] = array_map( 'maybe_unserialize', $values );
		}
	}

	$builder = iws_sync_source_builder( $post->ID );
	$html    = null;
	if ( $rendered || '' !== $builder ) {
		$previous        = $GLOBALS['post'] ?? null;
		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the_content filters read the global post.
		setup_postdata( $post );
		if ( 'elementor' === $builder && class_exists( '\Elementor\Plugin' ) ) {
			// Elementor only filters the_content on front-end requests.
			$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post->ID, true );
		}
		if ( empty( $html ) ) {
			$html = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook.
		}
		$GLOBALS['post'] = $previous; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restoring it.
		wp_reset_postdata();
	}

	return array(
		'id'               => $post->ID,
		'type'             => $post->post_type,
		'link'             => get_permalink( $post ),
		'slug'             => $post->post_name,
		'status'           => $post->post_status,
		'password'         => $post->post_password,
		'date_gmt'         => $post->post_date_gmt,
		'modified_gmt'     => $post->post_modified_gmt,
		'title'            => $post->post_title,
		'content'          => $post->post_content,
		'content_rendered' => $html,
		'builder'          => $builder,
		'excerpt'          => $post->post_excerpt,
		'comment_status'   => $post->comment_status,
		'ping_status'      => $post->ping_status,
		'menu_order'       => (int) $post->menu_order,
		'author'           => $author ? array(
			'login'        => $author->user_login,
			'slug'         => $author->user_nicename,
			'display_name' => $author->display_name,
		) : null,
		'terms'            => $terms,
		'featured'         => $featured,
		'meta'             => $meta,
	);
}
