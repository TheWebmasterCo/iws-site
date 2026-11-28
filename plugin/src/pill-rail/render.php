<?php
/**
 * Pill Rail block: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_items = array_filter( array_map( 'trim', (array) ( $attributes['items'] ?? array() ) ) );
if ( ! $iws_items ) {
	return;
}
$iws_extra = array( 'class' => 'iws-pills' );
if ( ! empty( $attributes['label'] ) ) {
	$iws_extra['aria-label'] = $attributes['label'];
}
?>
<ul <?php echo get_block_wrapper_attributes( $iws_extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php foreach ( $iws_items as $iws_item ) : ?>
		<li><?php echo esc_html( $iws_item ); ?></li>
	<?php endforeach; ?>
</ul>
