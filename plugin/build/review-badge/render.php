<?php
/**
 * Review Badge block: server render. Reads the stored Google rating; never calls Google.
 *
 * @package IWS_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$iws_live   = iws_blocks_google_rating();
$iws_rating = $iws_live ? (float) $iws_live['rating'] : (float) ( $attributes['fallbackRating'] ?? 0 );
$iws_count  = $iws_live ? (int) $iws_live['count'] : (int) ( $attributes['fallbackCount'] ?? 0 );
$iws_url    = $iws_live && ! empty( $iws_live['url'] ) ? $iws_live['url'] : ( $attributes['fallbackUrl'] ?? '' );

if ( $iws_rating <= 0 ) {
	return;
}

$iws_rating = min( 5, max( 0, $iws_rating ) );
$iws_label  = sprintf(
	/* translators: 1: rating out of 5, 2: number of reviews. */
	__( 'Rated %1$s out of 5 from %2$s reviews on Google Maps', 'iws-blocks' ),
	number_format_i18n( $iws_rating, 1 ),
	number_format_i18n( $iws_count )
);
$iws_link  = ! empty( $attributes['linkToReviews'] ) && $iws_url;
$iws_tag   = $iws_link ? 'a' : 'span';
$iws_attrs = $iws_link ? sprintf( ' href="%s" target="_blank" rel="noopener"', esc_url( $iws_url ) ) : '';
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<<?php echo esc_html( $iws_tag ); ?> class="iws-review"<?php echo $iws_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escaped with esc_url() above. ?>>
		<span class="screen-reader-text"><?php echo esc_html( $iws_label ); ?></span>
		<span class="iws-review__g" aria-hidden="true"></span>
		<span class="iws-review__stars" style="--iws-rating:<?php echo esc_attr( $iws_rating ); ?>" aria-hidden="true"></span>
		<strong class="iws-review__rating" aria-hidden="true"><?php echo esc_html( number_format_i18n( $iws_rating, 1 ) ); ?></strong>
		<span class="iws-review__count" aria-hidden="true">
			<?php
			/* translators: %s: number of reviews. */
			echo esc_html( sprintf( _n( 'from %s review', 'from %s reviews', $iws_count, 'iws-blocks' ), number_format_i18n( $iws_count ) ) );
			?>
		</span>
		<?php // Google Maps text attribution (required when showing Places data without a map). ?>
		<span class="iws-review__source GMP-attribution">Google Maps</span>
	</<?php echo esc_html( $iws_tag ); ?>>
</div>
