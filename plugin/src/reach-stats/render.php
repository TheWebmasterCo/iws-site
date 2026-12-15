<?php
/**
 * Reach Stats block: the figures saved under Settings → IWS Reach. The final
 * numbers are in the HTML; the count-up is decoration added by view.js.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_data     = iws_blocks_reach_data();
$iws_channels = iws_blocks_reach_channels();
$iws_items    = array_filter(
	$iws_data['items'],
	static function ( $item ) {
		return $item['value'] > 0;
	}
);
if ( ! $iws_items ) {
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes( array( 'data-wp-interactive' => 'iws/reach-stats' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php foreach ( $iws_items as $iws_key => $iws_item ) : ?>
		<li class="iws-reach__item">
			<?php echo iws_blocks_reach_icon( $iws_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
			<data class="iws-reach__n" value="<?php echo esc_attr( (string) $iws_item['value'] ); ?>" data-wp-init="callbacks.count"><?php echo esc_html( number_format_i18n( $iws_item['value'] ) . '+' ); ?></data>
			<span class="iws-reach__label">
				<?php echo esc_html( $iws_item['label'] ); ?>
				<?php if ( 'bigtable' !== $iws_key ) : ?>
					<span class="iws-reach__sr">
						<?php
						/* translators: %s: channel name, such as Facebook. */
						echo esc_html( sprintf( __( 'on %s', 'iws-blocks' ), $iws_channels[ $iws_key ]['name'] ) );
						?>
					</span>
				<?php endif; ?>
			</span>
		</li>
	<?php endforeach; ?>
</ul>
