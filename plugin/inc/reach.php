<?php
/**
 * Reach numbers: one settings screen (Settings → IWS Reach) for the audience
 * figures the Reach Stats block shows, plus a quarterly email reminder to
 * refresh them. Entered by hand on purpose: no per-platform API apps.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

const IWS_BLOCKS_REACH        = 'iws_blocks_reach';
const IWS_BLOCKS_REACH_CRON   = 'iws_blocks_reach_reminder';
const IWS_BLOCKS_REACH_STALE  = 90; // Days before a reminder goes out.
const IWS_BLOCKS_REACH_REPEAT = 30; // Days between reminders while still stale.

/**
 * The fixed list of figures, in display order, with their default labels.
 *
 * @return array<string, array{name:string,label:string}>
 */
function iws_blocks_reach_channels() {
	return array(
		'email'     => array(
			'name'  => __( 'Email', 'iws-blocks' ),
			'label' => __( 'Subscribers', 'iws-blocks' ),
		),
		'facebook'  => array(
			'name'  => __( 'Facebook', 'iws-blocks' ),
			'label' => __( 'Followers', 'iws-blocks' ),
		),
		'instagram' => array(
			'name'  => __( 'Instagram', 'iws-blocks' ),
			'label' => __( 'Followers', 'iws-blocks' ),
		),
		'tiktok'    => array(
			'name'  => __( 'TikTok', 'iws-blocks' ),
			'label' => __( 'Followers', 'iws-blocks' ),
		),
		'x'         => array(
			'name'  => __( 'X', 'iws-blocks' ),
			'label' => __( 'Followers', 'iws-blocks' ),
		),
		'bigtable'  => array(
			'name'  => __( 'The Big Table', 'iws-blocks' ),
			'label' => __( 'Big Table members', 'iws-blocks' ),
		),
	);
}

/**
 * Stored figures merged over the defaults.
 *
 * @return array{items: array<string, array{value:int,label:string}>, updated:int, notify:string, reminded:int}
 */
function iws_blocks_reach_data() {
	$stored = get_option( IWS_BLOCKS_REACH, array() );
	$items  = array();
	foreach ( iws_blocks_reach_channels() as $key => $channel ) {
		$items[ $key ] = array(
			'value' => (int) ( $stored['items'][ $key ]['value'] ?? 0 ),
			'label' => (string) ( $stored['items'][ $key ]['label'] ?? '' ) ? $stored['items'][ $key ]['label'] : $channel['label'],
		);
	}
	return array(
		'items'    => $items,
		'updated'  => (int) ( $stored['updated'] ?? 0 ),
		'notify'   => (string) ( $stored['notify'] ?? '' ),
		'reminded' => (int) ( $stored['reminded'] ?? 0 ),
	);
}

/**
 * Register the option.
 */
