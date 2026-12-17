<?php
/**
 * Upcoming events for the Upcoming Events block (and the "Next live" dates on
 * program cards and in the menu).
 *
 * Source, in order:
 * 1. The Events Calendar on this site, when it is installed here.
 * 2. Otherwise a remote The Events Calendar REST feed (Settings → IWS Events),
 *    by default the current live site's calendar.
 *
 * Remote events are fetched every hour by WP-Cron and the last good copy is
 * kept in an option, so pages never wait on the other site and a failed fetch
 * leaves the list as it was. Titles are tidied (the live calendar has "Fash
 * Cash"), matched to a program, and members-only events are marked so public
 * lists can leave them out.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

const IWS_BLOCKS_EVENTS_SETTINGS = 'iws_blocks_events';
const IWS_BLOCKS_EVENTS_CACHE    = 'iws_blocks_events_cache';
const IWS_BLOCKS_EVENTS_CRON     = 'iws_blocks_refresh_events';
const IWS_BLOCKS_EVENTS_FEED     = 'https://integratedwealthsystems.com/wp-json/tribe/events/v1/events';

/**
 * Register the feed setting.
 */
function iws_blocks_events_register_settings() {
	register_setting(
		'iws_blocks_events',
		IWS_BLOCKS_EVENTS_SETTINGS,
		array(
			'type'              => 'object',
			'default'           => array( 'feed_url' => IWS_BLOCKS_EVENTS_FEED ),
			'sanitize_callback' => 'iws_blocks_events_sanitize_settings',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'iws_blocks_events_register_settings' );

/**
 * Sanitize the settings form.
 *
 * @param mixed $value Submitted value.
 * @return array{feed_url:string}
 */
function iws_blocks_events_sanitize_settings( $value ) {
	$value = is_array( $value ) ? $value : array();
	return array( 'feed_url' => esc_url_raw( trim( (string) ( $value['feed_url'] ?? '' ) ) ) );
}

/**
 * The feed URL ('' turns the remote feed off).
 *
 * @return string
 */
function iws_blocks_events_feed_url() {
	$settings = get_option( IWS_BLOCKS_EVENTS_SETTINGS, array( 'feed_url' => IWS_BLOCKS_EVENTS_FEED ) );
	return (string) ( $settings['feed_url'] ?? IWS_BLOCKS_EVENTS_FEED );
}

/**
 * Whether The Events Calendar runs on this site.
 *
 * @return bool
 */
function iws_blocks_events_local() {
	return function_exists( 'tribe_get_events' );
}

/**
 * Tidy an event title: decode entities, drop tags, fix known typos.
 *
 * @param string $title Raw title.
 * @return string
 */
function iws_blocks_events_clean_title( $title ) {
	$title = trim( html_entity_decode( wp_strip_all_tags( (string) $title ), ENT_QUOTES, 'UTF-8' ) );
	$fixes = array(
		'/\bFash\s+Cash\b/i' => 'Fast Cash',
	);
	/**
	 * Filter the title fixes applied to calendar events (regex => replacement).
	 *
	 * @param array<string,string> $fixes Replacements.
	 */
	$fixes = apply_filters( 'iws_blocks_events_title_fixes', $fixes );
	return (string) preg_replace( array_keys( $fixes ), array_values( $fixes ), $title );
}

/**
 * An event's time zone as a zone name. The live calendar sends a fixed offset
 * ("UTC-8") rather than a name, which would print as "GMT-0800"; US offsets map
 * to their zone, so times read "4 PM PT".
 *
 * @param string $tz Zone from the feed: a name like America/Los_Angeles, or UTC±N.
 * @return string Zone name, or '' to use the site's.
 */
function iws_blocks_events_zone( $tz ) {
	$tz = trim( $tz );
	if ( in_array( $tz, timezone_identifiers_list(), true ) ) {
		return $tz;
	}
	/**
	 * Filter the zone used for a fixed UTC offset from the calendar feed.
	 *
	 * @param array<string,string> $zones Offset in hours => zone name.
	 */
	$zones = apply_filters(
		'iws_blocks_events_offset_zones',
		array(
			'-10' => 'Pacific/Honolulu',
			'-9'  => 'America/Anchorage',
			'-8'  => 'America/Los_Angeles',
			'-7'  => 'America/Denver',
			'-6'  => 'America/Chicago',
			'-5'  => 'America/New_York',
		)
	);
	if ( preg_match( '/^UTC([+-]\d{1,2})(?::?00)?$/i', $tz, $m ) ) {
		$hours = (string) (int) $m[1];
		return $zones[ $hours ] ?? '';
	}
	return '';
}

/**
 * Turn one event from The Events Calendar (REST shape) into the stored shape.
 *
 * @param array $raw Event from the TEC v1 REST API.
 * @return array|null Null when the event can't be used.
 */
function iws_blocks_events_normalize( $raw ) {
	if ( ! is_array( $raw ) || empty( $raw['title'] ) || empty( $raw['utc_start_date'] ) ) {
		return null;
	}
	$utc   = new DateTimeZone( 'UTC' );
	$start = date_create_immutable( (string) $raw['utc_start_date'], $utc );
	$end   = ! empty( $raw['utc_end_date'] ) ? date_create_immutable( (string) $raw['utc_end_date'], $utc ) : false;
	if ( ! $start ) {
		return null;
	}

	$title   = iws_blocks_events_clean_title( $raw['title'] );
	$text    = $title . ' ' . wp_strip_all_tags( (string) ( $raw['description'] ?? '' ) ) . ' ' . wp_strip_all_tags( (string) ( $raw['excerpt'] ?? '' ) );
	$program = iws_blocks_program_for_title( $title );
	$info    = $program ? iws_blocks_program_mark( $program ) : null;
	$venue   = is_array( $raw['venue'] ?? null ) ? $raw['venue'] : array();
	$place   = trim( (string) ( $venue['venue'] ?? '' ) );
	$address = trim( implode( ', ', array_filter( array( $venue['address'] ?? '', $venue['city'] ?? '', $venue['state'] ?? $venue['province'] ?? '', $venue['country'] ?? '' ) ) ) );
	$online  = (bool) preg_match( '/\b(zoom|virtual|online|webinar|livestream)\b/i', $text );
	$tz      = iws_blocks_events_zone( (string) ( $raw['timezone'] ?? '' ) );

	return array(
		'id'      => (int) ( $raw['id'] ?? 0 ),
		'title'   => $title,
		'url'     => esc_url_raw( (string) ( $raw['url'] ?? '' ) ),
		'start'   => $start->getTimestamp(),
		'end'     => $end ? $end->getTimestamp() : 0,
		'allDay'  => ! empty( $raw['all_day'] ),
		'tz'      => $tz,
		'program' => $program,
		'members' => ( $info && ! empty( $info['members'] ) ) || (bool) preg_match( '/\bmembers?[\s-]+only\b/i', $text ),
		'online'  => $online && '' === $place,
		'place'   => $place,
		'address' => $address,
		'summary' => wp_trim_words( wp_strip_all_tags( (string) ( $raw['excerpt'] ?? '' ) ), 30, '…' ),
	);
}

/**
 * Store a list of raw TEC events as the cached list.
 *
 * @param array[] $raw_events Events in the TEC REST shape.
 * @param string  $source     Where they came from (shown in Settings).
 * @return int Number of events stored.
 */
function iws_blocks_events_store( $raw_events, $source ) {
	$events = array();
	foreach ( (array) $raw_events as $raw ) {
		$event = iws_blocks_events_normalize( $raw );
		if ( $event ) {
			$events[] = $event;
		}
	}
	usort(
		$events,
		static function ( $a, $b ) {
			return $a['start'] <=> $b['start'];
		}
	);
	update_option(
		IWS_BLOCKS_EVENTS_CACHE,
		array(
			'events'  => $events,
			'fetched' => time(),
			'source'  => $source,
			'error'   => '',
		),
		false
	);
	return count( $events );
}

/**
 * Fetch upcoming events from the feed and store them. Keeps the last good list on failure.
 *
 * @return int|WP_Error Number of events stored.
 */
function iws_blocks_events_refresh() {
	if ( iws_blocks_events_local() ) {
		return 0; // Read live from this site's calendar instead.
	}
	$feed = iws_blocks_events_feed_url();
	if ( '' === $feed ) {
		return new WP_Error( 'iws_events_no_feed', __( 'No events feed is set.', 'iws-blocks' ) );
	}

	$raw  = array();
	$next = add_query_arg(
		array(
			'start_date' => 'now',
			'per_page'   => 50,
		),
		$feed
	);
	// At most 3 pages (150 events) is far more than any list shows.
	for ( $page = 0; $next && $page < 3; $page++ ) {
		$response = wp_safe_remote_get(
			$next,
			array(
				'timeout' => 15,
				'headers' => array( 'Accept' => 'application/json' ),
			)
		);
		$code     = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
		$body     = is_wp_error( $response ) ? null : json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 200 !== $code || ! is_array( $body ) || ! isset( $body['events'] ) ) {
			$error = is_wp_error( $response )
				? $response->get_error_message()
				/* translators: %d: HTTP status code. */
				: sprintf( __( 'The feed answered with status %d.', 'iws-blocks' ), $code );
			$stored          = get_option( IWS_BLOCKS_EVENTS_CACHE, array() );
			$stored          = is_array( $stored ) ? $stored : array();
			$stored['error'] = $error;
			update_option( IWS_BLOCKS_EVENTS_CACHE, $stored, false );
			return new WP_Error( 'iws_events_fetch', $error );
		}
		$raw  = array_merge( $raw, (array) $body['events'] );
		$next = ! empty( $body['next_rest_url'] ) ? esc_url_raw( $body['next_rest_url'] ) : '';
	}

	return iws_blocks_events_store( $raw, $feed );
}
add_action( IWS_BLOCKS_EVENTS_CRON, 'iws_blocks_events_refresh' );

/**
 * Refresh every hour.
 */
function iws_blocks_events_schedule() {
	if ( ! wp_next_scheduled( IWS_BLOCKS_EVENTS_CRON ) ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'hourly', IWS_BLOCKS_EVENTS_CRON );
	}
}
add_action( 'init', 'iws_blocks_events_schedule' );

