<?php
/**
 * Link Group Card block: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_links = array_filter(
	(array) ( $attributes['links'] ?? array() ),
	fn( $l ) => ! empty( $l['label'] ) && ! empty( $l['url'] )
);
if ( ! $iws_links ) {
	return;
}

$iws_level   = min( 4, max( 2, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$iws_heading = $attributes['heading'] ?? '';
$iws_id      = $iws_heading ? wp_unique_id( 'iws-links-' ) : '';
$iws_extra   = array( 'class' => 'iws-links' );
if ( $iws_id ) {
	$iws_extra['aria-labelledby'] = $iws_id;
}
?>
<section <?php echo get_block_wrapper_attributes( $iws_extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_heading ) : ?>
		<h<?php echo (int) $iws_level; ?> class="iws-links__heading" id="<?php echo esc_attr( $iws_id ); ?>"><?php echo wp_kses_post( $iws_heading ); ?></h<?php echo (int) $iws_level; ?>>
	<?php endif; ?>
	<ul class="iws-links__list">
		<?php foreach ( $iws_links as $iws_link ) : ?>
			<li class="iws-links__item">
				<a class="iws-links__a" href="<?php echo esc_url( $iws_link['url'] ); ?>"<?php echo ! empty( $iws_link['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
					<strong><?php echo wp_kses_post( $iws_link['label'] ); ?></strong>
					<?php if ( ! empty( $iws_link['description'] ) ) : ?>
						<small><?php echo wp_kses_post( $iws_link['description'] ); ?></small>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
