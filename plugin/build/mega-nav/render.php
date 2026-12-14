<?php
/**
 * Mega Nav block: server render.
 *
 * Desktop: a row of top items; each opens a wide panel or a small dropdown.
 * Phones and tablets: a "Menu" button opens a full-page menu where the panels
 * become an accordion. Without JavaScript the top items stay plain links (and
 * desktop panels open on hover or keyboard focus), so the menu always works.
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_items  = '';
$iws_extras = '';
foreach ( $block->inner_blocks as $iws_inner ) {
	if ( 'iws/mega-nav-extras' === $iws_inner->name ) {
		$iws_extras .= $iws_inner->render();
	} else {
		$iws_items .= $iws_inner->render();
	}
}
if ( '' === trim( $iws_items ) ) {
	return;
}

// Server values for derived state; view.js computes them per item.
wp_interactivity_state(
	'iws/mega-nav',
	array(
		'isOpen'  => false,
		'hasOpen' => false,
	)
);

$iws_drawer_id = wp_unique_id( 'iws-mnav-drawer-' );
$iws_label     = $attributes['ariaLabel'] ?? '';
$iws_wrapper   = get_block_wrapper_attributes(
	array(
		'class'               => 'iws-mnav',
		'aria-label'          => $iws_label ? $iws_label : __( 'Main', 'iws-blocks' ),
		'data-wp-interactive' => 'iws/mega-nav',
	)
);
$iws_context   = array(
	'openId'     => null,
	'mobileOpen' => false,
	'enhanced'   => false,
);

$iws_logo = function_exists( 'get_custom_logo' ) && has_custom_logo() ? get_custom_logo() : '';
?>
<nav <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>
	data-wp-init="callbacks.init"
	data-wp-class--is-enhanced="context.enhanced"
	data-wp-class--is-mobile-open="context.mobileOpen"
	data-wp-class--has-open="state.hasOpen"
	data-wp-on--keydown="actions.onKeydown"
	data-wp-on-document--click="actions.onDocumentClick">
	<button type="button" class="iws-mnav__burger" hidden data-wp-bind--hidden="!context.enhanced" aria-expanded="false" data-wp-bind--aria-expanded="context.mobileOpen" aria-controls="<?php echo esc_attr( $iws_drawer_id ); ?>" data-wp-on--click="actions.toggleMobile">
		<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
		<span><?php esc_html_e( 'Menu', 'iws-blocks' ); ?></span>
	</button>
	<div class="iws-mnav__drawer" id="<?php echo esc_attr( $iws_drawer_id ); ?>" data-wp-watch="callbacks.syncMobile">
		<div class="iws-mnav__drawer-head">
			<?php echo $iws_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core markup from get_custom_logo(). ?>
			<button type="button" class="iws-mnav__close" data-wp-on--click="actions.closeMobile">
				<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
				<span><?php esc_html_e( 'Close', 'iws-blocks' ); ?></span>
			</button>
		</div>
		<ul class="iws-mnav__list">
			<?php echo $iws_items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</ul>
		<?php echo $iws_extras; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
	</div>
</nav>
