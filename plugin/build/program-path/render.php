<?php
/**
 * Program Path: server render. A list of program cards, decorative gold lines,
 * and the destination card. Every card is one link; the lines are hidden from
 * assistive tech and on phones.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_items      = array_values(
	array_filter(
		(array) ( $attributes['items'] ?? array() ),
		fn( $i ) => ! empty( $i['title'] ) && ! empty( $i['url'] )
	)
);
$iws_dest_title = $attributes['destTitle'] ?? '';
$iws_dest_url   = $attributes['destUrl'] ?? '';
if ( ! $iws_items && ! $iws_dest_title ) {
	return;
}

$iws_count     = count( $iws_items );
$iws_link_text = $attributes['linkText'] ?? '';
$iws_has_dest  = $iws_dest_title && $iws_dest_url;
$iws_dest_mark = iws_blocks_program_mark( $attributes['destMark'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-path' . ( $iws_has_dest ? ' has-destination' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<ul class="iws-path__list">
		<?php foreach ( $iws_items as $iws_item ) : ?>
			<?php $iws_mark = ! empty( $iws_item['mark'] ) ? iws_blocks_program_mark( $iws_item['mark'] ) : null; ?>
			<li>
				<a class="iws-path__card" href="<?php echo esc_url( $iws_item['url'] ); ?>">
					<?php if ( $iws_mark ) : ?>
						<?php echo iws_blocks_program_tile( $iws_mark['icon'], 56 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
					<?php endif; ?>
					<span class="iws-path__text">
						<?php if ( ! empty( $iws_item['label'] ) ) : ?>
							<span class="iws-path__label"><?php echo esc_html( $iws_item['label'] ); ?></span>
						<?php endif; ?>
						<strong class="iws-path__title"><?php echo esc_html( $iws_item['title'] ); ?></strong>
						<?php if ( ! empty( $iws_item['description'] ) ) : ?>
							<span class="iws-path__desc"><?php echo esc_html( $iws_item['description'] ); ?></span>
						<?php endif; ?>
					</span>
					<?php if ( $iws_link_text ) : ?>
						<span class="iws-path__more" aria-hidden="true"><?php echo esc_html( $iws_link_text ); ?> <span>→</span></span>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $iws_has_dest && $iws_count ) : ?>
		<svg class="iws-path__lines" viewBox="0 0 120 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<?php
			for ( $iws_i = 0; $iws_i < $iws_count; $iws_i++ ) :
				$iws_y = round( ( $iws_i + 0.5 ) * 100 / $iws_count, 2 );
				?>
				<path d="<?php echo esc_attr( "M0 {$iws_y} C60 {$iws_y} 60 50 120 50" ); ?>" vector-effect="non-scaling-stroke"></path>
			<?php endfor; ?>
		</svg>
	<?php endif; ?>
	<?php if ( $iws_has_dest ) : ?>
		<a class="iws-path__dest" href="<?php echo esc_url( $iws_dest_url ); ?>">
			<?php if ( $iws_dest_mark ) : ?>
				<?php echo iws_blocks_program_tile( $iws_dest_mark['icon'], 72, 'gold' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['destLabel'] ) ) : ?>
				<span class="iws-path__label"><?php echo esc_html( $attributes['destLabel'] ); ?></span>
			<?php endif; ?>
			<strong class="iws-path__title"><?php echo esc_html( $iws_dest_title ); ?></strong>
			<?php if ( ! empty( $attributes['destDescription'] ) ) : ?>
				<span class="iws-path__desc"><?php echo esc_html( $attributes['destDescription'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['destLinkText'] ) ) : ?>
				<span class="iws-path__more" aria-hidden="true"><?php echo esc_html( $attributes['destLinkText'] ); ?> <span>→</span></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>
</div>
