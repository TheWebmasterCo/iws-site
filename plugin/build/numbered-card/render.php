<?php
/**
 * Numbered Card block: server render. Title and text arrive in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_number = $attributes['number'] ?? '';
$iws_label  = $attributes['label'] ?? '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-num' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_number || $iws_label ) : ?>
		<p class="iws-num__meta">
			<?php if ( $iws_number ) : ?>
				<span class="iws-num__n"><?php echo wp_kses_post( $iws_number ); ?></span>
			<?php endif; ?>
			<?php if ( $iws_number && $iws_label ) : ?>
				<span aria-hidden="true"> · </span>
			<?php endif; ?>
			<?php if ( $iws_label ) : ?>
				<span class="iws-num__label"><?php echo wp_kses_post( $iws_label ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>
	<div class="iws-num__body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?></div>
</div>
