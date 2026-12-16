<?php
/**
 * Pattern: Upcoming events, placed after Programs. Registered in iws-blocks.php.
 *
 * The next four public events from the calendar (Settings → IWS Events), each
 * with its program's mark, and a link to the full calendar. Members-only
 * events stay out. With no upcoming events the section shows only the link.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_events = array(
	'count'    => 4,
	'moreText' => __( 'See the full calendar', 'iws-blocks' ),
	'moreUrl'  => '/events/',
);
?>
<!-- wp:group {"anchor":"events","align":"full","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="events" class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"8px","margin":{"bottom":"28px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group" style="margin-bottom:28px">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'Learn it live', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}}} -->
		<h2 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'Upcoming events', 'iws-blocks' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:iws/upcoming-events <?php echo iws_blocks_attrs( $iws_events ); ?> /-->
</div>
<!-- /wp:group -->
