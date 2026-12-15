<?php
/**
 * Pillar block: server render. Text arrives in $content; the step strip comes
 * from the parent Pillar Sequence through block context (inc/pillars.php).
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_icon    = $attributes['icon'] ?? 'make';
$iws_label   = $attributes['label'] ?? '';
$iws_title   = $attributes['title'] ?? '';
$iws_summary = $attributes['summary'] ?? '';
$iws_steps   = $block->context['iws/pillarSteps'] ?? array();
$iws_index   = (int) ( $block->context['iws/pillarIndex'] ?? 0 );
$iws_total   = count( $iws_steps );
$iws_strip   = ! empty( $block->context['iws/pillarShowSteps'] ) && $iws_total > 1;
// No label: the step number stands in, small, above the title.
if ( '' === $iws_label && $iws_total > 1 ) {
	$iws_label = sprintf( '%02d', $iws_index + 1 );
}
$iws_wrapper = array( 'class' => 'iws-pillar' );
if ( ! empty( $attributes['anchor'] ) ) {
	$iws_wrapper['id'] = $attributes['anchor'];
}
?>
<li <?php echo get_block_wrapper_attributes( $iws_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_strip ) : ?>
		<nav class="iws-pillar__steps" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: this step, 2: number of steps. */ __( 'Step %1$d of %2$d', 'iws-blocks' ), $iws_index + 1, $iws_total ) ); ?>">
			<ol>
				<?php foreach ( $iws_steps as $iws_i => $iws_step ) : ?>
					<?php
					$iws_state = $iws_i === $iws_index ? 'is-current' : ( $iws_i < $iws_index ? 'is-done' : '' );
					$iws_text  = sprintf( '%02d', $iws_i + 1 ) . ' ' . $iws_step['short'];
					?>
					<li class="<?php echo esc_attr( $iws_state ); ?>">
						<?php if ( $iws_step['anchor'] && $iws_i !== $iws_index ) : ?>
							<a href="#<?php echo esc_attr( $iws_step['anchor'] ); ?>"><?php echo iws_blocks_pillar_icon( $iws_step['icon'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?><span><?php echo esc_html( $iws_text ); ?></span></a>
						<?php else : ?>
							<span aria-current="step"><?php echo iws_blocks_pillar_icon( $iws_step['icon'], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?><span><?php echo esc_html( $iws_text ); ?></span></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</nav>
	<?php endif; ?>
	<div class="iws-pillar__inner">
		<div class="iws-pillar__head">
			<div class="iws-pillar__emblem"><?php echo iws_blocks_pillar_icon( $iws_icon, 92 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed SVG markup. ?></div>
			<div class="iws-pillar__words">
				<?php if ( $iws_label ) : ?>
					<p class="iws-pillar__label"><?php echo wp_kses_post( $iws_label ); ?></p>
				<?php endif; ?>
				<?php if ( $iws_title ) : ?>
					<h3 class="iws-pillar__title"><?php echo wp_kses_post( $iws_title ); ?></h3>
				<?php endif; ?>
				<?php if ( $iws_summary ) : ?>
					<p class="iws-pillar__summary"><?php echo wp_kses_post( $iws_summary ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="iws-pillar__body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?></div>
	</div>
</li>
