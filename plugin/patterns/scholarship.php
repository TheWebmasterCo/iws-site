<?php
/**
 * Pattern: The Loral Langemeier Scholarship (copy beside the deadline ticket). Registered in iws-blocks.php.
 *
 * The scholarship lives on its own site; this section links to it.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_countdown_ticket_1 = array(
	'eyebrow'     => __( '2027 cycle · Now open', 'iws-blocks' ),
	'amount'      => '$1,000',
	'amountLabel' => __( 'awarded to one student', 'iws-blocks' ),
	'facts'       => array(
		array(
			'label' => __( 'Who', 'iws-blocks' ),
			'value' => __( 'US undergraduate or graduate students, any field', 'iws-blocks' ),
		),
		array(
			'label' => __( 'GPA', 'iws-blocks' ),
			'value' => __( 'No requirement. Mindset matters more than grades', 'iws-blocks' ),
		),
		array(
			'label' => __( 'Essay', 'iws-blocks' ),
			'value' => __( '“Entrepreneurial Path vs. Corporate Career,” 500 to 700 words, original work', 'iws-blocks' ),
		),
	),
	'deadline'    => '2027-01-15T23:59',
	'closedText'  => __( 'Applications closed', 'iws-blocks' ),
);
?>
<!-- wp:group {"anchor":"scholarship","align":"full","gradient":"champagne-glow","textColor":"bedrock","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="scholarship" class="wp-block-group alignfull has-bedrock-color has-champagne-glow-gradient-background has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"56px","top":"36px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"57.5%","style":{"spacing":{"blockGap":"18px"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:57.5%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Giving back', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(32px, 4.4vw, 52px)"}}} -->
			<h2 class="wp-block-heading" style="font-size:clamp(32px, 4.4vw, 52px)"><?php esc_html_e( 'The Loral Langemeier Scholarship', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead","textColor":"gold-ink","style":{"typography":{"fontStyle":"italic","fontSize":"clamp(20px, 2.2vw, 26px)"}}} -->
			<p class="is-style-lead has-gold-ink-color has-text-color" style="font-size:clamp(20px, 2.2vw, 26px);font-style:italic"><?php esc_html_e( 'Backing the next generation of entrepreneurs.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"iws-text-lg"} -->
			<p class="iws-text-lg"><?php esc_html_e( 'More than just financial assistance, it\'s an investment in the entrepreneurial leaders of tomorrow. Each year the scholarship supports a US college student who shows entrepreneurial thinking and the drive to overcome financial barriers.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"14px 24px","margin":{"top":"6px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group" style="margin-top:6px">
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-red","linkTarget":"_blank","rel":"noopener"} -->
					<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="https://lorallangemeierscholarship.com/#apply" target="_blank" rel="noopener"><?php esc_html_e( 'Apply for the scholarship', 'iws-blocks' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
				<p style="font-weight:700"><a href="https://lorallangemeierscholarship.com/" target="_blank" rel="noopener"><?php esc_html_e( 'Know a college student? Share it', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"style":{"spacing":{"margin":{"top":"8px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group" style="margin-top:8px">
				<!-- wp:group {"backgroundColor":"white","style":{"border":{"radius":"999px","width":"1px","color":"#bc9c2259"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"16px","right":"16px"},"blockGap":"6px 14px"},"typography":{"fontSize":"15px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-group has-border-color has-white-background-color has-background" style="border-color:#bc9c2259;border-width:1px;border-radius:999px;padding-top:10px;padding-right:16px;padding-bottom:10px;padding-left:16px;font-size:15px">
					<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
					<p class="is-style-eyebrow"><?php esc_html_e( '2026 recipient', 'iws-blocks' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php echo wp_kses_post( __( '<strong>Doua Elamin</strong> · Indiana University · $1,000', 'iws-blocks' ) ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"14px"}}} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:iws/countdown-ticket <?php echo iws_blocks_attrs( $iws_countdown_ticket_1 ); ?> /-->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontWeight":"700"}}} -->
			<p style="font-size:14px;font-weight:700"><a href="https://lorallangemeierscholarship.com/" target="_blank" rel="noopener"><?php esc_html_e( 'Full details and FAQ at lorallangemeierscholarship.com', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
