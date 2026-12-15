<?php
/**
 * Lite Video block: poster + play button; the iframe loads only on click.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_video = iws_blocks_parse_video_url( $attributes['url'] ?? '' );
if ( ! $iws_video ) {
	return;
}

$iws_title  = $attributes['title'] ?? '';
$iws_kicker = $attributes['kicker'] ?? '';
$iws_chip   = $attributes['chip'] ?? '';
$iws_label  = $iws_title
	/* translators: %s: video title. */
	? sprintf( __( 'Play video: %s', 'iws-blocks' ), $iws_title )
	: __( 'Play video', 'iws-blocks' );

$iws_poster = '';
if ( ! empty( $attributes['posterId'] ) ) {
	$iws_poster = wp_get_attachment_image(
		(int) $attributes['posterId'],
		'large',
		false,
		array(
			'class'   => 'iws-video__poster',
			'alt'     => '',
			'loading' => 'lazy',
			'sizes'   => '(max-width: 1024px) 100vw, 1024px',
		)
	);
} else {
	$iws_fallback = iws_blocks_video_fallback_poster( $iws_video );
	if ( $iws_fallback ) {
		$iws_poster = sprintf(
			'<img class="iws-video__poster" src="%s" alt="" loading="lazy" decoding="async" width="480" height="360">',
			esc_url( $iws_fallback )
		);
	}
}

$iws_wrapper = get_block_wrapper_attributes(
	array(
		'class'                      => ! empty( $attributes['framed'] ) ? 'is-framed' : '',
		'data-wp-interactive'        => 'iws/lite-video',
		// A Case Study Carousel stops a video that leaves the middle.
		'data-wp-on--iws-video-stop' => 'actions.stop',
	)
);
$iws_context = array(
	'src'       => iws_blocks_video_embed_url( $iws_video ),
	'activeSrc' => null,
);
?>
<div <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>>
	<div class="iws-video__stage">
		<button type="button" class="iws-video__facade" aria-label="<?php echo esc_attr( $iws_label ); ?>" data-wp-on--click="actions.play" data-wp-bind--hidden="context.activeSrc">
			<?php echo $iws_poster; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from wp_get_attachment_image() or escaped above. ?>
			<span class="iws-video__play" aria-hidden="true"></span>
			<?php if ( $iws_kicker || $iws_title ) : ?>
				<span class="iws-video__cap" aria-hidden="true">
					<?php if ( $iws_kicker ) : ?>
						<span class="iws-video__kicker"><?php echo esc_html( $iws_kicker ); ?></span>
					<?php endif; ?>
					<?php if ( $iws_title ) : ?>
						<b><?php echo esc_html( $iws_title ); ?></b>
					<?php endif; ?>
				</span>
			<?php endif; ?>
		</button>
		<?php if ( $iws_chip ) : ?>
			<span class="iws-video__chip" data-wp-bind--hidden="context.activeSrc"><i aria-hidden="true"></i><?php echo esc_html( $iws_chip ); ?></span>
		<?php endif; ?>
		<iframe
			class="iws-video__player"
			title="<?php echo esc_attr( $iws_title ? $iws_title : __( 'Video player', 'iws-blocks' ) ); ?>"
			allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
			allowfullscreen
			hidden
			data-wp-bind--hidden="!context.activeSrc"
			data-wp-bind--src="context.activeSrc"
			data-wp-watch="callbacks.focusPlayer"
		></iframe>
	</div>
	<noscript><a href="<?php echo esc_url( $attributes['url'] ); ?>"><?php echo esc_html( $iws_title ? $iws_title : __( 'Watch the video', 'iws-blocks' ) ); ?></a></noscript>
</div>
