<?php
/**
 * Logo Strip block: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_logos = array_filter( (array) ( $attributes['logos'] ?? array() ), fn( $l ) => ! empty( $l['id'] ) );
if ( ! $iws_logos ) {
	return;
}
$iws_label = $attributes['label'] ?? '';
$iws_list  = $iws_label ? wp_strip_all_tags( $iws_label ) : __( 'Featured in', 'iws-blocks' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => ! empty( $attributes['monochrome'] ) ? 'is-monochrome' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_label ) : ?>
		<span class="iws-logo-strip__label"><?php echo wp_kses_post( $iws_label ); ?></span>
	<?php endif; ?>
	<ul class="iws-logo-strip__list" aria-label="<?php echo esc_attr( $iws_list ); ?>">
		<?php foreach ( $iws_logos as $iws_logo ) : ?>
			<li>
				<?php
				echo wp_get_attachment_image(
					(int) $iws_logo['id'],
					'medium',
					false,
					array(
						'loading' => 'lazy',
						'alt'     => $iws_logo['alt'] ?? '',
						'sizes'   => '160px',
					)
				);
				?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
