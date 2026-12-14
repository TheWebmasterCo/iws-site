<?php
/**
 * Pattern: The Big Table band (headline, community copy, click-to-play video, apply button). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_lite_video_1 = array(
	'title'  => __( 'Inside The Big Table', 'iws-blocks' ),
	'kicker' => __( 'Watch', 'iws-blocks' ),
	'chip'   => __( 'Members share their deals', 'iws-blocks' ),
	'framed' => true,
	'url'    => 'https://vimeo.com/388363824',
);
$iws_poster       = iws_blocks_seed_media( 'bigtable-poster' );
if ( $iws_poster ) {
	$iws_lite_video_1['posterId']  = $iws_poster['id'];
	$iws_lite_video_1['posterUrl'] = $iws_poster['url'];
}
?>
<!-- wp:group {"anchor":"bigtable","align":"full","className":"is-style-section-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1024px","wideSize":"1280px"}} -->
<div id="bigtable" class="wp-block-group alignfull is-style-section-dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"56px","top":"24px"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
		<!-- wp:column {"verticalAlignment":"bottom","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:45%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'The destination', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"display"} -->
			<h2 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'The Big Table', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"fontSize":"reading"} -->
			<p class="has-reading-font-size"><?php echo wp_kses_post( __( 'Pull up a chair. The Big Table is <strong>a global community of business owners</strong>. They learn to make more and to keep more, through tax strategy, corporate structure, trusts, life insurance and self-directed IRAs. Here, people share the numbers behind their deals: the strategies and what didn\'t go according to plan, not just the highlight reel.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_lite_video_1 ); ?> /-->
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"56px","top":"24px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"65%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:65%">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Ask the questions you don\'t know who else to ask. And gain a collective Rolodex, decades in the making, that opens doors long after you leave the room.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-red"} -->
				<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="/the-big-table/"><?php esc_html_e( 'Apply or book a call', 'iws-blocks' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