/**
 * Events from The Events Calendar on this site, in the stored shape.
 *
 * @return array[]
 */
function iws_blocks_events_from_local() {
	static $events = null;
	if ( null !== $events ) {
		return $events;
	}
	$events = array();
	$posts  = tribe_get_events(
		array(
			'start_date'     => 'now',
			'posts_per_page' => 50,
		)
	);
	foreach ( (array) $posts as $post ) {
		$venue_id = function_exists( 'tribe_get_venue_id' ) ? tribe_get_venue_id( $post->ID ) : 0;
		$event    = iws_blocks_events_normalize(
			array(
				'id'             => $post->ID,
				'title'          => get_the_title( $post ),
				'url'            => get_permalink( $post ),
				'description'    => $post->post_content,
				'excerpt'        => $post->post_excerpt,
				'utc_start_date' => get_post_meta( $post->ID, '_EventStartDateUTC', true ),
				'utc_end_date'   => get_post_meta( $post->ID, '_EventEndDateUTC', true ),
				'timezone'       => get_post_meta( $post->ID, '_EventTimezone', true ),
				'all_day'        => function_exists( 'tribe_event_is_all_day' ) && tribe_event_is_all_day( $post->ID ),
				'venue'          => $venue_id ? array(
					'venue'   => get_the_title( $venue_id ),
					'address' => get_post_meta( $venue_id, '_VenueAddress', true ),
					'city'    => get_post_meta( $venue_id, '_VenueCity', true ),
					'state'   => get_post_meta( $venue_id, '_VenueState', true ),
				) : array(),
			)
		);
		if ( $event ) {
			$events[] = $event;
		}
	}
	return $events;
}

