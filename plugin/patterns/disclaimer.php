<?php
/**
 * Pattern: Disclaimer fine print, closing the homepage above the footer. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"disclaimer","align":"full","className":"is-style-section-dark","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div id="disclaimer" class="wp-block-group alignfull is-style-section-dark" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"align":"center","textColor":"on-dark-muted","fontSize":"x-small"} -->
	<p class="has-text-align-center has-on-dark-muted-color has-text-color has-x-small-font-size"><?php esc_html_e( 'Integrated Wealth Systems is education, not tax advice and not investment advice. We teach the playbook, and third-party expert teams do the tax and advisory work. Nothing here promises a return, and results vary.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
