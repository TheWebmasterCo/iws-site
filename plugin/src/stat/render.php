<?php
/**
 * Stat block: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_value = $attributes['value'] ?? '';
$iws_label = $attributes['label'] ?? '';

if ( '' === trim( wp_strip_all_tags( $iws_value . $iws_label ), " \n\r\t\v\0" ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-stat' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_value ) : ?>
		<strong class="iws-stat__value"><?php echo wp_kses_post( $iws_value ); ?></strong>
	<?php endif; ?>
	<?php if ( $iws_label ) : ?>
		<span class="iws-stat__label"><?php echo wp_kses_post( $iws_label ); ?></span>
	<?php endif; ?>
</div>