/**
 * Upcoming events, soonest first.
 *
 * @param array $args {
 *     Optional. Which events to return.
 *
 *     @type int    $count   Most events to return. Default 4.
 *     @type string $program Only this program's events. Default all.
 *     @type bool   $members Include members-only events. Default false.
 * }
 * @return array[]
 */
function iws_blocks_events_upcoming( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'count'   => 4,
			'program' => '',
			'members' => false,
		)
	);

	if ( iws_blocks_events_local() ) {
		$events = iws_blocks_events_from_local();
	} else {
		$cache  = get_option( IWS_BLOCKS_EVENTS_CACHE, array() );
		$events = is_array( $cache['events'] ?? null ) ? $cache['events'] : array();
	}

	$now = time();
	$out = array();
	foreach ( $events as $event ) {
		$ends = $event['end'] ? $event['end'] : $event['start'] + HOUR_IN_SECONDS;
		if ( $ends < $now ) {
			continue;
		}
		if ( $args['program'] && $args['program'] !== $event['program'] ) {
			continue;
		}
		if ( ! $args['members'] && $event['members'] ) {
			continue;
		}
		$out[] = $event;
		if ( count( $out ) >= max( 1, (int) $args['count'] ) ) {
			break;
		}
	}
	return $out;
}

/**
 * An event's start (or end) as a DateTime in its own time zone, or the site's.
 *
 * @param array $event Stored event.
 * @param bool  $end   Use the end time.
 * @return DateTimeImmutable
 */
