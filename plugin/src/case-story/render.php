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

// Screen readers hear whose case study the link is for.
$iws_sr = $iws_name ? '<span class="iws-story__sr">: ' . esc_html( $iws_name ) . '</span>' : '';
?>
<li <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-story' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<h3 class="iws-story__head">
		<button type="button" class="iws-story__tab" id="<?php echo esc_attr( $iws_id ); ?>-tab" aria-controls="<?php echo esc_attr( $iws_id ); ?>" aria-expanded="true" data-wp-on--click="actions.choose">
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
