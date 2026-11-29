<?php
/**
 * Team Diagram block: server render.
 *
 * Semantic first: a <figure> with the hub as a paragraph and the specialists as
 * a real list. The connecting lines are decorative SVG, hidden from assistive tech.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_nodes = array_values(
	array_filter(
		(array) ( $attributes['nodes'] ?? array() ),
		fn( $n ) => ! empty( $n['title'] )
	)
);
$iws_count = count( $iws_nodes );
if ( $iws_count < 1 ) {
	return;
}

// Same math as geometry.js: spread nodes evenly, starting top-left.
$iws_step   = 360 / $iws_count;
$iws_start  = -90 - $iws_step / 2;
$iws_angles = array();
for ( $iws_i = 0; $iws_i < $iws_count; $iws_i++ ) {
	$iws_angles[] = (int) round( $iws_start + $iws_step * $iws_i );
}

$iws_hub_title = $attributes['hubTitle'] ?? '';
$iws_hub_text  = $attributes['hubText'] ?? '';
$iws_caption   = $attributes['caption'] ?? '';
?>
<figure <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-team' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<div class="iws-team__stage">
		<svg class="iws-team__lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
			<?php foreach ( $iws_angles as $iws_deg ) : ?>
				<?php $iws_rad = deg2rad( $iws_deg ); ?>
				<line x1="50" y1="50" x2="<?php echo esc_attr( round( 50 + 40 * cos( $iws_rad ), 2 ) ); ?>" y2="<?php echo esc_attr( round( 50 + 38 * sin( $iws_rad ), 2 ) ); ?>" vector-effect="non-scaling-stroke"></line>
			<?php endforeach; ?>
		</svg>
		<?php if ( $iws_hub_title || $iws_hub_text ) : ?>
			<p class="iws-team__hub">
				<?php if ( $iws_hub_title ) : ?>
					<strong><?php echo wp_kses_post( $iws_hub_title ); ?></strong>
				<?php endif; ?>
				<?php if ( $iws_hub_text ) : ?>
					<span><?php echo wp_kses_post( $iws_hub_text ); ?></span>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<ul class="iws-team__nodes">
			<?php foreach ( $iws_nodes as $iws_i => $iws_node ) : ?>
				<li style="--iws-a:<?php echo (int) $iws_angles[ $iws_i ]; ?>deg">
					<strong><?php echo esc_html( $iws_node['title'] ); ?></strong>
					<?php if ( ! empty( $iws_node['sub'] ) ) : ?>
						<span><?php echo esc_html( $iws_node['sub'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php if ( $iws_caption ) : ?>
		<figcaption class="iws-team__caption"><?php echo wp_kses_post( $iws_caption ); ?></figcaption>
	<?php endif; ?>
</figure>
