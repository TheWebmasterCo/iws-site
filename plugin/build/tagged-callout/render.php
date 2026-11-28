<?php
/**
 * Tagged Callout block: server render. Body text arrives in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( wp_strip_all_tags( $content ), " \n\r\t\v\0" ) ) {
	return;
}
$iws_tag = $attributes['tag'] ?? '';
?>
<aside <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-callout' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_tag ) : ?>
		<span class="iws-callout__tag"><?php echo wp_kses_post( $iws_tag ); ?></span>
	<?php endif; ?>
	<div class="iws-callout__body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?></div>
</aside>
