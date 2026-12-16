<?php
/**
 * Pattern: Why making more isn't enough, then the quiz band. Registered in iws-blocks.php.
 *
 * Loral's copy, re-paced: the headline in three beats, the four traps as
 * numbered tiles, and the quiz as a full-width Bedrock band with the gold
 * button (anchor #quiz).
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_traps = array(
	__( 'Overpaying taxes', 'iws-blocks' ),
	__( 'Lazy assets', 'iws-blocks' ),
	__( 'Stunted business growth', 'iws-blocks' ),
	__( 'Stagnant cash flow', 'iws-blocks' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:0">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"72px","top":"40px"},"padding":{"bottom":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns" style="padding-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:column {"style":{"spacing":{"blockGap":"24px"}}} -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Why making more isn\'t enough', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(36px, 4.4vw, 62px)","lineHeight":"1.04","letterSpacing":"-0.02em"},"spacing":{"margin":{"top":"0"}}}} -->
			<h2 class="wp-block-heading" style="margin-top:0;font-size:clamp(36px, 4.4vw, 62px);letter-spacing:-0.02em;line-height:1.04"><?php echo wp_kses_post( __( 'Making more matters.<br><mark style="background-color:transparent" class="has-inline-color has-gold-ink-color">Structure decides what you keep.</mark>', 'iws-blocks' ) ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead"} -->
			<p class="is-style-lead"><?php esc_html_e( 'I\'ve seen people double their income without changing their financial future.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php echo wp_kses_post( __( 'You can earn more every year and still feel stuck: overpaying in taxes, watching investments underperform, trading time for money. The problem isn\'t how much you make. <strong>It\'s what happens to your money after you make it.</strong>', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"style":{"spacing":{"blockGap":"16px","padding":{"top":"36px"}}}} -->
		<div class="wp-block-column" style="padding-top:36px">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Most people are caught in one of four traps:', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"ordered":true,"className":"is-style-tiles"} -->
			<ol class="wp-block-list is-style-tiles">
				<?php foreach ( $iws_traps as $iws_trap ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $iws_trap ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ol>
			<!-- /wp:list -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Which one is yours?', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"anchor":"quiz","align":"full","backgroundColor":"bedrock","textColor":"on-dark","style":{"spacing":{"padding":{"top":"48px","bottom":"48px"},"blockGap":"20px"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
	<div id="quiz" class="wp-block-group alignfull has-on-dark-color has-bedrock-background-color has-text-color has-background" style="padding-top:48px;padding-bottom:48px">
		<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"48px","top":"28px"}}}} -->
		<div class="wp-block-columns are-vertically-aligned-center">
			<!-- wp:column {"verticalAlignment":"center","width":"66%","style":{"spacing":{"blockGap":"10px"}}} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%">
				<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
				<p class="is-style-eyebrow"><?php esc_html_e( 'The 2-minute quiz', 'iws-blocks' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"textColor":"white","fontSize":"x-large","style":{"spacing":{"margin":{"top":"0"}}}} -->
				<h3 class="wp-block-heading has-white-color has-text-color has-x-large-font-size" style="margin-top:0"><?php esc_html_e( 'Give us two minutes and answer 12 questions.', 'iws-blocks' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'We\'ll help you find your financial leaks, see what they could be costing you, and figure out where to focus first.', 'iws-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
			<!-- wp:column {"verticalAlignment":"center","width":"34%","style":{"spacing":{"blockGap":"12px"}}} -->
			<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%">
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
				<!-- wp:paragraph {"align":"center","textColor":"champagne","style":{"typography":{"fontWeight":"700"}}} -->
				<p class="has-text-align-center has-champagne-color has-text-color" style="font-weight:700"><?php esc_html_e( 'Say yes, then figure out how.', 'iws-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
		<!-- wp:paragraph {"textColor":"on-dark-muted","fontSize":"small","style":{"spacing":{"padding":{"top":"20px"}},"border":{"top":{"color":"#4a4547","width":"1px"}}}} -->
		<p class="has-on-dark-muted-color has-text-color has-small-font-size" style="border-top-color:#4a4547;border-top-width:1px;padding-top:20px"><?php esc_html_e( 'The right financial architecture, with a legitimate operating company of your own, can change what your money is able to do. And no, you don\'t have to quit your job.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
