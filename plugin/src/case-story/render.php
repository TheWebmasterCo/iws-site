<?php
/**
 * Case Study Story: server render. The name is a heading that holds the
 * button choosing this story; the video and link sit in the panel. Every
 * panel is in the HTML, so all stories can be read without JavaScript.
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_name      = $attributes['name'] ?? '';
$iws_role      = $attributes['role'] ?? '';
$iws_summary   = $attributes['summary'] ?? '';
$iws_link_text = $attributes['linkText'] ?? '';
$iws_link_url  = $attributes['linkUrl'] ?? '';
$iws_id        = wp_unique_id( 'iws-story-' );

// Thumbnail for the reel style: the poster of the story's first video.
$iws_thumb = '';
foreach ( $block->parsed_block['innerBlocks'] as $iws_inner ) {
	if ( 'iws/lite-video' !== $iws_inner['blockName'] ) {
		continue;
	}
	$iws_v = $iws_inner['attrs'];
	if ( ! empty( $iws_v['posterId'] ) ) {
		$iws_thumb = wp_get_attachment_image(
			(int) $iws_v['posterId'],
			'medium_large',
			false,
			array(
				'alt'     => '',
				'loading' => 'lazy',
				'sizes'   => '(max-width: 781px) 45vw, 320px',
			)
		);
	}
	if ( ! $iws_thumb ) {
		$iws_parsed = iws_blocks_parse_video_url( $iws_v['url'] ?? '' );
		$iws_src    = ! empty( $iws_v['posterUrl'] ) ? $iws_v['posterUrl'] : ( $iws_parsed ? iws_blocks_video_fallback_poster( $iws_parsed ) : '' );
		if ( $iws_src ) {
			$iws_thumb = sprintf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $iws_src ) );
		}
	}
	break;
}

// Screen readers hear whose case study the link is for.
$iws_sr = $iws_name ? '<span class="iws-story__sr">: ' . esc_html( $iws_name ) . '</span>' : '';
?>
<li <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-story' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<h3 class="iws-story__head">
		<button type="button" class="iws-story__tab" id="<?php echo esc_attr( $iws_id ); ?>-tab" aria-controls="<?php echo esc_attr( $iws_id ); ?>" aria-expanded="true" data-wp-on--click="actions.choose">
			<?php if ( $iws_thumb ) : ?>
				<span class="iws-story__thumb" aria-hidden="true"><?php echo $iws_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core image markup or escaped above. ?><span class="iws-story__play"></span></span>
			<?php endif; ?>
			<?php if ( $iws_role ) : ?>
				<span class="iws-story__role"><?php echo esc_html( $iws_role ); ?></span>
			<?php endif; ?>
			<span class="iws-story__name"><?php echo esc_html( $iws_name ); ?></span>
			<?php if ( $iws_summary ) : ?>
				<span class="iws-story__summary"><?php echo esc_html( $iws_summary ); ?></span>
			<?php endif; ?>
		</button>
	</h3>
	<div class="iws-story__panel" id="<?php echo esc_attr( $iws_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $iws_id ); ?>-tab">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		<?php if ( $iws_link_text && $iws_link_url ) : ?>
			<p class="iws-story__more"><a href="<?php echo esc_url( $iws_link_url ); ?>"><?php echo esc_html( $iws_link_text ); ?><?php echo $iws_sr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> <span aria-hidden="true">→</span></a></p>
		<?php endif; ?>
	</div>
</li>