function iws_blocks_events_time( $event, $end = false ) {
	$zone = $event['tz'] ? new DateTimeZone( $event['tz'] ) : wp_timezone();
	$ts   = $end && $event['end'] ? $event['end'] : $event['start'];
	return ( new DateTimeImmutable( '@' . $ts ) )->setTimezone( $zone );
}

/**
 * "4 PM PT" / "4:30–6 PM PT" for an event, or '' when all day.
 *
 * @param array $event Stored event.
 * @return string
 */
function iws_blocks_events_time_label( $event ) {
	if ( $event['allDay'] ) {
		return '';
	}
	$start = iws_blocks_events_time( $event );
	$end   = $event['end'] ? iws_blocks_events_time( $event, true ) : null;
	$fmt   = static function ( DateTimeImmutable $t, $meridiem = true ) {
		$out = '00' === $t->format( 'i' ) ? $t->format( 'g' ) : $t->format( 'g:i' );
		return $meridiem ? $out . ' ' . $t->format( 'A' ) : $out;
	};
	$zone  = preg_replace( '/^([A-Z])[SD]T$/', '$1T', $start->format( 'T' ) ); // PST/PDT → PT.
	if ( ! $end || $end <= $start ) {
		return $fmt( $start ) . ' ' . $zone;
	}
	$same = $start->format( 'A' ) === $end->format( 'A' );
	return $fmt( $start, ! $same ) . '–' . $fmt( $end ) . ' ' . $zone;
}

/**
 * Settings → IWS Events.
 */
function iws_blocks_events_menu() {
	add_options_page(
		__( 'IWS Events', 'iws-blocks' ),
		__( 'IWS Events', 'iws-blocks' ),
		'manage_options',
		'iws-events',
		'iws_blocks_events_page'
	);
}
add_action( 'admin_menu', 'iws_blocks_events_menu' );

/**
 * "Refresh now" button handler.
 */
function iws_blocks_events_refresh_now() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'iws-blocks' ) );
	}
	check_admin_referer( 'iws_events_refresh' );
	$result = iws_blocks_events_refresh();
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'        => 'iws-events',
				'iws-refresh' => is_wp_error( $result ) ? 'error' : 'ok',
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_iws_events_refresh', 'iws_blocks_events_refresh_now' );

/**
 * Settings page markup.
 */
function iws_blocks_events_page() {
	$cache = get_option( IWS_BLOCKS_EVENTS_CACHE, array() );
	$name  = IWS_BLOCKS_EVENTS_SETTINGS;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IWS Events', 'iws-blocks' ); ?></h1>
		<?php if ( iws_blocks_events_local() ) : ?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'The Events Calendar is installed on this site, so the Upcoming Events block reads it directly and the feed below is not used.', 'iws-blocks' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'The Upcoming Events block lists events from a The Events Calendar feed, refreshed every hour. If a refresh fails, the last good list stays up. Members-only events (The Big Table, or "members only" in the title or description) never show in public lists.', 'iws-blocks' ); ?></p>
		<?php if ( ! empty( $cache['fetched'] ) ) : ?>
			<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: number of events, 2: human time difference. */
						__( '%1$d upcoming events stored, last refreshed %2$s ago.', 'iws-blocks' ),
						count( (array) ( $cache['events'] ?? array() ) ),
						human_time_diff( (int) $cache['fetched'] )
					)
				);
				?>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $cache['error'] ) ) : ?>
			<div class="notice notice-warning inline"><p>
				<?php
				/* translators: %s: error message. */
				echo esc_html( sprintf( __( 'Last refresh failed: %s', 'iws-blocks' ), $cache['error'] ) );
				?>
			</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'iws_blocks_events' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="iws-events-feed"><?php esc_html_e( 'Events feed', 'iws-blocks' ); ?></label></th>
					<td>
						<input id="iws-events-feed" class="large-text code" type="url" name="<?php echo esc_attr( $name ); ?>[feed_url]" value="<?php echo esc_attr( iws_blocks_events_feed_url() ); ?>">
						<p class="description"><?php esc_html_e( 'The Events Calendar REST address, ending in /wp-json/tribe/events/v1/events. Empty turns the feed off.', 'iws-blocks' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="iws_events_refresh">
			<?php wp_nonce_field( 'iws_events_refresh' ); ?>
			<?php submit_button( __( 'Refresh now', 'iws-blocks' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}
