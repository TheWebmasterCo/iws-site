<?php
/**
 * Link Group Card block: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_goal = (string) ( $attributes['goal'] ?? '' );
if ( '' !== $iws_goal ) {
	// Programs mode: every published Program with this goal, in their set order.
	$iws_links = array();
	foreach ( iws_blocks_get_programs() as $iws_program ) {
		$iws_page = (int) get_post_meta( $iws_program->ID, 'iws_page', true );
		if ( get_post_meta( $iws_program->ID, 'iws_goal', true ) !== $iws_goal || ! $iws_page || 'publish' !== get_post_status( $iws_page ) ) {
			continue;
		}
		$iws_links[] = array(
			'label'       => esc_html( get_the_title( $iws_program ) ),
			'description' => esc_html( (string) get_post_meta( $iws_program->ID, 'iws_summary', true ) ),
			'url'         => get_permalink( $iws_page ),
		);
	}
} else {
	$iws_links = array_filter(
		(array) ( $attributes['links'] ?? array() ),
		fn( $l ) => ! empty( $l['label'] ) && ! empty( $l['url'] )
	);
}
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
				<?php $iws_mark = ! empty( $iws_link['mark'] ) ? iws_blocks_program_mark( $iws_link['mark'] ) : null; ?>
				<a class="iws-links__a<?php echo $iws_mark ? ' has-mark' : ''; ?>" href="<?php echo esc_url( $iws_link['url'] ); ?>"<?php echo ! empty( $iws_link['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
					<?php if ( $iws_mark ) : ?>
						<?php echo iws_blocks_program_tile( $iws_mark['icon'], 44 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
					<?php endif; ?>
					<span class="iws-links__text">
						<strong><?php echo wp_kses_post( $iws_link['label'] ); ?></strong>
						<?php if ( ! empty( $iws_link['description'] ) ) : ?>
							<small><?php echo wp_kses_post( $iws_link['description'] ); ?></small>
						<?php endif; ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
