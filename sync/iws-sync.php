<?php
/**
 * Plugin Name:       IWS Content Sync
 * Plugin URI:        https://github.com/TheWebmasterCo/iws-site
 * Description:       Copies posts and podcasts from the current live site into the new IWS site, and keeps them in step while the new site is built. Install on both sites: the live site shares its content (Settings → IWS Content Sync → Share), the new site pulls it. Temporary: remove from both once the new site is live.
 * Version:           0.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            The Webmaster Company
 * Author URI:        https://webmaster.company
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iws-sync
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

define( 'IWS_SYNC_VERSION', '0.1.0' );
define( 'IWS_SYNC_DIR', __DIR__ );
define( 'IWS_SYNC_URL', plugin_dir_url( __FILE__ ) );

require_once IWS_SYNC_DIR . '/inc/settings.php';
require_once IWS_SYNC_DIR . '/inc/source.php';
require_once IWS_SYNC_DIR . '/inc/client.php';
require_once IWS_SYNC_DIR . '/inc/clean.php';
require_once IWS_SYNC_DIR . '/inc/importer.php';
require_once IWS_SYNC_DIR . '/inc/runner.php';
require_once IWS_SYNC_DIR . '/inc/admin.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once IWS_SYNC_DIR . '/inc/class-iws-sync-cli.php';
	WP_CLI::add_command( 'iws-sync', 'IWS_Sync_CLI' );
}

/**
 * Stop the automatic sync when the plugin is turned off.
 */
function iws_sync_deactivate() {
	wp_clear_scheduled_hook( IWS_SYNC_CRON );
}
register_deactivation_hook( __FILE__, 'iws_sync_deactivate' );
