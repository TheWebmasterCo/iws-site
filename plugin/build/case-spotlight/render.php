<?php
/**
 * Case Study Spotlight: server render. Stories arrive in $content, each with
 * its name button and its video panel. view.js adds is-enhanced, which lays
 * the names out as a list beside one large player.
 *
 * @package IWS_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$iws_count = 0;
foreach ( $block->parsed_block['innerBlocks'] as $iws_inner ) {
	if ( 'iws/case-story' === $iws_inner['blockName'] ) {
		++$iws_count;
	}
}
if ( ! $iws_count ) {
	return;
}

$iws_more_text = $attributes['moreText'] ?? '';
$iws_more_url  = $attributes['moreUrl'] ?? '';
$iws_wrapper   = get_block_wrapper_attributes(
	array(
		'class'               => 'iws-spot',
		'data-wp-interactive' => 'iws/case-spotlight',
		'data-wp-init'        => 'callbacks.init',
		'data-wp-watch'       => 'callbacks.sync',
	)
);
?>
<div <?php echo $iws_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?> <?php echo wp_interactivity_data_wp_context( array( 'active' => 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes context JSON. ?>>
	<ul class="iws-spot__list" style="--iws-spot-count:<?php echo (int) $iws_count; ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
	</ul>
	<?php if ( $iws_more_text && $iws_more_url ) : ?>
		<p class="iws-spot__more"><a href="<?php echo esc_url( $iws_more_url ); ?>"><?php echo esc_html( $iws_more_text ); ?> <span aria-hidden="true">→</span></a></p>
	<?php endif; ?>
</div>
