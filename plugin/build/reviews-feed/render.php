<?php
/**
 * Reviews Feed: the plugin's shortcode when it's available, else the fallback
 * cards placed inside the block ($content). Never prints review schema: the
 * reviews plugin's own schema option must stay off (self-serving reviews).
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (fallback cards).
 */

defined( 'ABSPATH' ) || exit;

$iws_feed      = '';
$iws_shortcode = trim( $attributes['shortcode'] ?? '' );
if ( preg_match( '/^\[([a-z0-9_-]+)[^\]]*\]$/i', $iws_shortcode, $iws_match ) && shortcode_exists( $iws_match[1] ) ) {
	$iws_feed = do_shortcode( $iws_shortcode );
}
$iws_live = '' !== trim( wp_strip_all_tags( $iws_feed, true ) ) || false !== strpos( $iws_feed, '<img' );

// Fallback cards: a round initials badge before each reviewer's name, standing
// in for the photo the reviews plugin shows once it's connected.
if ( ! $iws_live ) {
	$content = (string) preg_replace_callback(
		'/<cite>([^<]+)/',
		static function ( $m ) {
			$initials = '';
			foreach ( preg_split( '/\s+/', trim( wp_strip_all_tags( $m[1] ) ) ) as $part ) {
				$initials .= mb_substr( $part, 0, 1 );
			}
			return '<cite><span class="iws-reviews__avatar" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( $initials, 0, 2 ) ) ) . '</span>' . $m[1];
		},
		$content
	);
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-reviews' . ( $iws_live ? ' is-live' : ' is-fallback' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php echo $iws_live ? $iws_feed : $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output, or rendered inner blocks. ?>
</div>
