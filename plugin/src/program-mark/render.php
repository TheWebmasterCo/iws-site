<?php
/**
 * Program Mark: server render.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_program = iws_blocks_program_mark( $attributes['program'] ?? '' );
if ( ! $iws_program ) {
	return;
}

$iws_layout = in_array( $attributes['layout'] ?? '', array( 'tile', 'lockup', 'chip' ), true ) ? $attributes['layout'] : 'lockup';
$iws_size   = 'chip' === $iws_layout ? 32 : max( 32, min( 160, (int) ( $attributes['size'] ?? 72 ) ) );
$iws_tag    = ! empty( $attributes['linkToProgram'] ) && $iws_program['url'] ? 'a' : 'span';
$iws_href   = 'a' === $iws_tag ? ' href="' . esc_url( $iws_program['url'] ) . '"' : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'is-layout-' . $iws_layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<<?php echo $iws_tag . $iws_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed tag; URL escaped above. ?> class="iws-mark" style="--iws-mark-scale:<?php echo esc_attr( round( $iws_size / 88, 3 ) ); ?>">
		<?php echo iws_blocks_program_tile( $iws_program['icon'], $iws_size ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?>
		<?php if ( 'tile' === $iws_layout ) : ?>
			<span class="iws-mark__sr"><?php echo esc_html( $iws_program['name'] ); ?></span>
		<?php elseif ( 'chip' === $iws_layout ) : ?>
			<span class="iws-mark__name"><?php echo esc_html( $iws_program['name'] ); ?></span>
		<?php else : ?>
			<span class="iws-mark__sr"><?php echo esc_html( $iws_program['name'] ); ?></span>
			<span class="iws-mark__word" aria-hidden="true">
				<?php if ( $iws_program['top'] ) : ?>
					<span class="iws-mark__top"><?php echo esc_html( $iws_program['top'] ); ?></span>
				<?php endif; ?>
				<span class="iws-mark__main"><?php echo esc_html( $iws_program['main'] ); ?></span>
				<span class="iws-mark__bar"></span>
				<?php if ( $iws_program['bottom'] ) : ?>
					<span class="iws-mark__bottom"><?php echo esc_html( $iws_program['bottom'] ); ?></span>
				<?php endif; ?>
			</span>
		<?php endif; ?>
	</<?php echo $iws_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed tag. ?>>
</div>
