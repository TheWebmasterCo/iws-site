<?php
/**
 * Pattern: Programs: free starting point plus programs grouped by goal. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_feature_split_1   = array(
	'stampTop'    => __( 'Learn it live', 'iws-blocks' ),
	'stampValue'  => '$0',
	'stampBottom' => __( 'The foundation', 'iws-blocks' ),
);
$iws_link_group_card_1 = array(
	'heading' => __( 'Make more money', 'iws-blocks' ),
	'links'   => array(
		array(
			'label'       => __( 'Fast Cash Coaching', 'iws-blocks' ),
			'description' => __( 'Mentoring program', 'iws-blocks' ),
			'url'         => '/fast-cash-coaching/',
		),
		array(
			'label'       => __( 'Money Acceleration Coaching', 'iws-blocks' ),
			'description' => __( '3, 6 and 12-month coaching', 'iws-blocks' ),
			'url'         => '/money-acceleration-coaching/',
		),
	),
);
$iws_link_group_card_2 = array(
	'heading' => __( 'Learn it live', 'iws-blocks' ),
	'links'   => array(
		array(
			'label'       => __( 'The Millionaire Intensive', 'iws-blocks' ),
			'description' => __( 'Free. The full Corporate Life framework', 'iws-blocks' ),
			'url'         => '/the-millionaire-intensive/',
		),
	),
);
$iws_link_group_card_3 = array(
	'heading' => __( 'Next generation', 'iws-blocks' ),
	'links'   => array(
		array(
			'label'       => __( 'Gen W', 'iws-blocks' ),
			'description' => __( 'Building generational wealth', 'iws-blocks' ),
			'url'         => '/genw/',
		),
	),
);
?>
<!-- wp:group {"anchor":"programs","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="programs" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"56px","top":"16px"},"margin":{"bottom":"36px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:36px">
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Programs', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Wealth-Growing Programs', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php esc_html_e( 'The right program for you depends on your quiz results. The most common starting point is The Millionaire Intensive.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:iws/feature-split <?php echo iws_blocks_attrs( $iws_feature_split_1 ); ?> -->
	<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
	<p class="is-style-eyebrow"><?php esc_html_e( 'Free · Start here', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":3} -->
	<h3 class="wp-block-heading"><?php esc_html_e( 'The Millionaire Intensive', 'iws-blocks' ); ?></h3>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'The Millionaire Intensive is free. You get the full framework for living the Corporate Life. The Millionaire Intensive serves as a foundation and introduces you to integrated life.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:list -->
	<ul class="wp-block-list">
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'How to keep more of what you earn', 'iws-blocks' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'Build a team that runs next to you', 'iws-blocks' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'Put your cash flow to work growing your wealth', 'iws-blocks' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-red"} -->
		<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="/the-millionaire-intensive/"><?php esc_html_e( 'Join free', 'iws-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<!-- /wp:iws/feature-split -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"14px","margin":{"top":"18px"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group" style="margin-top:18px">
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_1 ); ?> /-->
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_2 ); ?> /-->
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_3 ); ?> /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
