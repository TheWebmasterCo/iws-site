<?php
/**
 * Settings → IWS Content Sync.
 *
 * Pull (new site): where to pull from, what goes where, buttons to sync.
 * Share (live site): turn sharing on and copy the access key.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the page.
 */
function iws_sync_admin_menu() {
	$hook = add_options_page(
		__( 'IWS Content Sync', 'iws-sync' ),
		__( 'IWS Content Sync', 'iws-sync' ),
		'manage_options',
		'iws-sync',
		'iws_sync_render_page'
	);
	add_action( 'admin_print_scripts-' . $hook, 'iws_sync_admin_scripts' );
}
add_action( 'admin_menu', 'iws_sync_admin_menu' );

/**
 * Script for the sync buttons.
 */
function iws_sync_admin_scripts() {
	wp_enqueue_script( 'iws-sync-admin', IWS_SYNC_URL . 'assets/admin.js', array( 'wp-api-fetch' ), IWS_SYNC_VERSION, true );
	wp_localize_script(
		'iws-sync-admin',
		'iwsSync',
		array(
			'types' => array_keys( iws_sync_type_map() ),
			'i18n'  => array(
				'working' => __( 'Working…', 'iws-sync' ),
				/* translators: 1: post type, 2: page number, 3: number of pages */
				'page'    => __( '%1$s: page %2$d of %3$d', 'iws-sync' ),
				/* translators: %s: post type */
				'nothing' => __( '%s: nothing new.', 'iws-sync' ),
				'done'    => __( 'Done.', 'iws-sync' ),
				'stopped' => __( 'Stopped. Run it again to carry on; finished items are skipped.', 'iws-sync' ),
			),
		)
	);
}

/**
 * Admin-only REST routes used by the buttons.
 */
function iws_sync_admin_routes() {
	$admin = fn() => current_user_can( 'manage_options' );

	register_rest_route(
		'iws-sync/v1',
		'/pull/check',
		array(
			'methods'             => 'GET',
			'permission_callback' => $admin,
			'callback'            => function () {
				$info = iws_sync_remote( 'info' );
				return is_wp_error( $info ) ? $info : rest_ensure_response( $info );
			},
		)
	);

	register_rest_route(
		'iws-sync/v1',
		'/pull/step',
		array(
			'methods'             => 'POST',
			'permission_callback' => $admin,
			'args'                => array(
				'type'  => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_key',
				),
				'page'  => array(
					'type'    => 'integer',
					'default' => 1,
				),
				'full'  => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'force' => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'callback'            => function ( WP_REST_Request $request ) {
				$step = iws_sync_step(
					$request['type'],
					(int) $request['page'],
					array(
						'full'     => (bool) $request['full'],
						'force'    => (bool) $request['force'],
						'per_page' => 5,
					)
				);
				return is_wp_error( $step ) ? $step : rest_ensure_response( $step );
			},
		)
	);
}
add_action( 'rest_api_init', 'iws_sync_admin_routes' );

/**
 * Save the pull settings.
 */
function iws_sync_handle_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'iws-sync' ) );
	}
	check_admin_referer( 'iws_sync_save' );

	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each field is sanitized below.
	$in = wp_unslash( $_POST );
	// phpcs:enable

	$changes = array(
		'source_url'   => esc_url_raw( trim( (string) ( $in['source_url'] ?? '' ) ) ),
		'type_map'     => iws_sync_parse_map( (string) ( $in['type_map'] ?? '' ) ),
		'tax_map'      => iws_sync_parse_map( (string) ( $in['tax_map'] ?? '' ) ),
		'content_mode' => 'rendered' === ( $in['content_mode'] ?? '' ) ? 'rendered' : 'raw',
		'clean_markup' => ! empty( $in['clean_markup'] ),
		'copy_images'  => ! empty( $in['copy_images'] ),
		'keep_local'   => ! empty( $in['keep_local'] ),
		'schedule'     => in_array( $in['schedule'] ?? '', array( 'hourly', 'twicedaily', 'daily' ), true ) ? $in['schedule'] : '',
	);
	$key     = trim( sanitize_text_field( (string) ( $in['source_key'] ?? '' ) ) );
	if ( '' !== $key ) {
		$changes['source_key'] = $key;
	}
	if ( ! empty( $in['clear_key'] ) ) {
		$changes['source_key'] = '';
	}
	iws_sync_update_settings( $changes );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'options-general.php?page=iws-sync' ) ) );
	exit;
}
add_action( 'admin_post_iws_sync_save', 'iws_sync_handle_save' );

/**
 * Turn sharing on (new key) or off.
 */
