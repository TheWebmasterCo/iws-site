<?php
/**
 * Mobile Menu Extras block: server render. Shown only in the full-page menu.
 *
 * @package IWS_Blocks
 *
 * @var string $content Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( $content ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-mnav__extras' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</div>
