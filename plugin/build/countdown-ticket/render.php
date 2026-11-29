<?php
/**
 * Countdown Ticket block: server render.
 *
 * The server prints the current count so the page reads correctly without
 * JavaScript; view.js recalculates on load so cached pages never show a stale
 * count, and flips to the closed text after the deadline.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_deadline = null;
if ( ! empty( $attributes['deadline'] ) ) {
	try {
		$iws_deadline = new DateTimeImmutable( $attributes['deadline'], wp_timezone() );
	} catch ( Exception $e ) {
		$iws_deadline = null;
	}
}

$iws_seconds = $iws_deadline ? $iws_deadline->getTimestamp() - time() : 0;
$iws_days    = $iws_seconds > 0 ? (int) ceil( $iws_seconds / DAY_IN_SECONDS ) : 0;
$iws_closed  = $iws_deadline && $iws_seconds <= 0;
$iws_facts   = array_filter( (array) ( $attributes['facts'] ?? array() ), fn( $f ) => ! empty( $f['label'] ) || ! empty( $f['value'] ) );

$iws_context = array(
	'deadline' => $iws_deadline ? $iws_deadline->format( DATE_ATOM ) : '',
	'days'     => $iws_days,
	'closed'   => $iws_closed,
	'one'      => __( 'day left', 'iws-blocks' ),
	'many'     => __( 'days left', 'iws-blocks' ),
	'unit'     => _n( 'day left', 'days left', max( 1, $iws_days ), 'iws-blocks' ),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-ticket' . ( $iws_closed ? ' is-closed' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> data-wp-interactive="iws/countdown" <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?> data-wp-init="callbacks.tick" data-wp-class--is-closed="context.closed">
	<div class="iws-ticket__main">
		<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
			<p class="iws-ticket__eyebrow"><?php echo wp_kses_post( $attributes['eyebrow'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['amount'] ) ) : ?>
			<p class="iws-ticket__amount"><?php echo wp_kses_post( $attributes['amount'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['amountLabel'] ) ) : ?>
			<p class="iws-ticket__amount-label"><?php echo wp_kses_post( $attributes['amountLabel'] ); ?></p>
		<?php endif; ?>
		<?php if ( $iws_facts ) : ?>
			<dl class="iws-ticket__facts">
				<?php foreach ( $iws_facts as $iws_fact ) : ?>
					<div>
						<dt><?php echo esc_html( $iws_fact['label'] ?? '' ); ?></dt>
						<dd><?php echo esc_html( $iws_fact['value'] ?? '' ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>
	<?php if ( $iws_deadline ) : ?>
		<p class="iws-ticket__stub">
			<span class="iws-ticket__open" data-wp-bind--hidden="context.closed" <?php echo $iws_closed ? 'hidden' : ''; ?>>
				<strong class="iws-ticket__days" data-wp-text="context.days"><?php echo (int) $iws_days; ?></strong>
				<span class="iws-ticket__unit" data-wp-text="context.unit"><?php echo esc_html( $iws_context['unit'] ); ?></span>
				<span class="iws-ticket__date">
					<?php
					printf(
						/* translators: %s: deadline date. */
						esc_html__( 'Deadline %s', 'iws-blocks' ),
						'<time datetime="' . esc_attr( $iws_deadline->format( DATE_ATOM ) ) . '">' . esc_html( wp_date( get_option( 'date_format' ), $iws_deadline->getTimestamp() ) ) . '</time>'
					);
					?>
				</span>
			</span>
			<strong class="iws-ticket__closed" data-wp-bind--hidden="!context.closed" <?php echo $iws_closed ? '' : 'hidden'; ?>><?php echo esc_html( $attributes['closedText'] ?? '' ); ?></strong>
		</p>
	<?php endif; ?>
</div>
