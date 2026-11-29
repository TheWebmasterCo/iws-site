<?php
/**
 * Feature Split block: server render. Copy arrives in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_side  = ( $attributes['stampSide'] ?? 'right' ) === 'left' ? 'left' : 'right';
$iws_top   = $attributes['stampTop'] ?? '';
$iws_value = $attributes['stampValue'] ?? '';
$iws_bot   = $attributes['stampBottom'] ?? '';
$iws_stamp = $iws_top || $iws_value || $iws_bot;
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-split is-stamp-' . $iws_side . ( $iws_stamp ? '' : ' has-no-stamp' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<div class="iws-split__copy"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?></div>
	<?php if ( $iws_stamp ) : ?>
		<p class="iws-split__stamp">
			<?php if ( $iws_top ) : ?>
				<span class="iws-split__top"><?php echo wp_kses_post( $iws_top ); ?></span>
			<?php endif; ?>
			<?php if ( $iws_value ) : ?>
				<strong class="iws-split__value"><?php echo wp_kses_post( $iws_value ); ?></strong>
			<?php endif; ?>
			<?php if ( $iws_bot ) : ?>
				<span class="iws-split__bottom"><?php echo wp_kses_post( $iws_bot ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>
</article>
