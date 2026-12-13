<?php
/**
 * Title: Latest content (podcast + articles)
 * Slug: iws/latest-content
 * Categories: iws-sections, query
 * Keywords: latest, posts, podcast, articles, blog, learn
 * Description: Cream section with the three latest podcast episodes and the three latest articles, each row linking to its full list.
 *
 * Podcast episodes are queried as the "podcast" post type, which the content
 * import brings over from the live site; until then that row shows nothing.
 *
 * @package IWS
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"40px"}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull is-style-section-cream" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'Learn', 'iws' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Latest from Loral', 'iws' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"iws-latest-row","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group iws-latest-row">
		<!-- wp:group {"className":"iws-latest-row__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group iws-latest-row__head">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo wp_kses_post( __( 'Real Money Talks <span class="iws-latest-row__kind">Podcast</span>', 'iws' ) ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"iws-latest-row__all"} -->
			<p class="iws-latest-row__all"><a href="/podcast/"><?php esc_html_e( 'All episodes', 'iws' ); ?> <span aria-hidden="true">→</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:query {"queryId":21,"query":{"perPage":3,"pages":0,"offset":0,"postType":"podcast","order":"desc","orderBy":"date","inherit":false},"className":"iws-latest-row__query"} -->
		<div class="wp-block-query iws-latest-row__query">
			<!-- wp:post-template {"className":"iws-media-cards","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"medium_large","style":{"border":{"radius":"10px"}}} /-->
				<!-- wp:paragraph {"className":"iws-media-cards__meta"} -->
				<p class="iws-media-cards__meta"><?php esc_html_e( 'Listen · Ask Loral', 'iws' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:post-title {"level":4,"isLink":true,"className":"iws-media-cards__title"} /-->
			<!-- /wp:post-template -->
			<!-- wp:query-no-results -->
				<!-- wp:paragraph -->
				<p><a href="/podcast/"><?php esc_html_e( 'Listen to every episode on the podcast page', 'iws' ); ?> <span aria-hidden="true">→</span></a></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"iws-latest-row","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group iws-latest-row">
		<!-- wp:group {"className":"iws-latest-row__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group iws-latest-row__head">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Articles & News', 'iws' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"iws-latest-row__all"} -->
			<p class="iws-latest-row__all"><a href="/blog/"><?php esc_html_e( 'All articles', 'iws' ); ?> <span aria-hidden="true">→</span></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:query {"queryId":22,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"exclude"},"className":"iws-latest-row__query"} -->
		<div class="wp-block-query iws-latest-row__query">
			<!-- wp:post-template {"className":"iws-media-cards","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"medium_large","style":{"border":{"radius":"10px"}}} /-->
				<!-- wp:paragraph {"className":"iws-media-cards__meta"} -->
				<p class="iws-media-cards__meta"><?php esc_html_e( 'Article', 'iws' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:post-title {"level":4,"isLink":true,"className":"iws-media-cards__title"} /-->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
