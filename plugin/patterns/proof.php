<?php
/**
 * Pattern: Client case studies, placed under the hero. Registered in iws-blocks.php.
 *
 * A Case Study Carousel: the middle video large, the others at the sides. The
 * three videos are placeholders until the new case studies are filmed: swap
 * each video's URL, title and poster in the block sidebar, and set each card's
 * "Read the full case study" link once its page exists.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

// Placeholder video until the new case studies arrive (The Big Table video from the live site).
$iws_placeholder = 'https://vimeo.com/388363824';
// The case study archive, once it is built.
$iws_archive  = '/case-studies/';
$iws_carousel = array(
	'moreText' => __( 'See more case studies', 'iws-blocks' ),
	'moreUrl'  => $iws_archive,
	'align'    => 'wide',
);
$iws_card     = array(
	'linkText' => __( 'Read the full case study', 'iws-blocks' ),
	'linkUrl'  => $iws_archive,
);
$iws_videos   = array();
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
	<!-- wp:iws/case-carousel <?php echo iws_blocks_attrs( $iws_carousel ); ?> -->
	<?php foreach ( $iws_videos as $iws_video ) : ?>
	<!-- wp:iws/case-card <?php echo iws_blocks_attrs( $iws_card ); ?> -->
	<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_video ); ?> /-->
	<!-- /wp:iws/case-card -->
	<?php endforeach; ?>
	<!-- /wp:iws/case-carousel -->
</div>
<!-- /wp:group -->
