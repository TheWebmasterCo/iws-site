<?php
/**
 * Pattern: Meet Loral (portrait and video beside her letter). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

// Loral's portrait, once `wp iws media` has imported it (inc/seed-media.php).
$iws_portrait     = iws_blocks_seed_media( 'loral-portrait' );
$iws_portrait_src = $iws_portrait ? wp_get_attachment_image_url( $iws_portrait['id'], 'large' ) : '';
$iws_image_1      = array(
	'id'              => $iws_portrait ? $iws_portrait['id'] : 0,
	'sizeSlug'        => 'large',
	'linkDestination' => 'none',
	'aspectRatio'     => '10/11',
	'scale'           => 'contain',
	'style'           => array( 'border' => array( 'radius' => '10px' ) ),
);

$iws_lite_video_1 = array(
	'title'  => __( 'Meet Loral', 'iws-blocks' ),
	'kicker' => __( 'Video', 'iws-blocks' ),
);
$iws_stat_1       = array(
	'value'     => '10,000+',
	'label'     => __( 'millionaires created', 'iws-blocks' ),
	'className' => 'is-style-underline',
);
$iws_stat_2       = array(
	'value'     => '6×',
	'label'     => __( '<em>NYT</em> bestselling author', 'iws-blocks' ),
	'className' => 'is-style-underline',
);
$iws_stat_3       = array(
	'value'     => __( '20+ yrs', 'iws-blocks' ),
	'label'     => __( 'building IWS and The Big Table', 'iws-blocks' ),
	'className' => 'is-style-underline',
);
?>
<!-- wp:group {"anchor":"loral","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="loral" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"36px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:group {"className":"is-style-sticky","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-sticky">
				<!-- wp:group {"backgroundColor":"parchment","style":{"border":{"radius":"10px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-parchment-background-color has-background" style="border-radius:10px">
					<?php if ( $iws_portrait ) : ?>
					<!-- wp:image <?php echo iws_blocks_attrs( $iws_image_1 ); ?> -->
					<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( $iws_portrait_src ); ?>" alt="<?php echo esc_attr( $iws_portrait['alt'] ); ?>" class="wp-image-<?php echo (int) $iws_portrait['id']; ?>" style="border-radius:10px;aspect-ratio:10/11;object-fit:contain"/></figure>
					<!-- /wp:image -->
					<?php else : ?>
					<!-- wp:image {"aspectRatio":"10/11","scale":"contain","style":{"border":{"radius":"10px"}}} -->
					<figure class="wp-block-image has-custom-border"><img alt="<?php esc_attr_e( 'Loral Langemeier', 'iws-blocks' ); ?>" style="border-radius:10px;aspect-ratio:10/11;object-fit:contain"/></figure>
					<!-- /wp:image -->
					<?php endif; ?>
				</div>
				<!-- /wp:group -->
				<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_lite_video_1 ); ?> /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"55%","fontSize":"reading"} -->
		<div class="wp-block-column has-reading-font-size" style="flex-basis:55%">
			<!-- wp:heading {"className":"is-style-eyebrow"} -->
			<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Meet Loral Langemeier', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead","style":{"typography":{"fontSize":"clamp(22px, 2.4vw, 27px)","lineHeight":"1.45"}}} -->
			<p class="is-style-lead" style="font-size:clamp(22px, 2.4vw, 27px);line-height:1.45"><?php echo wp_kses_post( __( 'People call me <strong>"The Millionaire Maker"</strong> because I\'ve created more than 10,000 of them.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"8px","bottom":"8px"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
			<div class="wp-block-group" style="margin-top:8px;margin-bottom:8px">
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_1 ); ?> /-->
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_2 ); ?> /-->
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_3 ); ?> /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'What\'s my secret for doing this so consistently? I teach people how to make, invest and keep money. These are all different skillsets, and no one teaches them together.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php echo wp_kses_post( __( 'My approach led me to become a 6-time <em>New York Times</em> bestselling author. But books don\'t grow wealth. Communities full of people applying the right knowledge do.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'This is why, more than two decades ago, I created Integrated Wealth Systems and The Big Table, the longest-standing wealth community out there.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php echo wp_kses_post( __( '<strong>I believe in relationships built on trust.</strong> This means showing up for you, communicating fast and making the hard calls when they matter most. You can expect me to meet you where you are today and take you where you want to go.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Money touches every decision you make. Yet traditional schooling doesn\'t give you the education to make money decisions well. I give you the strategies and community to make these decisions with confidence, so you can grow your wealth for generations to come.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-signature"} -->
			<p class="is-style-signature"><?php esc_html_e( 'Loral', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
