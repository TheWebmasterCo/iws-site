<?php
/**
 * Pattern: Client proof, placed under the hero. Registered in iws-blocks.php.
 *
 * One section for everything clients say: Alex Ford's testimonial video and a
 * line from it, beside the Google rating and reviews. Set his video's URL in
 * the block sidebar; the poster comes from `wp iws media`. The
 * Reviews Feed shows the reviews plugin's collection once its shortcode is
 * set; until then the three real Google reviews below show. Keep the
 * plugin's own schema option off.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

// Featured: Alex Ford, Big Table member (approved by the owner, 2026-12-16).
// The URL is a placeholder until his video's link is set in the block sidebar.
$iws_video  = array(
	'url'    => 'https://vimeo.com/388363824',
	'title'  => 'Alex Ford',
	'kicker' => __( 'Big Table member', 'iws-blocks' ),
);
$iws_poster = iws_blocks_seed_media( 'alex-ford-poster' );
if ( $iws_poster ) {
	$iws_video['posterId']  = $iws_poster['id'];
	$iws_video['posterUrl'] = $iws_poster['url'];
}
$iws_reviews = array(
	array( __( 'I recently joined the Big Table and it\'s worth the time and money. Loral is the real deal. She is approachable, actually gives you her personal cell phone number so you can reach out to ask questions.', 'iws-blocks' ), 'Steven M.' ),
	array( __( 'Great company! Loral and her team have changed my life!', 'iws-blocks' ), 'Nichole N.' ),
	array( __( 'Powerful wealth coaching, team and tools. Highly recommended', 'iws-blocks' ), 'Mark F.' ),
);
?>
<!-- wp:group {"anchor":"proof","align":"full","className":"is-style-section-parchment","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"36px"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="proof" class="wp-block-group alignfull is-style-section-parchment" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Client stories', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'What clients are saying', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:iws/review-badge {"className":"is-style-chip"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"48px","top":"40px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"58%","style":{"spacing":{"blockGap":"20px"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
			<!-- wp:iws/lite-video <?php echo iws_blocks_attrs( $iws_video ); ?> /-->
			<!-- wp:paragraph {"className":"is-style-pull"} -->
			<p class="is-style-pull"><?php esc_html_e( '“I was trapped in a cycle that was inescapable… I’m grateful for Loral.”', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"iws-reviews-all is-start"} -->
			<p class="iws-reviews-all is-start"><a href="/case-studies/"><?php esc_html_e( 'See more client stories', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"42%","style":{"spacing":{"blockGap":"20px"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:iws/reviews-feed {"className":"is-compact"} -->
			<?php foreach ( $iws_reviews as $iws_review ) : ?>
			<!-- wp:quote {"className":"is-style-review"} -->
			<blockquote class="wp-block-quote is-style-review"><!-- wp:paragraph -->
			<p><?php echo esc_html( $iws_review[0] ); ?></p>
			<!-- /wp:paragraph --><cite><?php echo esc_html( $iws_review[1] ); ?><small><?php esc_html_e( 'Google review', 'iws-blocks' ); ?></small></cite></blockquote>
			<!-- /wp:quote -->
			<?php endforeach; ?>
			<!-- /wp:iws/reviews-feed -->
			<!-- wp:paragraph {"className":"iws-reviews-all is-start"} -->
			<p class="iws-reviews-all is-start"><a href="/testimonials/"><?php esc_html_e( 'Read all reviews', 'iws-blocks' ); ?> <span aria-hidden="true">→</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
