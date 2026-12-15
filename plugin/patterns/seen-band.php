<?php
/**
 * Pattern: "As seen on" band under the hero. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_logo_strip_1 = array(
	'label'     => __( 'As seen on', 'iws-blocks' ),
	'className' => 'is-style-on-dark',
);

// Press logos, once `wp iws media` has imported them (inc/seed-media.php).
foreach ( array( 'logo-the-view', 'logo-is', 'logo-dr-phil', 'logo-cnbc', 'logo-fox-business', 'logo-forbes' ) as $iws_slug ) {
	$iws_logo = iws_blocks_seed_media( $iws_slug );
	if ( $iws_logo ) {
		$iws_logo_strip_1['logos'][] = $iws_logo;
	}
}
?>
<!-- wp:group {"anchor":"seen","align":"full","backgroundColor":"bedrock-deep","textColor":"on-dark","style":{"spacing":{"padding":{"top":"22px","bottom":"22px"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="seen" class="wp-block-group alignfull has-on-dark-color has-bedrock-deep-background-color has-text-color has-background" style="padding-top:22px;padding-bottom:22px">
	<!-- wp:iws/logo-strip <?php echo iws_blocks_attrs( $iws_logo_strip_1 ); ?> /-->
</div>
<!-- /wp:group -->
