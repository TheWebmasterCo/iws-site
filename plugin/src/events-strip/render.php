<?php
/**
 * Calendar Strip: server render. Reads the stored events (inc/events.php);
 * never calls another site while a page renders.
 *
 * A "This week" button opens the next seven days of live sessions (or, in a
 * quiet week, the next few), and the next public event sits beside it. The
 * list is always in the HTML, hidden until opened, so it reads without
 * JavaScript tools and crawlers still see it.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_count    = max( 2, min( 10, (int) ( $attributes['count'] ?? 6 ) ) );
$iws_members  = ! empty( $attributes['showMembers'] );
$iws_more_txt = (string) ( $attributes['moreText'] ?? '' );
$iws_more_url = (string) ( $attributes['moreUrl'] ?? '/events/' );
$iws_now      = time();

$iws_all = iws_blocks_events_upcoming(
	array(
		'count'   => 20,
		'members' => true,
	)
);

// The list: this week's events, or the next few when the week is quiet.
$iws_list = array();
foreach ( $iws_all as $iws_event ) {
	if ( ! $iws_members && $iws_event['members'] ) {
		continue;
	}
	$iws_list[] = $iws_event;
}
$iws_week      = array_values(
	array_filter(
		$iws_list,
		static function ( $event ) use ( $iws_now ) {
			return $event['start'] < $iws_now + WEEK_IN_SECONDS;
		}
	)
);
$iws_this_week = (bool) $iws_week;
$iws_list      = array_slice( $iws_this_week ? $iws_week : $iws_list, 0, $iws_this_week ? $iws_count : 4 );

// Beside the button: the next event everyone can join.
$iws_next = null;
foreach ( $iws_all as $iws_event ) {
	if ( ! $iws_event['members'] ) {
		$iws_next = $iws_event;
		break;
	}
}

$iws_button  = $iws_this_week ? ( $attributes['buttonText'] ?? '' ) : __( 'Calendar', 'iws-blocks' );
$iws_heading = $iws_this_week ? ( $attributes['heading'] ?? '' ) : __( 'Coming up', 'iws-blocks' );
$iws_panel   = wp_unique_id( 'iws-estrip-' );

wp_interactivity_state( 'iws/events-strip', array() );

$iws_wrapper = get_block_wrapper_attributes(
	array(
		'class'               => 'iws-estrip',
		'data-wp-interactive' => 'iws/events-strip',
	)
);

$iws_context = array(
	'open'    => false,
	'byHover' => false,
);

$iws_cal_icon = '<svg class="iws-estrip__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>';
?>
<div <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>
	data-wp-on-document--keydown="callbacks.onKeydown"
	data-wp-on-document--click="callbacks.onDocumentClick"
	data-wp-on--mouseenter="actions.stay"
	data-wp-on--mouseleave="actions.hoverOut"
	data-wp-class--is-open="context.open">
	<?php if ( $iws_list ) : ?>
		<button type="button" class="iws-estrip__toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $iws_panel ); ?>"
			data-wp-bind--aria-expanded="context.open"
			data-wp-on--click="actions.toggle"
			data-wp-on--mouseenter="actions.hoverIn">
			<?php echo $iws_cal_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
			<span><?php echo esc_html( $iws_button ); ?></span>
			<svg class="iws-estrip__chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
		</button>
	<?php else : ?>
		<a class="iws-estrip__toggle" href="<?php echo esc_url( $iws_more_url ); ?>">
			<?php echo $iws_cal_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
			<span><?php esc_html_e( 'Calendar', 'iws-blocks' ); ?></span>
		</a>
	<?php endif; ?>

	<?php
	if ( $iws_next ) :
		$iws_start = iws_blocks_events_time( $iws_next );
		$iws_time  = iws_blocks_events_time_label( $iws_next );
		$iws_live  = $iws_next['start'] <= $iws_now;
		$iws_label = $iws_live ? ( $attributes['liveLabel'] ?? '' ) : ( $attributes['nextLabel'] ?? '' );
		?>
		<a class="iws-estrip__next<?php echo $iws_live ? ' is-live' : ''; ?>" href="<?php echo esc_url( $iws_next['url'] ? $iws_next['url'] : $iws_more_url ); ?>">
			<span class="iws-estrip__dot" aria-hidden="true"></span>
			<?php if ( $iws_label ) : ?>
				<span class="iws-estrip__label"><?php echo esc_html( $iws_label ); ?><span class="screen-reader-text">:</span></span>
			<?php endif; ?>
			<span class="iws-estrip__what"><strong><?php echo esc_html( $iws_next['title'] ); ?></strong><span class="iws-estrip__when"> · <time datetime="<?php echo esc_attr( $iws_start->format( DATE_ATOM ) ); ?>"><span class="iws-estrip__day"><?php echo esc_html( wp_date( 'D, M j', $iws_next['start'], $iws_start->getTimezone() ) ); ?></span><span class="iws-estrip__day-short"><?php echo esc_html( wp_date( 'D', $iws_next['start'], $iws_start->getTimezone() ) ); ?></span></time><?php echo $iws_time ? ' · ' . esc_html( $iws_time ) : ''; ?></span></span>
		</a>
	<?php endif; ?>

	<?php if ( $iws_list ) : ?>
		<div id="<?php echo esc_attr( $iws_panel ); ?>" class="iws-estrip__panel" hidden data-wp-bind--hidden="!context.open">
			<p class="iws-estrip__head"><?php echo esc_html( $iws_heading ); ?></p>
			<ol class="iws-estrip__list">
				<?php
				foreach ( $iws_list as $iws_event ) :
					$iws_start = iws_blocks_events_time( $iws_event );
					$iws_zone  = $iws_start->getTimezone();
					$iws_time  = iws_blocks_events_time_label( $iws_event );
					$iws_where = $iws_event['online'] ? __( 'Online', 'iws-blocks' ) : $iws_event['place'];
					$iws_meta  = array_filter( array( $iws_time, $iws_where ) );
					?>
					<li>
						<a class="iws-estrip__item" href="<?php echo esc_url( $iws_event['url'] ? $iws_event['url'] : $iws_more_url ); ?>">
							<time class="iws-estrip__date" datetime="<?php echo esc_attr( $iws_start->format( DATE_ATOM ) ); ?>">
								<span class="iws-estrip__dow"><?php echo esc_html( wp_date( 'D', $iws_event['start'], $iws_zone ) ); ?></span>
								<span class="iws-estrip__num"><?php echo esc_html( wp_date( 'j', $iws_event['start'], $iws_zone ) ); ?></span>
								<span class="screen-reader-text"><?php echo esc_html( wp_date( 'F', $iws_event['start'], $iws_zone ) ); ?></span>
							</time>
							<span class="iws-estrip__body">
								<span class="iws-estrip__title"><?php echo esc_html( $iws_event['title'] ); ?></span>
								<?php if ( $iws_meta ) : ?>
									<span class="iws-estrip__meta"><?php echo esc_html( implode( ' · ', $iws_meta ) ); ?></span>
								<?php endif; ?>
							</span>
							<?php if ( $iws_event['members'] ) : ?>
								<span class="iws-estrip__tag"><?php esc_html_e( 'Big Table members', 'iws-blocks' ); ?></span>
							<?php elseif ( $iws_next && $iws_event['id'] === $iws_next['id'] && $iws_event['start'] === $iws_next['start'] ) : ?>
								<span class="iws-estrip__tag is-next"><?php echo $iws_next['start'] <= $iws_now ? esc_html( $attributes['liveLabel'] ?? '' ) : esc_html__( 'Next', 'iws-blocks' ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php if ( $iws_more_txt && $iws_more_url ) : ?>
				<a class="iws-estrip__more" href="<?php echo esc_url( $iws_more_url ); ?>"><?php echo esc_html( $iws_more_txt ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
