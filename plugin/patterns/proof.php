<?php
/**
 * Pattern: Proof (results heading, stats row, member stories). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_stat_1               = array(
	'value' => '10,000+',
	'label' => __( 'millionaires created', 'iws-blocks' ),
);
$iws_stat_2               = array(
	'value' => '6×',
	'label' => __( '<em>New York Times</em> bestselling author', 'iws-blocks' ),
);
$iws_stat_3               = array(
	'value' => __( '20+ years', 'iws-blocks' ),
	'label' => __( 'The Big Table, the longest-standing wealth community', 'iws-blocks' ),
);
$iws_testimonial_slider_1 = array( 'label' => __( 'Member stories', 'iws-blocks' ) );
?>
<!-- wp:group {"anchor":"proof","align":"full","className":"is-style-section-parchment","style":{"spacing":{"padding":{"top":"56px","bottom":"56px"},"blockGap":"26px"}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="proof" class="wp-block-group alignfull is-style-section-parchment" style="padding-top:56px;padding-bottom:56px">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'Results', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(24px, 3vw, 32px)"}}} -->
		<h2 class="wp-block-heading" style="font-size:clamp(24px, 3vw, 32px)"><?php esc_html_e( 'Proof from members, in their words', 'iws-blocks' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
	<div class="wp-block-group">
		<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_1 ); ?> /-->
		<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_2 ); ?> /-->
		<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_3 ); ?> /-->
		<!-- wp:iws/review-badge {"className":"is-style-tile"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:iws/testimonial-slider <?php echo iws_blocks_attrs( $iws_testimonial_slider_1 ); ?> /-->
</div>
<!-- /wp:group -->
