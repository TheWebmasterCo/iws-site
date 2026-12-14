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
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'You\'re not broke. You\'re just <mark class="has-inline-color has-gold-color" style="background-color:rgba(0,0,0,0)">beautifully taxed.</mark>', 'iws-blocks' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Build the financial architecture that keeps more of what you earn and puts it to work. See what\'s standing in your way and what it could be costing you.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"14px 20px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group">
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<!-- wp:paragraph {"textColor":"on-dark-muted","style":{"typography":{"fontSize":"14px"},"layout":{"selfStretch":"fixed","flexSize":"340px"}}} -->
	<p class="has-on-dark-muted-color has-text-color" style="font-size:14px"><?php echo wp_kses_post( __( '<strong><mark class="has-inline-color has-champagne-color" style="background-color:rgba(0,0,0,0)">Two minutes.</mark></strong> You\'ll get a short video on your result, and an invitation to walk through your gaps with our team.', 'iws-blocks' ) ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:iws/review-badge {"className":"is-style-chip"} /-->
<!-- /wp:iws/hero -->
