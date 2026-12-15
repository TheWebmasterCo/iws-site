<?php
/**
 * Pattern: Client case studies, placed under the hero. Registered in iws-blocks.php.
 *
 * A Case Study Spotlight: client names in a list beside one large video. The
 * three stories are placeholders until the new case studies are filmed: swap
 * each name, line and video (URL, title, poster), and set each story's
 * "Read the full case study" link once its page exists.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

// Placeholder video until the new case studies arrive (The Big Table video from the live site).
$iws_placeholder = 'https://vimeo.com/388363824';
// The case study archive, once it is built.
$iws_archive   = '/case-studies/';
$iws_spotlight = array(
	'moreText' => __( 'See more case studies', 'iws-blocks' ),
	'moreUrl'  => $iws_archive,
	'align'    => 'wide',
);
$iws_stories   = array();
for ( $iws_i = 1; $iws_i <= 3; $iws_i++ ) {
	/* translators: %d: case study number. */
	$iws_name      = sprintf( __( 'Client case study %d', 'iws-blocks' ), $iws_i );
	$iws_stories[] = array(
		'story' => array(
			'name'     => $iws_name,
			'role'     => __( 'Placeholder', 'iws-blocks' ),
			'summary'  => __( 'One line on their situation and what they learned, once the case study is filmed.', 'iws-blocks' ),
			'linkText' => __( 'Read the full case study', 'iws-blocks' ),
			'linkUrl'  => $iws_archive,
		),
		'video' => array(
			'url'    => $iws_placeholder,
			'title'  => $iws_name,
			'kicker' => __( 'Watch', 'iws-blocks' ),
		),
	);
}
?>
<!-- wp:group {"anchor":"proof","align":"full","className":"is-style-section-parchment","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="proof" class="wp-block-group alignfull is-style-section-parchment" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"className":"is-style-eyebrow"} -->
	<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Client case studies', 'iws-blocks' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:iws/case-spotlight <?php echo iws_blocks_attrs( $iws_spotlight ); ?> -->
	<?php foreach ( $iws_stories as $iws_story ) : ?>
	<!-- wp:iws/case-story <?php echo iws_blocks_attrs( $iws_story['story'] ); ?> -->
	<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_story['video'] ); ?> /-->
	<!-- /wp:iws/case-story -->
	<?php endforeach; ?>
	<!-- /wp:iws/case-spotlight -->
</div>
<!-- /wp:group -->
