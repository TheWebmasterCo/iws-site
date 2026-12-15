<?php
/**
 * Case Study Card: server render. The video arrives in $content.
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_link_text = $attributes['linkText'] ?? '';
$iws_link_url  = $attributes['linkUrl'] ?? '';

// Name the card after its video, for the "Show …" button on side cards.
$iws_title = '';
foreach ( $block->parsed_block['innerBlocks'] as $iws_inner ) {
	if ( 'iws/lite-video' === $iws_inner['blockName'] && ! empty( $iws_inner['attrs']['title'] ) ) {
		$iws_title = $iws_inner['attrs']['title'];
		break;
	}
}
// Screen readers hear which case study the link is for.
$iws_sr = $iws_title ? '<span class="iws-case__sr">: ' . esc_html( $iws_title ) . '</span>' : '';
?>
<li <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-case' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<div class="iws-case__body">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		<?php if ( $iws_link_text && $iws_link_url ) : ?>
			<p class="iws-case__more"><a href="<?php echo esc_url( $iws_link_url ); ?>"><?php echo esc_html( $iws_link_text ); ?><?php echo $iws_sr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> <span aria-hidden="true">→</span></a></p>
		<?php endif; ?>
	</div>
	<button type="button" class="iws-case__focus" hidden data-wp-on--click="actions.focus" aria-label="<?php echo esc_attr( $iws_title ? sprintf( /* translators: %s: case study title. */ __( 'Show %s', 'iws-blocks' ), $iws_title ) : __( 'Show this case study', 'iws-blocks' ) ); ?>"></button>
</li>
