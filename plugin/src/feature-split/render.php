<?php
/**
 * Feature Split block: server render. Copy arrives in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_side = ( $attributes['stampSide'] ?? 'right' ) === 'left' ? 'left' : 'right';
$iws_top  = $attributes['stampTop'] ?? '';
$iws_next = null;
if ( ! empty( $attributes['nextProgram'] ) && function_exists( 'iws_blocks_events_upcoming' ) ) {
	// "Next live: Dec 3" from the calendar replaces the top line while a date is coming up.
	$iws_soon = iws_blocks_events_upcoming(
		array(
			'count'   => 1,
			'program' => $attributes['nextProgram'],
		)
	);
	$iws_next = $iws_soon ? $iws_soon[0] : null;
}
$iws_value = $attributes['stampValue'] ?? '';
$iws_bot   = $attributes['stampBottom'] ?? '';
$iws_stamp = $iws_top || $iws_value || $iws_bot || $iws_next;
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-split is-stamp-' . $iws_side . ( $iws_stamp ? '' : ' has-no-stamp' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<div class="iws-split__copy"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?></div>
	<?php if ( $iws_stamp ) : ?>
		<p class="iws-split__stamp">
			<?php if ( $iws_next ) : ?>
				<?php $iws_when = iws_blocks_events_time( $iws_next ); ?>
				<span class="iws-split__top iws-split__next">
					<?php
					printf(
						/* translators: %s: date of the next session, such as "Dec 3". */
						esc_html__( 'Next live: %s', 'iws-blocks' ),
						'<time datetime="' . esc_attr( $iws_when->format( DATE_ATOM ) ) . '">' . esc_html( wp_date( 'M j', $iws_next['start'], $iws_when->getTimezone() ) ) . '</time>'
					);
					?>
				</span>
			<?php elseif ( $iws_top ) : ?>
				<span class="iws-split__top"><?php echo wp_kses_post( $iws_top ); ?></span>
			<?php endif; ?>
			<?php if ( $iws_value ) : ?>
				<strong class="iws-split__value"><?php echo wp_kses_post( $iws_value ); ?></strong>
			<?php endif; ?>
			<?php if ( $iws_bot ) : ?>
				<span class="iws-split__bottom"><?php echo wp_kses_post( $iws_bot ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>
</article>
