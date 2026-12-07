<?php
/**
 * Testimonial Slider: member stories from the Testimonial records.
 *
 * Every story is in the HTML as a figure + blockquote, so it reads in order with
 * CSS or JavaScript off; the arrows only scroll the list. No review or rating
 * schema: Google ignores self-serving reviews on a business's own site.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_source = $attributes['source'] ?? 'all';
$iws_max    = max( 1, min( 12, (int) ( $attributes['max'] ?? 6 ) ) );
$iws_ids    = array_values( array_filter( array_map( 'absint', (array) ( $attributes['ids'] ?? array() ) ) ) );

$iws_args = array(
	'post_type'           => 'iws_testimonial',
	'post_status'         => 'publish',
	'posts_per_page'      => 'program' === $iws_source ? 100 : $iws_max,
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
if ( 'picked' === $iws_source ) {
	if ( ! $iws_ids ) {
		return;
	}
	$iws_args['post__in']       = $iws_ids;
	$iws_args['orderby']        = 'post__in';
	$iws_args['posts_per_page'] = count( $iws_ids );
}

$iws_posts = get_posts( $iws_args );

if ( 'program' === $iws_source ) {
	$iws_program = (int) ( $attributes['program'] ?? 0 );
	$iws_posts   = array_slice(
		array_values(
			array_filter(
				$iws_posts,
				function ( $p ) use ( $iws_program ) {
					return in_array( $iws_program, array_map( 'intval', (array) get_post_meta( $p->ID, 'iws_programs', true ) ), true );
				}
			)
		),
		0,
		$iws_max
	);
}

// A story needs at least a quote or a video.
$iws_posts = array_values(
	array_filter(
		$iws_posts,
		function ( $p ) {
			return '' !== trim( (string) get_post_meta( $p->ID, 'iws_quote', true ), " \t\n\r\0\x0B" ) || '' !== (string) get_post_meta( $p->ID, 'iws_video', true );
		}
	)
);
if ( ! $iws_posts ) {
	return;
}

$iws_count   = count( $iws_posts );
$iws_label   = '' !== trim( (string) ( $attributes['label'] ?? '' ), " \t\n\r\0\x0B" ) ? $attributes['label'] : __( 'Member stories', 'iws-blocks' );
$iws_wrapper = get_block_wrapper_attributes(
	array(
		'aria-label'              => $iws_label,
		'aria-roledescription'    => __( 'carousel', 'iws-blocks' ),
		'data-wp-interactive'     => 'iws/testimonial-slider',
		'data-wp-init'            => 'callbacks.init',
		'data-wp-class--is-ready' => 'context.ready',
	)
);
$iws_context = array(
	'ready'   => false,
	'atStart' => true,
	'atEnd'   => $iws_count < 2,
);
?>
<section <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( $iws_context ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>>
	<?php if ( $iws_count > 1 ) : ?>
		<div class="iws-ts__controls" hidden data-wp-bind--hidden="!context.ready">
			<button type="button" class="iws-ts__arrow is-prev" data-wp-on--click="actions.prev" data-wp-bind--disabled="context.atStart">
				<span class="screen-reader-text"><?php esc_html_e( 'Previous story', 'iws-blocks' ); ?></span>
			</button>
			<button type="button" class="iws-ts__arrow is-next" data-wp-on--click="actions.next" data-wp-bind--disabled="context.atEnd">
				<span class="screen-reader-text"><?php esc_html_e( 'Next story', 'iws-blocks' ); ?></span>
			</button>
		</div>
	<?php endif; ?>
	<ul class="iws-ts__track" data-wp-on-async--scroll="callbacks.sync">
		<?php
		foreach ( $iws_posts as $iws_i => $iws_post ) :
			$iws_name   = get_the_title( $iws_post );
			$iws_role   = (string) get_post_meta( $iws_post->ID, 'iws_role', true );
			$iws_quote  = (string) get_post_meta( $iws_post->ID, 'iws_quote', true );
			$iws_result = (string) get_post_meta( $iws_post->ID, 'iws_result', true );
			$iws_url    = (string) get_post_meta( $iws_post->ID, 'iws_video', true );
			$iws_video  = '';
			if ( $iws_url && function_exists( 'iws_blocks_parse_video_url' ) && iws_blocks_parse_video_url( $iws_url ) ) {
				$iws_vattrs = array(
					/* translators: %s: person's name. */
					'title' => sprintf( __( '%s’s story', 'iws-blocks' ), $iws_name ),
					'url'   => $iws_url,
				);
				if ( has_post_thumbnail( $iws_post ) ) {
					$iws_vattrs['posterId'] = (int) get_post_thumbnail_id( $iws_post );
				}
				$iws_video = render_block(
					array(
						'blockName'    => 'iws/lite-video',
						'attrs'        => $iws_vattrs,
						'innerBlocks'  => array(),
						'innerHTML'    => '',
						'innerContent' => array(),
					)
				);
			}
			$iws_photo = ( ! $iws_video && has_post_thumbnail( $iws_post ) )
				? get_the_post_thumbnail(
					$iws_post,
					'thumbnail',
					array(
						'class'   => 'iws-ts__photo',
						'alt'     => '',
						'loading' => 'lazy',
					)
				)
				: '';
			?>
			<li class="iws-ts__slide" aria-roledescription="<?php esc_attr_e( 'slide', 'iws-blocks' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total. */ __( '%1$d of %2$d', 'iws-blocks' ), $iws_i + 1, $iws_count ) ); ?>">
				<figure class="iws-ts__card<?php echo $iws_video ? ' has-video' : ''; ?>">
					<?php echo $iws_video; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by the Lite Video block, which escapes its output. ?>
					<?php if ( $iws_result ) : ?>
						<p class="iws-ts__result"><?php echo esc_html( $iws_result ); ?></p>
					<?php endif; ?>
					<?php if ( $iws_quote ) : ?>
						<blockquote class="iws-ts__quote"><?php echo wp_kses_post( wpautop( $iws_quote ) ); ?></blockquote>
					<?php endif; ?>
					<figcaption class="iws-ts__who">
						<?php echo $iws_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- From get_the_post_thumbnail(). ?>
						<span>
							<cite class="iws-ts__name"><?php echo esc_html( $iws_name ); ?></cite>
							<?php if ( $iws_role ) : ?>
								<span class="iws-ts__role"><?php echo esc_html( $iws_role ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
