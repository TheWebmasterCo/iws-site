<?php
/**
 * Pattern: Stats row. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"is-style-section-parchment","style":{"spacing":{"padding":{"top":"56px","bottom":"56px"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull is-style-section-parchment" style="padding-top:56px;padding-bottom:56px">
	<!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
	<div class="wp-block-group">
		<!-- wp:iws/stat {"value":"10,000+","label":"<?php echo esc_attr( __( 'millionaires created', 'iws-blocks' ) ); ?>"} /-->
		<!-- wp:iws/stat {"value":"6×","label":"<?php echo esc_attr( __( 'New York Times bestselling author', 'iws-blocks' ) ); ?>"} /-->
		<!-- wp:iws/stat {"value":"20+ years","label":"<?php echo esc_attr( __( 'The Big Table, the longest-standing wealth community', 'iws-blocks' ) ); ?>"} /-->
		<!-- wp:iws/stat {"value":"4.9 ★","label":"<?php echo esc_attr( __( '110 Google reviews', 'iws-blocks' ) ); ?>"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
