<?php
/**
 * Pattern: Homepage hero. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_hero_1 = array(
	'nameplateName' => 'Loral Langemeier',
	'nameplateRole' => 'Bestselling Author · Speaker<br>Millionaire Maker &amp; Mentor',
	'nameplateStat' => '<strong>10,000+</strong> millionaires created',
);

// Starter images, once `wp iws media` has imported them (inc/seed-media.php).
$iws_portrait = iws_blocks_seed_media( 'loral-portrait' );
if ( $iws_portrait ) {
	$iws_hero_1['mediaId']  = $iws_portrait['id'];
	$iws_hero_1['mediaUrl'] = $iws_portrait['url'];
	$iws_hero_1['mediaAlt'] = $iws_portrait['alt'];
}
$iws_texture = iws_blocks_seed_media( 'hero-texture' );
if ( $iws_texture ) {
	$iws_hero_1['textureId']  = $iws_texture['id'];
	$iws_hero_1['textureUrl'] = $iws_texture['url'];
}
?>
<!-- wp:iws/hero <?php echo iws_blocks_attrs( $iws_hero_1 ); ?> -->
<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Integrated Wealth Systems · Loral Langemeier', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'Build the financial architecture that cuts your taxes and <mark class="has-inline-color has-gold-color" style="background-color:rgba(0,0,0,0)">compounds your wealth.</mark>', 'iws-blocks' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'See the top obstacle stealing your income and what fixing it is worth to you today.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"14px 20px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz', 'iws-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<!-- wp:paragraph {"textColor":"on-dark-muted","style":{"typography":{"fontSize":"14px"}}} -->
	<p class="has-on-dark-muted-color has-text-color" style="font-size:14px"><?php echo wp_kses_post( __( 'Includes a <strong><mark class="has-inline-color has-champagne-color" style="background-color:rgba(0,0,0,0)">free 1:1 call</mark></strong> to review your results<br>and start a proper plan.', 'iws-blocks' ) ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:iws/review-badge {"className":"is-style-chip"} /-->
<!-- /wp:iws/hero -->
