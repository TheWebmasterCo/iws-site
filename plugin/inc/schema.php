<?php
/**
 * Structured data (JSON-LD) from IWS blocks.
 *
 * Rank Math owns the site-wide graph (Organization, WebSite, WebPage, Article,
 * BreadcrumbList, Person). IWS blocks only add the entities they actually
 * represent, such as a VideoObject for a Lite Video, and add them into that
 * same graph so search engines and AI crawlers get one connected picture
 * instead of competing JSON-LD blocks.
 *
 * How it works:
 * - Each block that represents an entity has a handler in iws_blocks_schema_handlers().
 *   A handler gets the block's attributes and returns zero or more schema.org nodes.
 * - The page's blocks are read from the post content before <head> is printed,
 *   because Rank Math writes its JSON-LD in <head>, before blocks render.
 * - With Rank Math active, nodes join its graph through the rank_math/json_ld filter
 *   and point at its WebPage node (isPartOf). Without it, the plugin prints its own
 *   JSON-LD script with the same nodes.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block name => callable( array $attributes, WP_Post $post ): array[] of schema nodes.
 *
 * @return array<string, callable>
 */
function iws_blocks_schema_handlers() {
	$handlers = array(
		'iws/lite-video'       => 'iws_blocks_schema_lite_video',
		'iws/feature-split'    => 'iws_blocks_schema_feature_split',
		'iws/countdown-ticket' => 'iws_blocks_schema_countdown_ticket',
		'iws/upcoming-events'  => 'iws_blocks_schema_upcoming_events',
	);

	/**
	 * Filter the block → schema handler map, so later blocks (FAQ, Book Card,
	 * Episode Player…) or a site plugin can add their own.
	 *
	 * @param array<string, callable> $handlers Handlers keyed by block name.
	 */
	return apply_filters( 'iws_blocks_schema_handlers', $handlers );
}

/**
 * Whether Rank Math is handling the site's JSON-LD.
 *
 * @return bool
 */
function iws_blocks_schema_rank_math_active() {
	return defined( 'RANK_MATH_VERSION' );
}

/**
 * Walk blocks recursively (including synced patterns) and collect nodes.
 *
 * @param array[] $blocks  Parsed blocks.
 * @param WP_Post $post    The post being viewed.
 * @param array   $nodes   Collected nodes, keyed by @id to avoid duplicates.
 * @param int     $depth   Guard against runaway nesting of synced patterns.
 */
