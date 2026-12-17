<?php
/**
 * Placeholder cards for the Latest content pattern.
 *
 * Until the content sync brings podcast episodes and articles over from the
 * live site, each empty row of the Latest content section shows three recent
 * items from the live site instead, so the homepage can be shared. The cards
 * link to the live pages (episodes to Apple Podcasts) and disappear on their
 * own as soon as real content exists on this site. Delete this file once the
 * sync is live.
 *
 * @package IWS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Placeholder items for each row, by post type. Filterable.
 *
 * @return array<string, array{label: string, items: array<int, array{title: string, url: string, image: string}>}>
 */
function iws_theme_latest_placeholders() {
	$uploads = 'https://integratedwealthsystems.com/wp-content/uploads/';
	$apple   = 'https://podcasts.apple.com/us/podcast/';
	$rmt_art = $uploads . '2021/08/MAIN-RMT-FEATURE-ARTICLE-IMAGE-Loral-Langemeier-1.png';

	return apply_filters(
		'iws_theme_latest_placeholders',
		array(
			'podcast' => array(
				'label' => __( 'Listen · Ask Loral', 'iws' ),
				'items' => array(
					array(
						'title' => 'How to Build a Direct Sales Business That Works',
						'url'   => $apple . 'how-to-build-a-direct-sales-business-that-works/id1155825468?i=1000806947664',
						'image' => $rmt_art,
					),
					array(
						'title' => 'Red Light Therapy and Longevity With Rob Rene',
						'url'   => $apple . 'red-light-therapy-and-longevity-with-rob-rene/id1155825468?i=1000805684649',
						'image' => $rmt_art,
					),
					array(
						'title' => 'Real Estate Investment Opportunities',
						'url'   => $apple . 'real-estate-investment-opportunities/id1155825468?i=1000804370598',
						'image' => $rmt_art,
					),
				),
			),
			'post'    => array(
				'label' => __( 'Article', 'iws' ),
				'items' => array(
					array(
						'title' => 'How to Do Due Diligence on a Wealth Coach',
						'url'   => 'https://integratedwealthsystems.com/how-to-do-due-diligence-on-a-wealth-coach/',
						'image' => $uploads . '2026/12/opUJvrMBRsA-HD-768x432.jpg',
					),
					array(
						'title' => 'How to Make Six Figures With a Side Hustle in 365 Days',
						'url'   => 'https://integratedwealthsystems.com/how-to-make-six-figures-with-a-side-hustle-in-365-days/',
						'image' => $uploads . '2026/12/idtVWvht37c-HD-768x432.jpg',
					),
					array(
						'title' => 'Why I Left Corporate Life to Build My Own Company',
						'url'   => 'https://integratedwealthsystems.com/why-i-left-corporate-life-to-build-my-own-company/',
						'image' => $uploads . '2026/12/IGOB-nhThtQ-HD-768x432.jpg',
					),
				),
			),
		)
	);
}

/**
 * Whether this site has real content of a type yet. WordPress's sample
 * "Hello world!" post doesn't count.
 *
 * @param string $post_type Post type.
 * @return bool
 */
function iws_theme_has_real_content( $post_type ) {
	if ( ! post_type_exists( $post_type ) ) {
		return false;
	}
	$ids = get_posts(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => 2,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	foreach ( $ids as $id ) {
		if ( 'hello-world' !== get_post_field( 'post_name', $id ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Swap an empty Latest content row for its placeholder cards.
 *
 * @param string $content Rendered Query Loop.
 * @param array  $block   Parsed block.
 * @return string
 */
function iws_theme_latest_placeholder_row( $content, $block ) {
	$class = $block['attrs']['className'] ?? '';
	$type  = $block['attrs']['query']['postType'] ?? '';
	if ( false === strpos( $class, 'iws-latest-row__query' ) || iws_theme_has_real_content( $type ) ) {
		return $content;
	}
	$row = iws_theme_latest_placeholders()[ $type ] ?? null;
	if ( ! $row ) {
		return $content;
	}

	$cards = '';
	foreach ( $row['items'] as $item ) {
		$cards .= sprintf(
			'<li class="wp-block-post"><figure class="wp-block-post-featured-image"><a href="%1$s" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="%2$s" alt="" loading="lazy" decoding="async"></a></figure><p>%3$s</p><h4 class="wp-block-post-title"><a href="%1$s" target="_blank" rel="noopener">%4$s</a></h4></li>',
			esc_url( $item['url'] ),
			esc_url( $item['image'] ),
			esc_html( $row['label'] ),
			esc_html( $item['title'] )
		);
	}

	return '<div class="wp-block-query iws-latest-row__query"><ul class="wp-block-post-template is-style-media-cards iws-latest-placeholders">' . $cards . '</ul></div>';
}
add_filter( 'render_block_core/query', 'iws_theme_latest_placeholder_row', 10, 2 );
