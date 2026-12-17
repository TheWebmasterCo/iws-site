<?php
/**
 * Pattern: The Loral Langemeier Scholarship. Registered in iws-blocks.php.
 *
 * Three zones so each action has room: the 2026 recipient over a photo that
 * fades into cream, the copy with one Apply button, and a share bar below.
 * The scholarship lives on its own site; this section links to it.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_site = 'https://lorallangemeierscholarship.com/';

// Photo panel. The photo arrives with `wp iws media` (inc/seed-media.php);
// until then the panel is a plain Bedrock block.
$iws_photo       = iws_blocks_seed_media( 'scholarship-photo' );
$iws_photo_attrs = array(
	'className'       => 'is-style-photo-fade',
	'backgroundColor' => 'bedrock',
	'style'           => array(
		'spacing' => array(
			'padding' => array(
				'top'    => '160px',
				'bottom' => '40px',
				'left'   => '40px',
				'right'  => '40px',
			),
		),
	),
	'layout'          => array(
		'type'              => 'flex',
		'orientation'       => 'vertical',
		'justifyContent'    => 'left',
		'verticalAlignment' => 'bottom',
	),
);
if ( $iws_photo ) {
	$iws_photo_attrs['style']['background'] = array(
		'backgroundImage'    => array(
			'id'     => $iws_photo['id'],
			'url'    => $iws_photo['url'],
			'source' => 'file',
		),
		'backgroundSize'     => 'cover',
		'backgroundPosition' => '40% 45%',
	);
}
?>
<!-- wp:group {"anchor":"scholarship","align":"full","backgroundColor":"cream","textColor":"bedrock","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div id="scholarship" class="wp-block-group alignfull has-bedrock-color has-cream-background-color has-text-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
	<!-- wp:columns {"className":"iws-scholarship","style":{"spacing":{"blockGap":{"left":"0","top":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
	<div class="wp-block-columns iws-scholarship" style="margin-top:0;margin-bottom:0">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:group <?php echo iws_blocks_attrs( $iws_photo_attrs ); ?> -->
			<div class="wp-block-group is-style-photo-fade has-bedrock-background-color has-background" style="padding-top:160px;padding-right:40px;padding-bottom:40px;padding-left:40px">
				<!-- wp:group {"backgroundColor":"bedrock-deep","textColor":"on-dark","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"32px","right":"32px"},"blockGap":"10px"}},"layout":{"type":"flow"}} -->
				<div class="wp-block-group has-on-dark-color has-bedrock-deep-background-color has-text-color has-background" style="border-radius:20px;padding-top:28px;padding-right:32px;padding-bottom:28px;padding-left:32px">
					<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
					<p class="is-style-eyebrow"><?php esc_html_e( '2026 recipient', 'iws-blocks' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:heading {"level":3,"textColor":"white","style":{"spacing":{"margin":{"top":"6px","bottom":"6px"}}},"fontSize":"xx-large"} -->
					<h3 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size" style="margin-top:6px;margin-bottom:6px"><?php esc_html_e( 'Doua Elamin', 'iws-blocks' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p><?php echo wp_kses_post( __( 'Indiana University<br>$1,000 award', 'iws-blocks' ) ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"padding":{"top":"clamp(48px, 7vw, 96px)","bottom":"clamp(48px, 7vw, 96px)","left":"clamp(20px, 6vw, 96px)","right":"clamp(20px, 4vw, 72px)"},"blockGap":"20px"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="padding-top:clamp(48px, 7vw, 96px);padding-right:clamp(20px, 4vw, 72px);padding-bottom:clamp(48px, 7vw, 96px);padding-left:clamp(20px, 6vw, 96px);flex-basis:60%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Giving back', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'The Loral Langemeier Scholarship', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead","textColor":"gold-ink","style":{"typography":{"fontStyle":"italic"}}} -->
			<p class="is-style-lead has-gold-ink-color has-text-color" style="font-style:italic"><?php esc_html_e( 'Backing the next generation of entrepreneurs.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fit"}}} -->
			<p><?php esc_html_e( 'More than just financial assistance, it\'s an investment in the entrepreneurial leaders of tomorrow. Each year the scholarship supports a US college student who shows entrepreneurial thinking and the drive to overcome financial barriers.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"16px 24px","margin":{"top":"12px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group" style="margin-top:12px">
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-red","linkTarget":"_blank","rel":"noopener"} -->
					<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $iws_site . '#apply' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Apply for the scholarship', 'iws-blocks' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo wp_kses_post( __( '<strong class="has-bedrock-color">2027 cycle now open</strong><br>Deadline <time datetime="2027-01-15">January 15, 2027</time>', 'iws-blocks' ) ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"backgroundColor":"bedrock","textColor":"on-dark","style":{"elements":{"link":{"color":{"text":"var:preset|color|champagne"}}},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"clamp(20px, 4vw, 72px)","right":"clamp(20px, 4vw, 72px)"},"blockGap":"8px 28px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
	<div class="wp-block-group has-on-dark-color has-bedrock-background-color has-text-color has-background has-link-color" style="padding-top:28px;padding-right:clamp(20px, 4vw, 72px);padding-bottom:28px;padding-left:clamp(20px, 4vw, 72px)">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Know a college student who should apply?', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
		<p style="font-weight:700"><a href="<?php echo esc_url( $iws_site ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Share the scholarship', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
