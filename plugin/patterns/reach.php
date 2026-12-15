<?php
/**
 * Pattern: Reach band, audience figures on Bedrock. Registered in iws-blocks.php.
 * The figures live under Settings → IWS Reach.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"reach","align":"full","className":"is-style-texture-network","backgroundColor":"bedrock","textColor":"on-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="reach" class="wp-block-group alignfull is-style-texture-network has-on-dark-color has-bedrock-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:iws/reach-stats /-->
</div>
<!-- /wp:group -->
