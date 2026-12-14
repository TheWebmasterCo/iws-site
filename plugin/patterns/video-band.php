<?php
/**
 * Pattern: The Big Table band (headline, click-to-play video, asset classes, apply button). Registered in iws-blocks.php.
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
$iws_pill_rail_1 = array(
	'label'     => __( 'What members invest in', 'iws-blocks' ),
	'items'     => array(
		__( 'Real estate', 'iws-blocks' ),
		__( 'Cannabis', 'iws-blocks' ),
		__( 'Oil & gas', 'iws-blocks' ),
		__( 'Storage units', 'iws-blocks' ),
		__( 'Cryptocurrency', 'iws-blocks' ),
	),
	'className' => 'is-style-on-dark',
	'style'     => array(
		'typography' => array( 'textAlign' => 'center' ),
		'spacing'    => array( 'margin' => array( 'top' => '18px' ) ),
	),
);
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
			<h2 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'The Big Table™', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"fontSize":"reading"} -->
			<p class="has-reading-font-size"><?php echo wp_kses_post( __( 'When you\'re part of The Big Table, you sit alongside <strong>a global community of business owners</strong> investing in real estate, cannabis, oil and gas, storage units, cryptocurrency, and more. They share deals, as well as the numbers and strategies behind them.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_lite_video_1 ); ?> /-->
		<!-- wp:iws/pill-rail <?php echo iws_blocks_attrs( $iws_pill_rail_1 ); ?> /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"56px","top":"24px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"65%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:65%">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'This is where you ask the questions you can\'t ask your CPA or financial advisor. You learn what\'s generating 10%-30% returns right now, from people doing the deals. And you walk away with a collective Rolodex (decades in the making) that keeps opening new doors for you.', 'iws-blocks' ); ?></p>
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
