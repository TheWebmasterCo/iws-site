<?php
/**
 * Pull side: requests to the live site's share routes.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * GET one of the source site's routes. Uses ?rest_route= so it works whatever
 * the source's permalink setting, and a cache-buster so a page cache in front
 * of the source never answers.
 *
 * @param string $route Route under iws-sync/v1, e.g. 'items'.
 * @param array  $query Query args.
 * @return array|WP_Error Decoded JSON.
 */
function iws_sync_remote( $route, array $query = array() ) {
	$settings = iws_sync_settings();
	$base     = untrailingslashit( (string) $settings['source_url'] );
	if ( '' === $base || '' === (string) $settings['source_key'] ) {
		return new WP_Error( 'iws_sync_setup', __( 'Add the live site address and its access key first.', 'iws-sync' ) );
	}

	$url = add_query_arg(
		array_merge(
			array(
				'rest_route' => '/iws-sync/v1/' . $route,
				'_'          => time(),
			),
			array_map( 'rawurlencode', array_map( 'strval', $query ) )
		),
		$base . '/'
	);

	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 90,
			'headers' => array(
				'X-IWS-Sync-Key' => $settings['source_key'],
				'Cache-Control'  => 'no-cache',
				'Accept'         => 'application/json',
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || ! is_array( $body ) ) {
		$message = is_array( $body ) && ! empty( $body['message'] ) ? $body['message'] : sprintf(
			/* translators: %d: HTTP status code */
			__( 'The live site answered with HTTP %d. Is IWS Content Sync installed and active there?', 'iws-sync' ),
			$code
		);
		return new WP_Error( 'iws_sync_remote', $message );
	}
	return $body;
}
