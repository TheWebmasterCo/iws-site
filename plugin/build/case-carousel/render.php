<?php
/**
 * Case Study Carousel: server render. Cards arrive in $content. view.js turns
 * the plain grid into the centre-focus carousel (class is-enhanced).
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_count = 0;
foreach ( $block->parsed_block['innerBlocks'] as $iws_inner ) {
	if ( 'iws/case-card' === $iws_inner['blockName'] ) {
		++$iws_count;
	}
}
if ( ! $iws_count ) {
	return;
}

$iws_more_text = $attributes['moreText'] ?? '';
$iws_more_url  = $attributes['moreUrl'] ?? '';
$iws_context   = array(
	// Start on the middle card, so a row of three opens with the centre one large.
	'index' => intdiv( $iws_count - 1, 2 ),
	'count' => $iws_count,
);
$iws_wrapper   = get_block_wrapper_attributes(
	array(
		'class'               => 'iws-cases',
		'data-wp-interactive' => 'iws/case-carousel',
		'data-wp-init'        => 'callbacks.init',
		'data-wp-watch'       => 'callbacks.layout',
		'data-wp-on--keydown' => 'actions.key',
	)
);
?>
<div <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>>
	<div class="iws-cases__stage" data-wp-on--pointerdown="actions.swipeStart" data-wp-on--pointerup="actions.swipeEnd">
		<ul class="iws-cases__track">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</ul>
	</div>
	<?php if ( $iws_count > 1 ) : ?>
		<div class="iws-cases__nav" hidden data-wp-bind--hidden="!context.ready">
			<button type="button" class="iws-cases__arrow" data-wp-on--click="actions.prev" aria-label="<?php esc_attr_e( 'Previous case study', 'iws-blocks' ); ?>"><span aria-hidden="true">←</span></button>
			<p class="iws-cases__count" aria-live="polite" data-wp-text="state.position"></p>
			<button type="button" class="iws-cases__arrow" data-wp-on--click="actions.next" aria-label="<?php esc_attr_e( 'Next case study', 'iws-blocks' ); ?>"><span aria-hidden="true">→</span></button>
		</div>
	<?php endif; ?>
	<?php if ( $iws_more_text && $iws_more_url ) : ?>
		<p class="iws-cases__more"><a href="<?php echo esc_url( $iws_more_url ); ?>"><?php echo esc_html( $iws_more_text ); ?> <span aria-hidden="true">→</span></a></p>
	<?php endif; ?>
</div>
