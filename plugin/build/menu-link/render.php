<?php
/**
 * Menu Link block: server render. One link, with an optional description.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_label = $attributes['label'] ?? '';
$iws_url   = $attributes['url'] ?? '';
if ( '' === trim( wp_strip_all_tags( $iws_label ) ) || '' === $iws_url ) {
	return;
}

$iws_desc    = $attributes['description'] ?? '';
$iws_new_tab = ! empty( $attributes['opensInNewTab'] );
$iws_extra   = array( 'href' => esc_url( $iws_url ) );
if ( $iws_new_tab ) {
	$iws_extra['target'] = '_blank';
	$iws_extra['rel']    = 'noopener';
}
$iws_wrapper = get_block_wrapper_attributes( array_merge( array( 'class' => 'iws-menu-link' ), $iws_extra ) );
?>
<a <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<span class="iws-menu-link__label">
	<?php
	echo wp_kses(
		$iws_label,
		array(
			'em'     => array(),
			'strong' => array(),
		)
	);
	?>
	</span>
	<?php if ( '' !== trim( wp_strip_all_tags( $iws_desc ) ) ) : ?>
		<span class="iws-menu-link__desc">
		<?php
		echo wp_kses(
			$iws_desc,
			array(
				'em'     => array(),
				'strong' => array(),
			)
		);
		?>
		</span>
	<?php endif; ?>
	<?php if ( $iws_new_tab ) : ?>
		<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'iws-blocks' ); ?></span>
	<?php endif; ?>
</a>