function iws_sync_handle_share() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'iws-sync' ) );
	}
	check_admin_referer( 'iws_sync_share' );
	$on = ! empty( $_POST['share'] ) && 'on' === sanitize_key( wp_unslash( $_POST['share'] ) );
	iws_sync_update_settings( array( 'export_key' => $on ? wp_generate_password( 40, false ) : '' ) );
	wp_safe_redirect( admin_url( 'options-general.php?page=iws-sync#share' ) );
	exit;
}
add_action( 'admin_post_iws_sync_share', 'iws_sync_handle_share' );

/**
 * Human summary of result counts.
 *
 * @param array $counts Result => number.
 * @return string
 */
function iws_sync_counts_text( array $counts ) {
	if ( ! $counts ) {
		return __( 'nothing new', 'iws-sync' );
	}
	$parts = array();
	foreach ( $counts as $result => $n ) {
		$parts[] = $n . ' ' . $result;
	}
	return implode( ', ', $parts );
}

/**
 * Render the page.
 */
function iws_sync_render_page() {
	$s     = iws_sync_settings();
	$state = iws_sync_state();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IWS Content Sync', 'iws-sync' ); ?></h1>
		<p><?php esc_html_e( 'Copies posts and podcasts from the current live site into this one and keeps them in step while the new site is built. Install it on both sites: share on the live site, pull on the new one. Remove it from both after launch.', 'iws-sync' ); ?></p>

		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only. ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'iws-sync' ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Pull from the live site', 'iws-sync' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="iws_sync_save">
			<?php wp_nonce_field( 'iws_sync_save' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="iws-sync-url"><?php esc_html_e( 'Live site address', 'iws-sync' ); ?></label></th>
					<td><input type="url" id="iws-sync-url" name="source_url" class="regular-text" value="<?php echo esc_attr( $s['source_url'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="iws-sync-key"><?php esc_html_e( 'Access key', 'iws-sync' ); ?></label></th>
					<td>
						<input type="password" id="iws-sync-key" name="source_key" class="regular-text" autocomplete="off" placeholder="<?php echo esc_attr( $s['source_key'] ? __( 'Saved. Paste a new key to replace it.', 'iws-sync' ) : '' ); ?>">
						<?php if ( $s['source_key'] ) : ?>
							<label><input type="checkbox" name="clear_key" value="1"> <?php esc_html_e( 'Remove the saved key', 'iws-sync' ); ?></label>
						<?php endif; ?>
						<p class="description"><?php esc_html_e( 'From the live site: Settings → IWS Content Sync → Share.', 'iws-sync' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="iws-sync-types"><?php esc_html_e( 'What goes where', 'iws-sync' ); ?></label></th>
					<td>
						<textarea id="iws-sync-types" name="type_map" rows="3" class="regular-text code"><?php echo esc_textarea( iws_sync_format_map( $s['type_map'] ) ); ?></textarea>
						<p class="description"><?php esc_html_e( 'One per line: post type on the live site = post type here.', 'iws-sync' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="iws-sync-tax"><?php esc_html_e( 'Taxonomy renames', 'iws-sync' ); ?></label></th>
					<td>
						<textarea id="iws-sync-tax" name="tax_map" rows="2" class="regular-text code"><?php echo esc_textarea( iws_sync_format_map( $s['tax_map'] ) ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Optional, e.g. podcast_category = category. Categories and tags keep their names by default.', 'iws-sync' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Content', 'iws-sync' ); ?></th>
					<td>
						<fieldset>
							<label><input type="radio" name="content_mode" value="raw" <?php checked( 'raw', $s['content_mode'] ); ?>> <?php esc_html_e( 'As written in the editor (recommended)', 'iws-sync' ); ?></label><br>
							<label><input type="radio" name="content_mode" value="rendered" <?php checked( 'rendered', $s['content_mode'] ); ?>> <?php esc_html_e( 'As the live site shows it (shortcodes expanded)', 'iws-sync' ); ?></label>
							<p class="description"><?php esc_html_e( 'Posts built with Elementor, Thrive or OptimizePress always come over as shown, since their editor content is not usable here, and are then cleaned (below).', 'iws-sync' ); ?></p>
						</fieldset>
						<p><label><input type="checkbox" name="clean_markup" value="1" <?php checked( $s['clean_markup'] ); ?>> <?php esc_html_e( 'Strip page-builder markup (Thrive, Elementor, OptimizePress): keep only clean text, headings, lists, links, images and video embeds', 'iws-sync' ); ?></label></p>
						<p><label><input type="checkbox" name="copy_images" value="1" <?php checked( $s['copy_images'] ); ?>> <?php esc_html_e( 'Copy featured images and images in the content into this site\'s Media Library', 'iws-sync' ); ?></label></p>
						<p><label><input type="checkbox" name="keep_local" value="1" <?php checked( $s['keep_local'] ); ?>> <?php esc_html_e( 'Keep changes made on this site (a post edited here is not overwritten by a later sync)', 'iws-sync' ); ?></label></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="iws-sync-schedule"><?php esc_html_e( 'Automatic sync', 'iws-sync' ); ?></label></th>
					<td>
						<select id="iws-sync-schedule" name="schedule">
							<?php
							foreach ( array(
								''           => __( 'Off', 'iws-sync' ),
								'hourly'     => __( 'Hourly', 'iws-sync' ),
								'twicedaily' => __( 'Twice a day', 'iws-sync' ),
								'daily'      => __( 'Daily', 'iws-sync' ),
							) as $value => $label ) {
								printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $value ), selected( $s['schedule'], $value, false ), esc_html( $label ) );
							}
							?>
						</select>
						<p class="description"><?php esc_html_e( 'New and changed items only.', 'iws-sync' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save settings', 'iws-sync' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Sync', 'iws-sync' ); ?></h2>
		<table class="widefat striped" style="max-width:760px">
			<thead><tr><th><?php esc_html_e( 'Live type', 'iws-sync' ); ?></th><th><?php esc_html_e( 'Here', 'iws-sync' ); ?></th><th><?php esc_html_e( 'Pulled up to', 'iws-sync' ); ?></th><th><?php esc_html_e( 'Last run', 'iws-sync' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( iws_sync_type_map() as $from => $to ) : ?>
				<?php $t = $state['types'][ $from ] ?? array(); ?>
				<tr>
					<td><code><?php echo esc_html( $from ); ?></code></td>
					<td><code><?php echo esc_html( $to ); ?></code><?php echo post_type_exists( $to ) ? '' : ' <strong>' . esc_html__( '(missing here)', 'iws-sync' ) . '</strong>'; ?></td>
					<td><?php echo esc_html( ! empty( $t['watermark'] ) ? get_date_from_gmt( $t['watermark'], 'Y-m-d H:i' ) : '—' ); ?></td>
					<td><?php echo esc_html( ! empty( $t['last_run'] ) ? wp_date( 'Y-m-d H:i', $t['last_run'] ) . ': ' . iws_sync_counts_text( (array) ( $t['last_counts'] ?? array() ) ) : '—' ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p>
			<button type="button" class="button" data-iws-sync="check"><?php esc_html_e( 'Test connection', 'iws-sync' ); ?></button>
			<button type="button" class="button button-primary" data-iws-sync="sync"><?php esc_html_e( 'Sync new and changed', 'iws-sync' ); ?></button>
			<button type="button" class="button" data-iws-sync="full"><?php esc_html_e( 'Check everything', 'iws-sync' ); ?></button>
			<label><input type="checkbox" id="iws-sync-force"> <?php esc_html_e( 'Overwrite posts edited here', 'iws-sync' ); ?></label>
			<button type="button" class="button-link" data-iws-sync="stop" hidden><?php esc_html_e( 'Stop', 'iws-sync' ); ?></button>
		</p>
		<div id="iws-sync-status" role="status" aria-live="polite"></div>
		<ol id="iws-sync-log" style="max-height:420px;overflow:auto;font-size:12px"></ol>

		<h2 id="share"><?php esc_html_e( 'Share this site\'s content', 'iws-sync' ); ?></h2>
		<p><?php esc_html_e( 'Use this on the live site. While sharing is on, anyone with the key can read this site\'s posts (drafts and private posts too), but nothing can be changed. Turn it off once the new site is live.', 'iws-sync' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="iws_sync_share">
			<?php wp_nonce_field( 'iws_sync_share' ); ?>
			<?php if ( $s['export_key'] ) : ?>
				<p><label for="iws-sync-export-key"><strong><?php esc_html_e( 'Sharing is on. Access key:', 'iws-sync' ); ?></strong></label><br>
				<input type="text" id="iws-sync-export-key" class="large-text code" readonly value="<?php echo esc_attr( $s['export_key'] ); ?>" onfocus="this.select()"></p>
				<p><?php esc_html_e( 'Shared types:', 'iws-sync' ); ?> <code><?php echo esc_html( implode( ', ', iws_sync_exportable_types() ) ); ?></code></p>
				<button class="button" name="share" value="on"><?php esc_html_e( 'New key', 'iws-sync' ); ?></button>
				<button class="button" name="share" value="off"><?php esc_html_e( 'Turn sharing off', 'iws-sync' ); ?></button>
			<?php else : ?>
				<button class="button button-primary" name="share" value="on"><?php esc_html_e( 'Turn sharing on', 'iws-sync' ); ?></button>
			<?php endif; ?>
		</form>
	</div>
	<?php
}