function iws_blocks_schema_walk( $blocks, $post, &$nodes, $depth = 0 ) {
	if ( $depth > 10 ) {
		return;
	}
	$handlers = iws_blocks_schema_handlers();

	foreach ( $blocks as $block ) {
		$name = $block['blockName'] ?? '';

		if ( isset( $handlers[ $name ] ) && is_callable( $handlers[ $name ] ) ) {
			foreach ( (array) call_user_func( $handlers[ $name ], $block['attrs'] ?? array(), $post ) as $node ) {
				if ( is_array( $node ) && ! empty( $node['@type'] ) ) {
					$key           = $node['@id'] ?? md5( wp_json_encode( $node ) );
					$nodes[ $key ] = $node;
				}
			}
		}

		// Synced patterns (core/block) keep their content in another post.
		if ( 'core/block' === $name && ! empty( $block['attrs']['ref'] ) ) {
			$synced = get_post( (int) $block['attrs']['ref'] );
			if ( $synced && 'publish' === $synced->post_status ) {
				iws_blocks_schema_walk( parse_blocks( $synced->post_content ), $post, $nodes, $depth + 1 );
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			iws_blocks_schema_walk( $block['innerBlocks'], $post, $nodes, $depth + 1 );
		}
	}
}

/**
 * Schema nodes for the current singular view, computed once per request.
 *
 * @return array[] List of schema.org nodes (no @context).
 */
function iws_blocks_schema_nodes() {
	static $nodes = null;
	if ( null !== $nodes ) {
		return $nodes;
	}
	$nodes = array();

	if ( ! is_singular() ) {
		return $nodes;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || ! has_blocks( $post->post_content ) ) {
		return $nodes;
	}

	$collected = array();
	iws_blocks_schema_walk( parse_blocks( $post->post_content ), $post, $collected );

	/**
	 * Filter the nodes IWS blocks add for this page.
	 *
	 * @param array[] $nodes Schema.org nodes.
	 * @param WP_Post $post  The post being viewed.
	 */
	$nodes = array_values( apply_filters( 'iws_blocks_schema_nodes', array_values( $collected ), $post ) );
	return $nodes;
}

/**
 * The @id Rank Math gives the current WebPage node.
 *
 * @return string
 */
function iws_blocks_schema_webpage_id() {
	return get_permalink( get_queried_object_id() ) . '#webpage';
}

/**
 * With Rank Math: add our nodes to its graph, linked to its WebPage.
 *
 * @param array $data Rank Math JSON-LD entities, keyed.
 * @return array
 */
function iws_blocks_schema_rank_math( $data ) {
	foreach ( iws_blocks_schema_nodes() as $i => $node ) {
		if ( empty( $node['isPartOf'] ) ) {
			$node['isPartOf'] = array( '@id' => iws_blocks_schema_webpage_id() );
		}
		$data[ 'iwsBlock' . $i ] = $node;
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'iws_blocks_schema_rank_math', 99 );

/**
 * Without Rank Math: print the nodes as one JSON-LD graph in <head>.
 */
function iws_blocks_schema_print() {
	if ( iws_blocks_schema_rank_math_active() ) {
		return;
	}
	$nodes = iws_blocks_schema_nodes();
	if ( ! $nodes ) {
		return;
	}
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => $nodes,
	);
	printf(
		"<script type=\"application/ld+json\" class=\"iws-schema\">%s</script>\n",
		wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'iws_blocks_schema_print', 30 );

/**
 * ISO 8601 date for schema from a stored Y-m-d value.
 *
 * @param string $date Date string.
 * @return string Empty when invalid.
 */
function iws_blocks_schema_date( $date ) {
	$time = strtotime( (string) $date );
	return $time ? wp_date( 'c', $time ) : '';
}

/**
 * ISO 8601 duration from an editor-friendly length ("3:20" or "1:02:45").
 *
 * @param string $length Length as m:ss or h:mm:ss.
 * @return string Empty when invalid.
 */
function iws_blocks_schema_duration( $length ) {
	if ( ! preg_match( '/^(?:(\d+):)?(\d{1,2}):(\d{2})$/', trim( (string) $length, " \n\r\t\v\0" ), $m ) ) {
		return '';
	}
	$out = 'PT';
	if ( '' !== $m[1] && (int) $m[1] > 0 ) {
		$out .= (int) $m[1] . 'H';
	}
	return $out . (int) $m[2] . 'M' . (int) $m[3] . 'S';
}

/**
 * Lite Video → VideoObject.
 *
 * Google needs name, thumbnailUrl and uploadDate; without an upload date no node
 * is emitted (the editor asks for one). Because the player loads only on click,
 * this node is the only way crawlers learn the page has a video.
 *
 * @param array   $attributes Block attributes.
 * @param WP_Post $post       The post being viewed.
 * @return array[]
 */
function iws_blocks_schema_lite_video( $attributes, $post ) {
	$video = iws_blocks_parse_video_url( $attributes['url'] ?? '' );
	$name  = trim( (string) ( $attributes['title'] ?? '' ), " \n\r\t\v\0" );
	$date  = iws_blocks_schema_date( $attributes['uploadDate'] ?? '' );
	if ( ! $video || '' === $name || '' === $date ) {
		return array();
	}

	$thumb = ! empty( $attributes['posterId'] )
		? wp_get_attachment_image_url( (int) $attributes['posterId'], 'full' )
		: iws_blocks_video_fallback_poster( $video );
	if ( ! $thumb ) {
		return array();
	}

	$node = array(
		'@type'        => 'VideoObject',
		'@id'          => get_permalink( $post ) . '#video-' . $video['provider'] . '-' . $video['id'],
		'name'         => $name,
		'description'  => ! empty( $attributes['description'] ) ? wp_strip_all_tags( $attributes['description'] ) : $name,
		'thumbnailUrl' => $thumb,
		'uploadDate'   => $date,
		'embedUrl'     => 'youtube' === $video['provider']
			? 'https://www.youtube.com/embed/' . $video['id']
			: 'https://player.vimeo.com/video/' . $video['id'],
	);

	$duration = iws_blocks_schema_duration( $attributes['duration'] ?? '' );
	if ( $duration ) {
		$node['duration'] = $duration;
	}

	return array( $node );
}

/**
 * The Organization node Rank Math defines, for "provider"/"organizer" links.
 *
 * @return array
 */
function iws_blocks_schema_organization_ref() {
	if ( iws_blocks_schema_rank_math_active() ) {
		return array( '@id' => home_url( '/#organization' ) );
	}
	return array(
		'@type' => 'Organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
}

/**
 * Feature Split → Course (when the editor opts in).
 *
 * Needs a name and description; price becomes an Offer ("Free" when 0).
 *
 * @param array   $attributes Block attributes.
 * @param WP_Post $post       The post being viewed.
 * @return array[]
 */
function iws_blocks_schema_feature_split( $attributes, $post ) {
	if ( 'Course' !== ( $attributes['schemaType'] ?? 'none' ) ) {
		return array();
	}
	$name        = wp_strip_all_tags( $attributes['schemaName'] ?? '' );
	$description = wp_strip_all_tags( $attributes['schemaDescription'] ?? '' );
	if ( '' === $name || '' === $description ) {
		return array();
	}

	$node = array(
		'@type'       => 'Course',
		'@id'         => get_permalink( $post ) . '#course-' . sanitize_title( $name ),
		'name'        => $name,
		'description' => $description,
		'provider'    => iws_blocks_schema_organization_ref(),
	);

	$price = preg_replace( '/[^0-9.]/', '', (string) ( $attributes['schemaPrice'] ?? '' ) );
	if ( '' !== $price ) {
		$node['offers'] = array(
			'@type'         => 'Offer',
			'price'         => (float) $price,
			'priceCurrency' => 'USD',
			'category'      => 0.0 === (float) $price ? 'Free' : 'Paid',
			'availability'  => 'https://schema.org/InStock',
		);
	}

	return array( $node );
}

/**
 * Countdown Ticket → Event (only when the editor marks it as an event).
 *
 * Needs a name, a start time (the deadline) and a location: an online link
 * (VirtualLocation) or a venue address (Place).
 *
 * @param array   $attributes Block attributes.
 * @param WP_Post $post       The post being viewed.
 * @return array[]
 */
function iws_blocks_schema_countdown_ticket( $attributes, $post ) {
	if ( 'event' !== ( $attributes['kind'] ?? 'deadline' ) ) {
		return array();
	}
	$name   = wp_strip_all_tags( $attributes['eventName'] ?? '' );
	$online = esc_url_raw( $attributes['eventOnlineUrl'] ?? '' );
	$place  = wp_strip_all_tags( $attributes['eventPlace'] ?? '' );
	if ( '' === $name || empty( $attributes['deadline'] ) || ( '' === $online && '' === $place ) ) {
		return array();
	}
	try {
		$start = new DateTimeImmutable( $attributes['deadline'], wp_timezone() );
	} catch ( Exception $e ) {
		return array();
	}

	$node = array(
		'@type'               => 'Event',
		'@id'                 => get_permalink( $post ) . '#event-' . sanitize_title( $name ),
		'name'                => $name,
		'startDate'           => $start->format( DATE_ATOM ),
		'eventStatus'         => 'https://schema.org/EventScheduled',
		'eventAttendanceMode' => $online ? 'https://schema.org/OnlineEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
		'location'            => $online
			? array(
				'@type' => 'VirtualLocation',
				'url'   => $online,
			)
			: array(
				'@type'   => 'Place',
				'name'    => $place,
				'address' => $place,
			),
		'organizer'           => iws_blocks_schema_organization_ref(),
	);
	if ( ! empty( $attributes['eventDescription'] ) ) {
		$node['description'] = wp_strip_all_tags( $attributes['eventDescription'] );
	}
	return array( $node );
}

/**
 * Upcoming Events → one Event per event the block shows. The block's attributes
 * decide which stored events are listed; an event without a place or an online
 * link has no location, so it gets no node.
 *
 * @param array   $attributes Block attributes.
 * @param WP_Post $post       Current post (unused).
 * @return array[]
 */
function iws_blocks_schema_upcoming_events( $attributes, $post ) {
	unset( $post );
	$line   = 'line' === ( $attributes['layout'] ?? 'cards' );
	$events = iws_blocks_events_upcoming(
		array(
			'count'   => $line ? 1 : (int) ( $attributes['count'] ?? 4 ),
			'program' => (string) ( $attributes['program'] ?? '' ),
			'members' => ! empty( $attributes['showMembers'] ),
		)
	);
	$nodes  = array();
	foreach ( $events as $event ) {
		if ( '' === $event['title'] || '' === $event['url'] || ( ! $event['online'] && '' === $event['place'] ) ) {
			continue;
		}
		$node = array(
			'@type'               => 'Event',
			'@id'                 => $event['url'] . '#event',
			'name'                => $event['title'],
			'url'                 => $event['url'],
			'startDate'           => iws_blocks_events_time( $event )->format( DATE_ATOM ),
			'eventStatus'         => 'https://schema.org/EventScheduled',
			'eventAttendanceMode' => $event['online'] ? 'https://schema.org/OnlineEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
			'location'            => $event['online']
				? array(
					'@type' => 'VirtualLocation',
					'url'   => $event['url'],
				)
				: array(
					'@type'   => 'Place',
					'name'    => $event['place'],
					'address' => $event['address'] ? $event['address'] : $event['place'],
				),
			'organizer'           => iws_blocks_schema_organization_ref(),
		);
		if ( $event['end'] ) {
			$node['endDate'] = iws_blocks_events_time( $event, true )->format( DATE_ATOM );
		}
		if ( $event['summary'] ) {
			$node['description'] = $event['summary'];
		}
		$nodes[] = $node;
	}
	return $nodes;
}
