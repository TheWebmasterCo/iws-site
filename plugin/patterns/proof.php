<?php
/**
 * Pattern: Client case studies (three videos), placed under the hero. Registered in iws-blocks.php.
 *
 * The three videos are placeholders until the new case studies are filmed: swap each video's
 * URL, title and poster in the block sidebar.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

// Placeholder video until the new case studies arrive (The Big Table video from the live site).
$iws_placeholder = 'https://vimeo.com/388363824';
$iws_videos      = array();
for ( $iws_i = 1; $iws_i <= 3; $iws_i++ ) {
	$iws_videos[] = array(
		'url'    => $iws_placeholder,
		/* translators: %d: case study number. */
		'title'  => sprintf( __( 'Client case study %d', 'iws-blocks' ), $iws_i ),
		'kicker' => __( 'Watch', 'iws-blocks' ),
	);
}
?>
<!-- wp:group {"anchor":"proof","align":"full","className":"is-style-section-parchment","style":{"spacing":{"padding":{"top":"56px","bottom":"56px"},"blockGap":"26px"}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="proof" class="wp-block-group alignfull is-style-section-parchment" style="padding-top:56px;padding-bottom:56px">
	<!-- wp:heading {"className":"is-style-eyebrow"} -->
	<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Client case studies', 'iws-blocks' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group">
		<?php foreach ( $iws_videos as $iws_video ) : ?>
		<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_video ); ?> /-->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
