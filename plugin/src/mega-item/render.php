<?php
/**
 * Mega Nav Item block: server render. A list item with its link, and when it
 * has inner blocks, a toggle button and the panel those blocks fill.
 *
 * The panel's content is always in the HTML (crawlers and screen readers can
 * reach it); CSS hides it until the item is opened.
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks (the panel).
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_label = trim( wp_strip_all_tags( $attributes['label'] ?? '' ) );
if ( '' === $iws_label ) {
	return;
}

$iws_url       = $attributes['url'] ?? '';
$iws_has_panel = '' !== trim( $content );
$iws_panel     = 'compact' === ( $attributes['panel'] ?? '' ) ? 'compact' : 'full';
$iws_tone      = 'dark' === ( $attributes['tone'] ?? '' ) ? 'dark' : 'light';

$iws_classes = array( 'iws-mnav__item', 'is-' . $iws_panel, 'is-' . $iws_tone );
if ( ! empty( $attributes['highlight'] ) ) {
	$iws_classes[] = 'is-highlight';
}
if ( $iws_has_panel ) {
	$iws_classes[] = 'has-panel';
}

$iws_panel_id = wp_unique_id( 'iws-mnav-panel-' );
$iws_wrapper  = get_block_wrapper_attributes( array( 'class' => implode( ' ', $iws_classes ) ) );
?>
<?php if ( ! $iws_has_panel ) : ?>
<li <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<a class="iws-mnav__top" href="<?php echo esc_url( $iws_url ? $iws_url : '#' ); ?>"><?php echo esc_html( $iws_label ); ?></a>
</li>
<?php else : ?>
<li <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( array( 'id' => $iws_panel_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>
	data-wp-class--is-open="state.isOpen"
	data-wp-watch="callbacks.place"
	data-wp-on--mouseenter="actions.hoverIn"
	data-wp-on--mouseleave="actions.hoverOut">
	<?php if ( $iws_url ) : ?>
		<a class="iws-mnav__top iws-mnav__top--fallback" href="<?php echo esc_url( $iws_url ); ?>" data-wp-bind--hidden="context.enhanced"><?php echo esc_html( $iws_label ); ?></a>
	<?php endif; ?>
	<button type="button" class="iws-mnav__top iws-mnav__toggle"<?php echo $iws_url ? ' hidden data-wp-bind--hidden="!context.enhanced"' : ''; ?> aria-expanded="false" data-wp-bind--aria-expanded="state.isOpen" aria-controls="<?php echo esc_attr( $iws_panel_id ); ?>" data-wp-on--click="actions.toggle">
		<span><?php echo esc_html( $iws_label ); ?></span>
		<svg class="iws-mnav__chev" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</button>
	<div class="iws-mnav__panel" id="<?php echo esc_attr( $iws_panel_id ); ?>" data-wp-on--click="actions.panelClick">
		<div class="iws-mnav__panel-inner">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</div>
	</div>
</li>
<?php endif; ?>
