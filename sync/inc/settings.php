<?php
/**
 * Settings, shared by both sides.
 *
 * One option holds everything. On the live site only the "share" half is used
 * (export_key); on the new site only the "pull" half.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

const IWS_SYNC_OPTION = 'iws_sync_settings';
const IWS_SYNC_STATE  = 'iws_sync_state';
const IWS_SYNC_CRON   = 'iws_sync_cron';
const IWS_SYNC_META   = '_iws_sync_src';

/**
 * Defaults. The type map is "type on the live site" => "type here".
 *
 * @return array
 */
function iws_sync_defaults() {
	return array(
		'export_key'   => '',
		'source_url'   => 'https://integratedwealthsystems.com',
		'source_key'   => '',
		'type_map'     => array(
			'post'     => 'post',
			'podcasts' => 'podcast',
		),
		'tax_map'      => array(),
		'content_mode' => 'raw',
		'clean_markup' => true,
		'copy_images'  => true,
		'keep_local'   => true,
		'schedule'     => '',
	);
}

/**
 * Current settings, merged over the defaults.
 *
 * @return array
 */
function iws_sync_settings() {
	$saved = get_option( IWS_SYNC_OPTION, array() );
	return array_merge( iws_sync_defaults(), is_array( $saved ) ? $saved : array() );
}

/**
 * Save settings (merged with what is already stored).
 *
 * @param array $changes Keys to change.
 */
function iws_sync_update_settings( array $changes ) {
	$settings = array_merge( iws_sync_settings(), $changes );
	update_option( IWS_SYNC_OPTION, $settings, false );
	iws_sync_schedule( $settings['schedule'] );
}

/**
 * Parse "a = b" lines (one per line) into a map.
 *
 * @param string $text Lines.
 * @return array<string,string>
 */
function iws_sync_parse_map( $text ) {
	$map = array();
	foreach ( preg_split( '/[\r\n,]+/', (string) $text ) as $line ) {
		$parts = array_map( 'trim', explode( '=', $line, 2 ) );
		if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
			$map[ sanitize_key( $parts[0] ) ] = sanitize_key( $parts[1] );
		}
	}
	return $map;
}

/**
 * Turn a map back into "a = b" lines for the form.
 *
 * @param array $map Map.
 * @return string
 */
function iws_sync_format_map( array $map ) {
	$lines = array();
	foreach ( $map as $from => $to ) {
		$lines[] = $from . ' = ' . $to;
	}
	return implode( "\n", $lines );
}

/**
 * Keep the automatic pull scheduled as chosen ('' turns it off).
 *
 * @param string $recurrence hourly, twicedaily, daily or ''.
 */
function iws_sync_schedule( $recurrence ) {
	$next    = wp_get_scheduled_event( IWS_SYNC_CRON );
	$current = $next ? $next->schedule : '';
	if ( $current === $recurrence ) {
		return;
	}
	wp_clear_scheduled_hook( IWS_SYNC_CRON );
	if ( in_array( $recurrence, array( 'hourly', 'twicedaily', 'daily' ), true ) ) {
		wp_schedule_event( time() + 60, $recurrence, IWS_SYNC_CRON );
	}
}

/**
 * Sync state: per source type, the newest modified time already pulled, and the
 * last run's summary.
 *
 * @return array
 */
function iws_sync_state() {
	$state = get_option( IWS_SYNC_STATE, array() );
	return is_array( $state ) ? $state : array();
}

/**
 * Save sync state.
 *
 * @param array $state State.
 */
function iws_sync_save_state( array $state ) {
	update_option( IWS_SYNC_STATE, $state, false );
}
