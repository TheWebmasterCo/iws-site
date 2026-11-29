<?php
/**
 * CTA Card block: server render. Content arrives in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_class = 'iws-cta-card' . ( ! empty( $attributes['sticky'] ) ? ' is-sticky' : '' );
?>
<aside <?php echo get_block_wrapper_attributes( array( 'class' => $iws_class ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</aside>