function iws_blocks_reach_register_settings() {
	register_setting(
		'iws_blocks_reach',
		IWS_BLOCKS_REACH,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'iws_blocks_reach_sanitize',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'iws_blocks_reach_register_settings' );

/**
 * Clean the submitted form and stamp the update time.
 *
 * @param mixed $value Submitted value.
 * @return array
 */
function iws_blocks_reach_sanitize( $value ) {
	$value = is_array( $value ) ? $value : array();
	$clean = array(
		'items'    => array(),
		'updated'  => time(),
		'notify'   => sanitize_email( $value['notify'] ?? '' ),
		'reminded' => 0,
	);
	foreach ( array_keys( iws_blocks_reach_channels() ) as $key ) {
		$raw                    = preg_replace( '/[^0-9]/', '', (string) ( $value['items'][ $key ]['value'] ?? '' ) );
		$clean['items'][ $key ] = array(
			'value' => (int) $raw,
			'label' => sanitize_text_field( $value['items'][ $key ]['label'] ?? '' ),
		);
	}
	return $clean;
}

/**
 * Settings → IWS Reach.
 */
function iws_blocks_reach_menu() {
	add_options_page(
		__( 'IWS Reach', 'iws-blocks' ),
		__( 'IWS Reach', 'iws-blocks' ),
		'manage_options',
		'iws-reach',
		'iws_blocks_reach_page'
	);
}
add_action( 'admin_menu', 'iws_blocks_reach_menu' );

/**
 * Settings page markup.
 */
function iws_blocks_reach_page() {
	$data = iws_blocks_reach_data();
	$name = IWS_BLOCKS_REACH;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IWS Reach', 'iws-blocks' ); ?></h1>
		<p><?php esc_html_e( 'The audience figures shown by the Reach Stats block. Enter whole numbers; the site adds the "+" and the commas. Leave a figure at 0 to hide it. Rounding down (for example 931,000 rather than 931,482) keeps a figure true for longer.', 'iws-blocks' ); ?></p>
		<?php if ( $data['updated'] ) : ?>
			<p>
				<?php
				/* translators: %s: human time difference. */
				echo esc_html( sprintf( __( 'Last updated %s ago.', 'iws-blocks' ), human_time_diff( $data['updated'] ) ) );
				?>
			</p>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'iws_blocks_reach' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( iws_blocks_reach_channels() as $key => $channel ) : ?>
					<tr>
						<th scope="row"><label for="iws-reach-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $channel['name'] ); ?></label></th>
						<td>
							<input id="iws-reach-<?php echo esc_attr( $key ); ?>" class="regular-text" type="text" inputmode="numeric" name="<?php echo esc_attr( $name ); ?>[items][<?php echo esc_attr( $key ); ?>][value]" value="<?php echo esc_attr( $data['items'][ $key ]['value'] ? (string) $data['items'][ $key ]['value'] : '' ); ?>">
							<label class="screen-reader-text" for="iws-reach-<?php echo esc_attr( $key ); ?>-label">
								<?php
								/* translators: %s: channel name. */
								echo esc_html( sprintf( __( 'Label under the %s figure', 'iws-blocks' ), $channel['name'] ) );
								?>
							</label>
							<input id="iws-reach-<?php echo esc_attr( $key ); ?>-label" type="text" name="<?php echo esc_attr( $name ); ?>[items][<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $data['items'][ $key ]['label'] ); ?>">
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><label for="iws-reach-notify"><?php esc_html_e( 'Reminder email', 'iws-blocks' ); ?></label></th>
					<td>
						<input id="iws-reach-notify" class="regular-text" type="email" name="<?php echo esc_attr( $name ); ?>[notify]" value="<?php echo esc_attr( $data['notify'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
						<p class="description">
							<?php
							/* translators: %d: number of days. */
							echo esc_html( sprintf( __( 'Gets a reminder when these figures are more than %d days old. Empty: the site admin email.', 'iws-blocks' ), IWS_BLOCKS_REACH_STALE ) );
							?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Check once a day; email a reminder when the figures are stale.
 */
function iws_blocks_reach_schedule() {
	if ( ! wp_next_scheduled( IWS_BLOCKS_REACH_CRON ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', IWS_BLOCKS_REACH_CRON );
	}
}
add_action( 'init', 'iws_blocks_reach_schedule' );

/**
 * Send the reminder when due.
 */
function iws_blocks_reach_remind() {
	$data = iws_blocks_reach_data();
	if ( ! $data['updated'] ) {
		return; // Never filled in: nothing on the site to go stale.
	}
	$now = time();
	if ( $now - $data['updated'] < IWS_BLOCKS_REACH_STALE * DAY_IN_SECONDS || $now - $data['reminded'] < IWS_BLOCKS_REACH_REPEAT * DAY_IN_SECONDS ) {
		return;
	}
	$to   = $data['notify'] ? $data['notify'] : get_option( 'admin_email' );
	$sent = wp_mail(
		$to,
		/* translators: %s: site name. */
		sprintf( __( '[%s] Time to refresh the reach numbers', 'iws-blocks' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		sprintf(
			/* translators: 1: human time difference, 2: settings URL. */
			__( "The follower and subscriber figures on the site were last updated %1\$s ago.\n\nUpdate them here (it takes a couple of minutes):\n%2\$s", 'iws-blocks' ),
			human_time_diff( $data['updated'], $now ),
			admin_url( 'options-general.php?page=iws-reach' )
		)
	);
	if ( $sent ) {
		$stored             = get_option( IWS_BLOCKS_REACH, array() );
		$stored['reminded'] = $now;
		// Write directly so the sanitizer doesn't restamp "updated".
		remove_filter( 'sanitize_option_' . IWS_BLOCKS_REACH, 'iws_blocks_reach_sanitize' );
		update_option( IWS_BLOCKS_REACH, $stored );
	}
}
add_action( IWS_BLOCKS_REACH_CRON, 'iws_blocks_reach_remind' );

/**
 * Inline SVG icon for a channel (decorative; the label names the channel).
 *
 * @param string $key Channel key.
 * @return string SVG markup.
 */
function iws_blocks_reach_icon( $key ) {
	$stroke = 'fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
	$icons  = array(
		'email'     => '<svg viewBox="0 0 24 24" ' . $stroke . '><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M3 6.5l9 6.5 9-6.5"/></svg>',
		'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" ' . $stroke . '><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="17.6" cy="6.4" r="0.6" fill="currentColor"/></svg>',
		'tiktok'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>',
		'x'         => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>',
		'bigtable'  => '<svg viewBox="0 0 24 24" ' . $stroke . '><ellipse cx="12" cy="13" rx="7" ry="3.5"/><circle cx="12" cy="5" r="1.8"/><circle cx="4" cy="8" r="1.8"/><circle cx="20" cy="8" r="1.8"/><circle cx="4" cy="19" r="1.8"/><circle cx="20" cy="19" r="1.8"/><circle cx="12" cy="21" r="1.8"/></svg>',
	);
	$svg    = $icons[ $key ] ?? '';
	return str_replace( '<svg ', '<svg class="iws-reach__icon" aria-hidden="true" focusable="false" width="40" height="40" ', $svg );
}
