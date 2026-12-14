<?php
/**
 * Pattern: Why making more isn't enough, beside the sticky quiz card. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"56px","top":"36px"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Why making more isn\'t enough', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"is-style-lead"} -->
			<p class="is-style-lead"><?php esc_html_e( 'Making more matters. Structure decides what you keep. I\'ve seen people double their income without changing their financial future.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'You can earn more every year and still feel stuck: overpaying in taxes, watching investments underperform, trading time for money. The problem isn\'t how much you make. It\'s what happens to your money after you make it.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-pull"} -->
			<p class="is-style-pull"><?php esc_html_e( 'The right financial architecture, with a legitimate operating company of your own, can change what your money is able to do. And no, you don\'t have to quit your job.', 'iws-blocks' ); ?></p>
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
			<h3 class="wp-block-heading"><?php esc_html_e( 'So, what\'s standing between you and greater wealth?', 'iws-blocks' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Probably not effort. Structure. I want to get to know who you are. So start here. Most people are caught in one of four traps: overpaying taxes, lazy assets, stunted business growth or stagnant cash flow. Give us two minutes and answer 12 questions. We\'ll help you find your financial leaks, see what they could be costing you, and figure out where to focus first.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-highlight"} -->
			<p class="is-style-highlight"><strong><?php esc_html_e( 'Say yes, then figure out how.', 'iws-blocks' ); ?></strong></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></div>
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
