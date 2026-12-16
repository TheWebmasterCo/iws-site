<?php
/**
 * Pull side: create or update one local post from one source item.
 *
 * Each imported post remembers where it came from (_iws_sync_src = "type:id"),
 * so running the sync again updates it in place instead of adding a copy.
 * A post edited here after its last sync is left alone unless forced, so work
 * done on the new site is never overwritten by a resync.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Find the local post linked to a source item.
 *
 * @param string $src_type Source post type.
 * @param int    $src_id   Source post ID.
 * @param string $type     Local post type.
 * @return int 0 when none.
 */
function iws_sync_find_local( $src_type, $src_id, $type ) {
	$ids = get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'meta_key'         => IWS_SYNC_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off import lookups.
			'meta_value'       => $src_type . ':' . $src_id, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off import lookups.
			'suppress_filters' => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Import one item.
 *
 * @param array  $item  Item from the source's items route.
 * @param string $type  Local post type.
 * @param array  $opts  force (bool), dry_run (bool), plus the settings.
 * @return array{result:string, id:int, message:string}
 */
function iws_sync_import_item( array $item, $type, array $opts ) {
	$src_type = (string) $item['type'];
	$src_id   = (int) $item['id'];
	$force    = ! empty( $opts['force'] );
	$local_id = iws_sync_find_local( $src_type, $src_id, $type );
	$adopted  = false;

	if ( ! $local_id ) {
		// Same slug already here (made by hand or another import): link it
		// rather than add a duplicate.
		$same = get_posts(
			array(
				'post_type'        => $type,
				'post_status'      => 'any',
				'name'             => $item['slug'],
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		if ( $same && '' !== (string) $item['slug'] && ! get_post_meta( (int) $same[0], IWS_SYNC_META, true ) ) {
			$local_id = (int) $same[0];
			$adopted  = true;
		}
	}

	if ( $local_id && ! $force ) {
		if ( $adopted ) {
			if ( empty( $opts['dry_run'] ) ) {
				update_post_meta( $local_id, IWS_SYNC_META, $src_type . ':' . $src_id );
				update_post_meta( $local_id, '_iws_sync_link', esc_url_raw( $item['link'] ) );
				update_post_meta( $local_id, '_iws_sync_modified', $item['modified_gmt'] );
				update_post_meta( $local_id, '_iws_sync_synced_at', get_post_field( 'post_modified_gmt', $local_id ) );
			}
			return iws_sync_result( 'linked', $local_id, __( 'A post with the same slug was already here; linked it and left its content as is.', 'iws-sync' ) );
		}
		if ( get_post_meta( $local_id, '_iws_sync_modified', true ) === $item['modified_gmt'] ) {
			return iws_sync_result( 'unchanged', $local_id );
		}
		if ( ! empty( $opts['keep_local'] ) ) {
			$synced_at = strtotime( (string) get_post_meta( $local_id, '_iws_sync_synced_at', true ) . ' UTC' );
			$modified  = strtotime( get_post_field( 'post_modified_gmt', $local_id ) . ' UTC' );
			if ( $synced_at && $modified > $synced_at + 5 ) {
				return iws_sync_result( 'kept', $local_id, __( 'Edited on this site since the last sync; kept this site\'s version.', 'iws-sync' ) );
			}
		}
	}

	if ( ! empty( $opts['dry_run'] ) ) {
		return iws_sync_result( $local_id ? 'updated' : 'created', $local_id );
	}

	// Saved as an administrator would save it: no kses stripping of embeds.
	kses_remove_filters();

	$content = (string) $item['content'];
	// Block-editor content is always used as written, even when a builder's
	// flag is left over from someone once opening it in Elementor or Thrive.
	$is_blocks = str_contains( $content, '<!-- wp:' );
	if ( ! $is_blocks && ( 'rendered' === ( $opts['content_mode'] ?? 'raw' ) || '' !== (string) $item['builder'] ) && null !== $item['content_rendered'] ) {
		$content = (string) $item['content_rendered'];
	}

	if ( ! empty( $opts['clean_markup'] ) ) {
		$content = iws_sync_clean_content( $content );
	}

	$status = in_array( $item['status'], array( 'publish', 'future', 'draft', 'pending', 'private' ), true ) ? $item['status'] : 'draft';

	$postarr = array(
		'post_type'      => $type,
		'post_title'     => (string) $item['title'],
		'post_content'   => $content,
		'post_excerpt'   => empty( $opts['clean_markup'] ) ? (string) $item['excerpt'] : trim( wp_strip_all_tags( iws_sync_strip_builder_shortcodes( (string) $item['excerpt'] ) ) ),
		'post_status'    => $status,
		'post_password'  => (string) $item['password'],
		'post_name'      => (string) $item['slug'],
		'post_date'      => get_date_from_gmt( $item['date_gmt'] ),
		'post_date_gmt'  => $item['date_gmt'],
		'comment_status' => (string) $item['comment_status'],
		'ping_status'    => (string) $item['ping_status'],
		'menu_order'     => (int) $item['menu_order'],
		'post_author'    => iws_sync_author( $item['author'] ?? null ),
	);
	if ( '0000-00-00 00:00:00' === $item['date_gmt'] ) {
		unset( $postarr['post_date'], $postarr['post_date_gmt'] );
	}
	if ( $local_id ) {
		$postarr['ID'] = $local_id;
	}

	$saved = $local_id ? wp_update_post( wp_slash( $postarr ), true ) : wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $saved ) ) {
		kses_init();
		return iws_sync_result( 'error', $local_id, $saved->get_error_message() );
	}
	$post_id = (int) $saved;
	$notes   = array();

	update_post_meta( $post_id, IWS_SYNC_META, $src_type . ':' . $src_id );
	update_post_meta( $post_id, '_iws_sync_link', esc_url_raw( $item['link'] ) );

	// Terms.
	$notes = array_merge( $notes, iws_sync_apply_terms( $post_id, $type, (array) $item['terms'], (array) $opts['tax_map'] ) );

	// Meta.
	foreach ( iws_sync_map_meta( (array) $item['meta'] ) as $key => $values ) {
		delete_post_meta( $post_id, $key );
		foreach ( $values as $value ) {
			add_post_meta( $post_id, $key, wp_slash( $value ) );
		}
	}

	// Podcast player: the live site keeps a Captivate embed (with inline
	// styles) in a custom field. Keep just its player address.
	$player = iws_sync_find_player( (array) $item['meta'] );
	if ( '' !== $player ) {
		update_post_meta( $post_id, 'iws_podcast_player', $player );
	}

	// Images.
	if ( ! empty( $opts['copy_images'] ) ) {
		$source_host = wp_parse_url( (string) $item['link'], PHP_URL_HOST );
		$new_content = iws_sync_localize_images( $content, (string) $source_host, $post_id );
		if ( $new_content !== $content ) {
			wp_update_post( wp_slash( array( 'ID' => $post_id, 'post_content' => $new_content ) ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Short call.
		}
	}

	if ( ! empty( $item['featured']['url'] ) ) {
		$thumb = ! empty( $opts['copy_images'] ) ? iws_sync_sideload( $item['featured']['url'], $post_id, $item['featured'] ) : 0;
		if ( $thumb ) {
			set_post_thumbnail( $post_id, $thumb );
		} elseif ( ! empty( $opts['copy_images'] ) ) {
			$notes[] = __( 'Featured image could not be copied.', 'iws-sync' );
		}
	} elseif ( get_post_thumbnail_id( $post_id ) && get_post_meta( (int) get_post_thumbnail_id( $post_id ), '_iws_sync_src_url', true ) ) {
		delete_post_thumbnail( $post_id );
	}

	kses_init();

	update_post_meta( $post_id, '_iws_sync_modified', $item['modified_gmt'] );
	clean_post_cache( $post_id );
	update_post_meta( $post_id, '_iws_sync_synced_at', get_post_field( 'post_modified_gmt', $post_id ) );

	return iws_sync_result( $local_id ? 'updated' : 'created', $post_id, implode( ' ', $notes ) );
}

/**
 * Result shape.
 *
 * @param string $result  created, updated, unchanged, kept, linked or error.
 * @param int    $id      Local post ID.
 * @param string $message Note.
 * @return array
 */
function iws_sync_result( $result, $id, $message = '' ) {
	return array(
		'result'  => $result,
		'id'      => (int) $id,
		'message' => $message,
	);
}

/**
 * Local author for a source author: same login, then same nicename, then the
 * first administrator.
 *
 * @param array|null $author Source author.
 * @return int
 */
function iws_sync_author( $author ) {
	static $cache = array();
	$key          = is_array( $author ) ? $author['login'] : '';
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$user = null;
	if ( is_array( $author ) ) {
		$user = get_user_by( 'login', $author['login'] );
		if ( ! $user ) {
			$user = get_user_by( 'slug', $author['slug'] );
		}
	}
	if ( ! $user ) {
		$admins = get_users(
			array(
				'role'    => 'administrator',
				'number'  => 1,
				'orderby' => 'ID',
			)
		);
		$user   = $admins ? $admins[0] : null;
	}
	$cache[ $key ] = $user ? (int) $user->ID : 0;
	return $cache[ $key ];
}

/**
 * Set a post's terms, creating any that are missing. Taxonomies this site
 * doesn't have for the type are skipped and reported.
 *
 * @param int    $post_id Post ID.
 * @param string $type    Local post type.
 * @param array  $terms   Source terms by taxonomy.
 * @param array  $tax_map Source taxonomy => local taxonomy.
 * @return string[] Notes.
 */
function iws_sync_apply_terms( $post_id, $type, array $terms, array $tax_map ) {
	$notes   = array();
	$allowed = get_object_taxonomies( $type );
	$by_tax  = array();

	foreach ( $terms as $src_tax => $list ) {
		$taxonomy = $tax_map[ $src_tax ] ?? $src_tax;
		if ( ! in_array( $taxonomy, $allowed, true ) ) {
			$notes[] = sprintf( /* translators: %s: taxonomy */ __( 'Skipped "%s" terms (no such taxonomy here).', 'iws-sync' ), $src_tax );
			continue;
		}
		foreach ( (array) $list as $term ) {
			$id = iws_sync_term_id( $term, $taxonomy );
			if ( $id ) {
				$by_tax[ $taxonomy ][] = $id;
			}
		}
	}

	// Each taxonomy the source sends is replaced to match it; tags removed at
	// the source go here too. Taxonomies only this site has are not touched.
	foreach ( array_intersect( array( 'category', 'post_tag' ), $allowed ) as $taxonomy ) {
		$by_tax[ $taxonomy ] = $by_tax[ $taxonomy ] ?? array();
	}
	foreach ( $by_tax as $taxonomy => $ids ) {
		if ( 'category' === $taxonomy && ! $ids ) {
			continue; // Leave WordPress's default category in place.
		}
		wp_set_object_terms( $post_id, $ids, $taxonomy );
	}
	return $notes;
}

/**
 * Local term ID for a source term, creating it (and its parent) when missing.
 *
 * @param array  $term     name, slug, description, parent.
 * @param string $taxonomy Local taxonomy.
 * @return int
 */
function iws_sync_term_id( array $term, $taxonomy ) {
	$found = get_term_by( 'slug', $term['slug'], $taxonomy );
	if ( $found ) {
		return (int) $found->term_id;
	}
	$parent = 0;
	if ( ! empty( $term['parent']['slug'] ) && is_taxonomy_hierarchical( $taxonomy ) ) {
		$parent = iws_sync_term_id( $term['parent'], $taxonomy );
	}
	$made = wp_insert_term(
		$term['name'],
		$taxonomy,
		array(
			'slug'        => $term['slug'],
			'description' => $term['description'] ?? '',
			'parent'      => $parent,
		)
	);
	if ( is_wp_error( $made ) ) {
		return (int) ( $made->get_error_data( 'term_exists' ) ?? 0 );
	}
	return (int) $made['term_id'];
}

/**
 * Turn source meta into local meta. Yoast's title, description and focus
 * keyword become Rank Math's (the new site's SEO plugin), with Yoast's
 * %%vars%% rewritten as Rank Math's %vars%.
 *
 * @param array $meta Key => list of values.
 * @return array Key => list of values.
 */
function iws_sync_map_meta( array $meta ) {
	$yoast = array(
		'_yoast_wpseo_title'                 => 'rank_math_title',
		'_yoast_wpseo_metadesc'              => 'rank_math_description',
		'_yoast_wpseo_focuskw'               => 'rank_math_focus_keyword',
		'_yoast_wpseo_canonical'             => 'rank_math_canonical_url',
		'_yoast_wpseo_opengraph-title'       => 'rank_math_facebook_title',
		'_yoast_wpseo_opengraph-description' => 'rank_math_facebook_description',
		'_yoast_wpseo_twitter-title'         => 'rank_math_twitter_title',
		'_yoast_wpseo_twitter-description'   => 'rank_math_twitter_description',
	);
	$out   = array();
	foreach ( $meta as $key => $values ) {
		if ( isset( $yoast[ $key ] ) ) {
			// Rank Math's own value, if the source has one, wins.
			if ( ! isset( $meta[ $yoast[ $key ] ] ) ) {
				$out[ $yoast[ $key ] ] = array_map(
					fn( $v ) => is_string( $v ) ? preg_replace( '/%%([a-z_]+)%%/', '%$1%', str_replace( '%%sitename%%', '%sitename%', $v ) ) : $v,
					(array) $values
				);
			}
			continue;
		}
		if ( '_yoast_wpseo_meta-robots-noindex' === $key ) {
			if ( '1' === (string) ( $values[0] ?? '' ) && ! isset( $meta['rank_math_robots'] ) ) {
				$out['rank_math_robots'] = array( array( 'noindex' ) );
			}
			continue;
		}
		if ( str_starts_with( $key, '_' ) ) {
			continue;
		}
		$out[ $key ] = (array) $values;
	}

	/**
	 * Filter the meta written to an imported post.
	 *
	 * @param array $out  Key => list of values.
	 * @param array $meta Source meta.
	 */
	return apply_filters( 'iws_sync_import_meta', $out, $meta );
}

/**
 * Copy one file from the source into this site's media library, once.
 *
 * @param string $url    File URL.
 * @param int    $parent_id Post to attach it to.
 * @param array  $info   alt, title, caption.
 * @return int Attachment ID, 0 on failure.
 */
function iws_sync_sideload( $url, $parent_id, array $info = array() ) {
	$url   = esc_url_raw( $url );
	$found = get_posts(
		array(
			'post_type'        => 'attachment',
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'meta_key'         => '_iws_sync_src_url', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off import lookups.
			'meta_value'       => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off import lookups.
			'suppress_filters' => true,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $url, 60 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$file = array(
		'name'     => wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ),
		'tmp_name' => $tmp,
	);
	$id   = media_handle_sideload( $file, $parent_id, empty( $info['title'] ) ? null : $info['title'] );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_iws_sync_src_url', $url );
	if ( ! empty( $info['alt'] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $info['alt'] ) );
	}
	if ( ! empty( $info['caption'] ) ) {
		wp_update_post(
			array(
				'ID'           => $id,
				'post_excerpt' => $info['caption'],
			)
		);
	}
	return (int) $id;
}

/**
 * Copy images the content loads from the source's uploads folder and point the
 * content at the copies. Resized variants (photo-300x200.jpg) all map to one
 * copy of the original. srcset/sizes are dropped from those images (WordPress
 * rebuilds them from the new attachment), and wp-image-N classes and image
 * block IDs are moved to the new attachment IDs.
 *
 * @param string $content Post content.
 * @param string $host    Source host.
 * @param int    $post_id Local post.
 * @return string
 */
function iws_sync_localize_images( $content, $host, $post_id ) {
	if ( '' === $host || false === stripos( $content, '/wp-content/uploads/' ) ) {
		return $content;
	}
	$host_re = preg_quote( preg_replace( '/^www\./i', '', $host ), '#' );
	$url_re  = '#(?:https?:)?//(?:www\.)?' . $host_re . '(?::\d+)?/wp-content/uploads/[^\s"\'()<>,]+?\.(?:jpe?g|png|gif|webp|avif)#i';

	// 1. Drop srcset/sizes on source images, remembering their old attachment IDs.
	$old_ids = array();
	$tags    = new WP_HTML_Tag_Processor( $content );
	while ( $tags->next_tag( 'img' ) ) {
		$src = (string) $tags->get_attribute( 'src' );
		if ( ! preg_match( $url_re, $src ) ) {
			continue;
		}
		$tags->remove_attribute( 'srcset' );
		$tags->remove_attribute( 'sizes' );
		if ( preg_match( '/\bwp-image-(\d+)\b/', (string) $tags->get_attribute( 'class' ), $m ) ) {
			$old_ids[ (int) $m[1] ] = iws_sync_original_url( $src );
		}
	}
	$content = $tags->get_updated_html();

	// 2. Copy every remaining source upload (img, links, backgrounds) once.
	preg_match_all( $url_re, $content, $matches );
	$new_urls = array();
	$new_ids  = array();
	foreach ( array_unique( $matches[0] ) as $found ) {
		$full     = str_starts_with( $found, '//' ) ? 'https:' . $found : $found;
		$original = iws_sync_original_url( $full );
		if ( ! isset( $new_ids[ $original ] ) ) {
			$id = iws_sync_sideload( $original, $post_id );
			if ( ! $id && $original !== $full ) {
				$id = iws_sync_sideload( $full, $post_id );
			}
			$new_ids[ $original ] = $id;
		}
		if ( $new_ids[ $original ] ) {
			$new_urls[ $found ] = wp_get_attachment_url( $new_ids[ $original ] );
		}
	}
	if ( $new_urls ) {
		uksort( $new_urls, fn( $a, $b ) => strlen( $b ) - strlen( $a ) );
		$content = strtr( $content, $new_urls );
	}

	// 3. Move attachment IDs in classes and image blocks.
	$id_map = array();
	foreach ( $old_ids as $old => $original ) {
		if ( ! empty( $new_ids[ $original ] ) ) {
			$id_map[ $old ] = $new_ids[ $original ];
		}
	}
	if ( $id_map ) {
		$content = preg_replace_callback(
			'/\bwp-image-(\d+)\b/',
			fn( $m ) => 'wp-image-' . ( $id_map[ (int) $m[1] ] ?? $m[1] ),
			$content
		);
		$content = preg_replace_callback(
			'/(<!-- wp:image \{[^}]*"id":)(\d+)/',
			fn( $m ) => $m[1] . ( $id_map[ (int) $m[2] ] ?? $m[2] ),
			$content
		);
	}
	return $content;
}

/**
 * The full-size URL behind a resized variant.
 *
 * @param string $url Image URL.
 * @return string
 */
function iws_sync_original_url( $url ) {
	return (string) preg_replace( '/-\d+x\d+(?=\.[a-z0-9]+$)/i', '', $url );
}

/**
 * The podcast player address in a post's custom fields: the src of an embed
 * iframe, or a bare player URL.
 *
 * @param array $meta Key => list of values.
 * @return string '' when none.
 */
function iws_sync_find_player( array $meta ) {
	$hosts = 'player\.captivate\.fm|[a-z0-9.-]*libsyn\.com|[a-z0-9.-]*buzzsprout\.com|open\.spotify\.com|embed\.podcasts\.apple\.com|[a-z0-9.-]*podbean\.com|player\.simplecast\.com|share\.transistor\.fm';
	foreach ( $meta as $key => $values ) {
		if ( 'iws_podcast_player' === $key ) {
			continue;
		}
		foreach ( (array) $values as $value ) {
			if ( ! is_string( $value ) ) {
				continue;
			}
			if ( preg_match( '#<iframe\b[^>]*\bsrc=["\']((?:https?:)?//(?:' . $hosts . ')/[^"\']+)#i', $value, $m )
				|| preg_match( '#^\s*(https?://(?:' . $hosts . ')/\S+)\s*$#i', $value, $m ) ) {
				return esc_url_raw( str_starts_with( $m[1], '//' ) ? 'https:' . $m[1] : $m[1], array( 'https' ) );
			}
		}
	}
	return '';
}
