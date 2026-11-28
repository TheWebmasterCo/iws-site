<?php
/**
 * Pattern: Featured video band (Big Table style). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"is-style-section-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1024px","wideSize":"1280px"}} -->
<div class="wp-block-group alignfull is-style-section-dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","align":"wide"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
		<!-- wp:column {"verticalAlignment":"bottom","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:45%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'The destination', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"display"} -->
			<h2 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'The Big Table™', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><?php esc_html_e( 'Sit alongside a global community of business owners investing in real estate, oil and gas, storage units and more. They share deals, and the numbers and strategies behind them.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:iws/lite-video {"title":"<?php echo esc_attr( __( 'Inside The Big Table', 'iws-blocks' ) ); ?>","kicker":"<?php echo esc_attr( __( 'Watch', 'iws-blocks' ) ); ?>","chip":"<?php echo esc_attr( __( 'Members share their deals', 'iws-blocks' ) ); ?>","framed":true} /-->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-red"} -->
		<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="/the-big-table/"><?php esc_html_e( 'Apply or book a call', 'iws-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
