<?php
/**
 * Google rating for the Review Badge block.
 *
 * Fetches the business rating and review count from the Google Places API (New)
 * once a day and stores the last good result in an option. Pages never call
 * Google directly: the block only reads the stored value, so a slow or failing
 * API can't slow a page down.
 *
 * Settings: Settings → IWS Reviews (API key + Place ID).
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

const IWS_BLOCKS_GOOGLE_SETTINGS = 'iws_blocks_google';
const IWS_BLOCKS_GOOGLE_RATING   = 'iws_blocks_google_rating';
const IWS_BLOCKS_GOOGLE_CRON     = 'iws_blocks_refresh_google_rating';

/**
 * Register the settings: credentials (private) and the cached rating (readable in the editor).
 */
function iws_blocks_google_register_settings() {
	register_setting(
		'iws_blocks_google',
		IWS_BLOCKS_GOOGLE_SETTINGS,
		array(
			'type'              => 'object',
			'default'           => array(
				'api_key'  => '',
				'place_id' => '',
			),
			'sanitize_callback' => 'iws_blocks_google_sanitize_settings',
			'show_in_rest'      => false,
		)
	);

	register_setting(
		'iws_blocks_google_cache',
		IWS_BLOCKS_GOOGLE_RATING,
		array(
			'type'         => 'object',
			'default'      => array(),
			'show_in_rest' => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'rating'  => array( 'type' => 'number' ),
						'count'   => array( 'type' => 'integer' ),
						'url'     => array( 'type' => 'string' ),
						'fetched' => array( 'type' => 'integer' ),
						'error'   => array( 'type' => 'string' ),
					),
				),
			),
		)
	);
}
add_action( 'init', 'iws_blocks_google_register_settings' );

/**
 * Sanitize the credentials form.
 *
 * @param mixed $value Submitted value.
 * @return array{api_key:string,place_id:string}
 */
function iws_blocks_google_sanitize_settings( $value ) {
	$value = is_array( $value ) ? $value : array();
	return array(
		'api_key'  => sanitize_text_field( $value['api_key'] ?? '' ),
		'place_id' => sanitize_text_field( $value['place_id'] ?? '' ),
	);
}

/**
 * The stored rating, or null when none has been fetched yet.
 *
 * @return array{rating:float,count:int,url:string,fetched:int,error:string}|null
 */
function iws_blocks_google_rating() {
	$data = get_option( IWS_BLOCKS_GOOGLE_RATING );
	if ( ! is_array( $data ) || empty( $data['rating'] ) ) {
		return null;
	}
	return $data;
}

/**
 * Fetch the rating from Google and store it. Keeps the last good value on failure.
 *
 * @return true|WP_Error
 */
function iws_blocks_google_refresh() {
	$settings = get_option( IWS_BLOCKS_GOOGLE_SETTINGS, array() );
	$api_key  = $settings['api_key'] ?? '';
	$place_id = $settings['place_id'] ?? '';

	if ( '' === $api_key || '' === $place_id ) {
		return new WP_Error( 'iws_google_missing', __( 'Add an API key and Place ID first.', 'iws-blocks' ) );
	}

	$response = wp_remote_get(
		'https://places.googleapis.com/v1/places/' . rawurlencode( $place_id ),
		array(
			'timeout' => 10,
			'headers' => array(
				'X-Goog-Api-Key'   => $api_key,
				'X-Goog-FieldMask' => 'rating,userRatingCount,googleMapsUri',
			),
		)
	);

	$stored = get_option( IWS_BLOCKS_GOOGLE_RATING, array() );
	$stored = is_array( $stored ) ? $stored : array();

	if ( is_wp_error( $response ) ) {
		$stored['error'] = $response->get_error_message();
		update_option( IWS_BLOCKS_GOOGLE_RATING, $stored, false );
		return $response;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	$code = wp_remote_retrieve_response_code( $response );

	if ( 200 !== $code || empty( $body['rating'] ) ) {
		$message = $body['error']['message'] ?? sprintf(
			/* translators: %d: HTTP status code. */
			__( 'Google returned HTTP %d.', 'iws-blocks' ),
			$code
		);
		$stored['error'] = sanitize_text_field( $message );
		update_option( IWS_BLOCKS_GOOGLE_RATING, $stored, false );
		return new WP_Error( 'iws_google_failed', $stored['error'] );
	}

	update_option(
		IWS_BLOCKS_GOOGLE_RATING,
		array(
			'rating'  => round( (float) $body['rating'], 1 ),
			'count'   => (int) ( $body['userRatingCount'] ?? 0 ),
			'url'     => esc_url_raw( $body['googleMapsUri'] ?? '' ),
			'fetched' => time(),
			'error'   => '',
		),
		false
	);

	return true;
}

/**
 * Daily refresh via WP-Cron.
 */
function iws_blocks_google_schedule() {
	if ( ! wp_next_scheduled( IWS_BLOCKS_GOOGLE_CRON ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', IWS_BLOCKS_GOOGLE_CRON );
	}
}
add_action( 'init', 'iws_blocks_google_schedule' );
add_action( IWS_BLOCKS_GOOGLE_CRON, 'iws_blocks_google_refresh' );

/**
 * Refresh right away when credentials are saved.
 */
function iws_blocks_google_refresh_on_save() {
	iws_blocks_google_refresh();
}
add_action( 'update_option_' . IWS_BLOCKS_GOOGLE_SETTINGS, 'iws_blocks_google_refresh_on_save' );
add_action( 'add_option_' . IWS_BLOCKS_GOOGLE_SETTINGS, 'iws_blocks_google_refresh_on_save' );

/**
 * Settings → IWS Reviews.
 */
function iws_blocks_google_menu() {
	add_options_page(
		__( 'IWS Reviews', 'iws-blocks' ),
		__( 'IWS Reviews', 'iws-blocks' ),
		'manage_options',
		'iws-reviews',
		'iws_blocks_google_page'
	);
}
add_action( 'admin_menu', 'iws_blocks_google_menu' );

/**
 * Handle the "Refresh now" button.
 */
function iws_blocks_google_handle_refresh() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'iws-blocks' ) );
	}
	check_admin_referer( 'iws_google_refresh' );
	$result = iws_blocks_google_refresh();
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'      => 'iws-reviews',
				'refreshed' => is_wp_error( $result ) ? '0' : '1',
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_iws_google_refresh', 'iws_blocks_google_handle_refresh' );

