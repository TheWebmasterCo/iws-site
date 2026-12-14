<?php
/**
 * Pattern: Financial architecture copy beside the sticky quiz card. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_stat_1 = array(
	'value'     => '2',
	'label'     => __( 'minutes', 'iws-blocks' ),
	'className' => 'is-style-chip',
);
$iws_stat_2 = array(
	'value'     => '12',
	'label'     => __( 'questions', 'iws-blocks' ),
	'className' => 'is-style-chip',
);
$iws_stat_3 = array(
	'value'     => '1:1',
	'label'     => __( 'free call', 'iws-blocks' ),
	'className' => 'is-style-chip',
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"56px","top":"36px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Why making more isn\'t enough', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Unless you have the right financial architecture, you\'ll never grow your wealth by only making more money.', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'You can earn more every year as an employee and still feel stuck. This is especially true when you pay too much in taxes or have underperforming investments. Or when you trade your time for money, instead of building something that compounds without you.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-pull"} -->
			<p class="is-style-pull"><?php esc_html_e( 'The right architecture, combined with creating a legal operating company of your own, changes what your money can do.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'You\'re able to protect and keep more of what you earn. You can also put more of what you make to work, even if you keep your job.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:iws/cta-card {"sticky":true,"anchor":"quiz"} -->
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'The 2-minute quiz', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'So what\'s standing between you and greater wealth?', 'iws-blocks' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Find out today with our 2-minute quiz. You\'ll discover your financial trap, so you know where to focus first based on your situation. Simply complete the 12 questions today and tell us where to send your report.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"className":"iws-cta-card__facts","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
			<div class="wp-block-group iws-cta-card__facts">
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_1 ); ?> /-->
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_2 ); ?> /-->
				<!-- wp:iws/stat <?php echo iws_blocks_attrs( $iws_stat_3 ); ?> /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"className":"is-style-highlight"} -->
			<p class="is-style-highlight"><?php echo wp_kses_post( __( 'Your quiz comes with <strong>a free 1:1 call</strong>. This way you can review your results with our team and begin building your wealth plan together.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Start the quiz', 'iws-blocks' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
			<!-- /wp:iws/cta-card -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
