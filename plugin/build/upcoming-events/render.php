<?php
/**
 * Upcoming Events: server render. Reads the stored events (inc/events.php);
 * never calls another site while a page renders.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_line      = 'line' === ( $attributes['layout'] ?? 'cards' );
$iws_events    = iws_blocks_events_upcoming(
	array(
		'count'   => $iws_line ? 1 : (int) ( $attributes['count'] ?? 4 ),
		'program' => (string) ( $attributes['program'] ?? '' ),
		'members' => ! empty( $attributes['showMembers'] ),
	)
);
$iws_more_text = $attributes['moreText'] ?? '';
$iws_more_url  = $attributes['moreUrl'] ?? '';

if ( ! $iws_events && ( $iws_line || ! $iws_more_url ) ) {
	return;
}

if ( $iws_line ) :
	$iws_event = $iws_events[0];
	$iws_start = iws_blocks_events_time( $iws_event );
	$iws_time  = iws_blocks_events_time_label( $iws_event );
	$iws_label = $attributes['lineLabel'] ?? '';
	?>
	<p <?php echo get_block_wrapper_attributes( array( 'class' => 'is-layout-line' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
		<?php if ( $iws_label ) : ?>
			<span class="iws-events__label"><?php echo esc_html( $iws_label ); ?></span>
		<?php endif; ?>
		<a href="<?php echo esc_url( $iws_event['url'] ); ?>">
			<time datetime="<?php echo esc_attr( $iws_start->format( DATE_ATOM ) ); ?>"><?php echo esc_html( wp_date( 'D, M j', $iws_event['start'], $iws_start->getTimezone() ) ); ?></time><?php echo $iws_time ? ' · ' . esc_html( $iws_time ) : ''; ?>
			<span class="iws-events__sr"><?php echo esc_html( ': ' . $iws_event['title'] ); ?></span>
		</a>
	</p>
	<?php
	return;
endif;
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'is-layout-cards' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_events ) : ?>
		<ol class="iws-events__list">
			<?php
			foreach ( $iws_events as $iws_event ) :
				$iws_start   = iws_blocks_events_time( $iws_event );
				$iws_zone    = $iws_start->getTimezone();
				$iws_program = $iws_event['program'] ? iws_blocks_program_mark( $iws_event['program'] ) : null;
				$iws_time    = iws_blocks_events_time_label( $iws_event );
				$iws_where   = $iws_event['online'] ? __( 'Online', 'iws-blocks' ) : $iws_event['place'];
				$iws_meta    = array_filter( array( wp_date( 'l', $iws_event['start'], $iws_zone ), $iws_time, $iws_where ) );
				?>
				<li class="iws-event">
					<article class="iws-event__card">
						<div class="iws-event__top">
							<time class="iws-event__date" datetime="<?php echo esc_attr( $iws_start->format( DATE_ATOM ) ); ?>">
								<span class="iws-event__month"><?php echo esc_html( wp_date( 'M', $iws_event['start'], $iws_zone ) ); ?></span>
								<span class="iws-event__day"><?php echo esc_html( wp_date( 'j', $iws_event['start'], $iws_zone ) ); ?></span>
							</time>
							<?php echo iws_blocks_program_tile( $iws_program ? $iws_program['icon'] : 'event', 44 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
						</div>
						<?php if ( $iws_program && $iws_program['name'] !== $iws_event['title'] ) : ?>
							<p class="iws-event__program"><?php echo esc_html( $iws_program['name'] ); ?></p>
						<?php endif; ?>
						<h3 class="iws-event__title"><a href="<?php echo esc_url( $iws_event['url'] ); ?>"><?php echo esc_html( $iws_event['title'] ); ?></a></h3>
						<?php if ( $iws_meta ) : ?>
							<p class="iws-event__meta"><?php echo esc_html( implode( ' · ', $iws_meta ) ); ?></p>
						<?php endif; ?>
					</article>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
	<?php if ( $iws_more_text && $iws_more_url ) : ?>
		<p class="iws-events__more"><a href="<?php echo esc_url( $iws_more_url ); ?>"><?php echo esc_html( $iws_more_text ); ?> <span aria-hidden="true">→</span></a></p>
	<?php endif; ?>
</div>
