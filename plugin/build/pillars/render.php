<?php
/**
 * Pillar Sequence block: server render. The pillars arrive in $content, each
 * already holding its step strip (see inc/pillars.php for the context).
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_class = 'iws-pillars' . ( ! empty( $attributes['alternate'] ) ? ' is-alternating' : '' );
?>
<ol <?php echo get_block_wrapper_attributes( array( 'class' => $iws_class ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</ol>