/**
 * Settings page markup.
 */
function iws_blocks_google_page() {
	$settings = get_option( IWS_BLOCKS_GOOGLE_SETTINGS, array() );
	$data     = get_option( IWS_BLOCKS_GOOGLE_RATING, array() );
	$name     = IWS_BLOCKS_GOOGLE_SETTINGS;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IWS Reviews', 'iws-blocks' ); ?></h1>
		<p><?php esc_html_e( 'The Review Badge block shows the Google rating and review count. It refreshes once a day; pages only read the stored value, so Google never slows them down.', 'iws-blocks' ); ?></p>

		<h2><?php esc_html_e( 'Current value', 'iws-blocks' ); ?></h2>
		<?php if ( ! empty( $data['rating'] ) ) : ?>
			<p>
				<strong><?php echo esc_html( number_format_i18n( (float) $data['rating'], 1 ) ); ?> ★</strong>
				<?php
				/* translators: 1: number of reviews, 2: human time difference. */
				echo esc_html( sprintf( __( 'from %1$s Google reviews · updated %2$s ago', 'iws-blocks' ), number_format_i18n( (int) $data['count'] ), human_time_diff( (int) $data['fetched'] ) ) );
				?>
			</p>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing fetched yet. Blocks show their manual fallback values until then.', 'iws-blocks' ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $data['error'] ) ) : ?>
			<div class="notice notice-warning inline"><p>
				<?php
				/* translators: %s: error message from Google. */
				echo esc_html( sprintf( __( 'Last refresh failed: %s. The previous value is still shown.', 'iws-blocks' ), $data['error'] ) );
				?>
			</p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="iws_google_refresh">
			<?php wp_nonce_field( 'iws_google_refresh' ); ?>
			<?php submit_button( __( 'Refresh now', 'iws-blocks' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Google connection', 'iws-blocks' ); ?></h2>
		<form method="post" action="options.php">
			<?php settings_fields( 'iws_blocks_google' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="iws-api-key"><?php esc_html_e( 'Places API key', 'iws-blocks' ); ?></label></th>
					<td>
						<input id="iws-api-key" class="regular-text" type="password" autocomplete="off" name="<?php echo esc_attr( $name ); ?>[api_key]" value="<?php echo esc_attr( $settings['api_key'] ?? '' ); ?>">
						<p class="description"><?php esc_html_e( 'Google Cloud key with "Places API (New)" enabled. Restrict it to that API.', 'iws-blocks' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="iws-place-id"><?php esc_html_e( 'Place ID', 'iws-blocks' ); ?></label></th>
					<td>
						<input id="iws-place-id" class="regular-text" type="text" name="<?php echo esc_attr( $name ); ?>[place_id]" value="<?php echo esc_attr( $settings['place_id'] ?? '' ); ?>">
						<p class="description">
							<?php esc_html_e( 'Find it with Google\'s Place ID Finder:', 'iws-blocks' ); ?>
							<a href="https://developers.google.com/maps/documentation/places/web-service/place-id" target="_blank" rel="noopener">developers.google.com</a>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save and refresh', 'iws-blocks' ) ); ?>
		</form>
	</div>
	<?php
}
