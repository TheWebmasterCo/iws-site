<?php
/**
 * Pattern: Client reviews on Cream. Registered in iws-blocks.php.
 *
 * The Reviews Feed shows the reviews plugin's collection once its shortcode is
 * set in the block sidebar; until then the three cards below show. They are
 * real Google reviews from the current site. Keep the plugin's own schema
 * option off: review markup about yourself is ignored or penalized by Google.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_reviews = array(
	array( __( 'I recently joined the Big Table and it\'s worth the time and money. Loral is the real deal. She is approachable, actually gives you her personal cell phone number so you can reach out to ask questions.', 'iws-blocks' ), 'Steven M.' ),
	array( __( 'Great company! Loral and her team have changed my life!', 'iws-blocks' ), 'Nichole N.' ),
	array( __( 'Powerful wealth coaching, team and tools. Highly recommended', 'iws-blocks' ), 'Mark F.' ),
);
?>
<!-- wp:group {"anchor":"reviews","align":"full","className":"is-style-texture-contour","backgroundColor":"cream","textColor":"bedrock","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="reviews" class="wp-block-group alignfull is-style-texture-contour has-bedrock-color has-cream-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Client reviews', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'What clients are saying', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:iws/review-badge {"className":"is-style-chip"} /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:iws/reviews-feed -->
	<?php foreach ( $iws_reviews as $iws_review ) : ?>
	<!-- wp:quote {"className":"is-style-review"} -->
	<blockquote class="wp-block-quote is-style-review"><!-- wp:paragraph -->
	<p><?php echo esc_html( $iws_review[0] ); ?></p>
	<!-- /wp:paragraph --><cite><?php echo esc_html( $iws_review[1] ); ?><small><?php esc_html_e( 'Google review', 'iws-blocks' ); ?></small></cite></blockquote>
	<!-- /wp:quote -->
	<?php endforeach; ?>
	<!-- /wp:iws/reviews-feed -->
	<!-- wp:paragraph {"className":"iws-reviews-all"} -->
	<p class="iws-reviews-all"><a href="/testimonials/"><?php esc_html_e( 'Read all reviews', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
