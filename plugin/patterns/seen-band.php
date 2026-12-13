<?php
/**
 * Pattern: "As seen on" band under the hero. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"seen","align":"full","backgroundColor":"bedrock-deep","textColor":"on-dark","style":{"spacing":{"padding":{"top":"22px","bottom":"22px"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="seen" class="wp-block-group alignfull has-on-dark-color has-bedrock-deep-background-color has-text-color has-background" style="padding-top:22px;padding-bottom:22px">
	<!-- wp:iws/logo-strip {"label":"<?php echo esc_attr( __( 'As seen on', 'iws-blocks' ) ); ?>","className":"is-style-on-dark"} /-->
</div>
<!-- /wp:group -->
