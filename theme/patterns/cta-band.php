<?php
/**
 * Title: CTA band (dark)
 * Slug: iws/cta-band
 * Categories: iws-sections, call-to-action
 * Keywords: cta, band, quiz, button
 * Description: Bedrock band with one line of copy and the gold primary button.
 *
 * @package IWS
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-section-dark","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide is-style-section-dark" style="border-radius:10px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.4"},"layout":{"selfStretch":"fixed","flexSize":"36rem"}},"fontSize":"large"} -->
	<p class="has-large-font-size" style="font-weight:700;line-height:1.4"><?php esc_html_e( 'The quiz is your first step. Let\'s find out where you are and where to start.', 'iws' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
