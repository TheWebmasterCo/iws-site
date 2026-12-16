<?php
/**
 * Pattern: Programs: free starting point plus programs grouped by goal. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_feature_split_1   = array(
	'className'   => 'is-style-ticket',
	'nextProgram' => 'tmi',
	'stampTop'    => __( 'Learn it live', 'iws-blocks' ),
	'stampValue'  => '$0',
	'stampBottom' => __( 'The foundation', 'iws-blocks' ),
);
$iws_link_group_card_1 = array(
	'heading' => __( 'Make more money', 'iws-blocks' ),
	'links'   => array(
		array(
			'label'       => __( 'Fast Cash Coaching', 'iws-blocks' ),
			'mark'        => 'fast-cash',
			'description' => __( 'Mentoring program', 'iws-blocks' ),
			'url'         => '/fast-cash-coaching/',
		),
		array(
			'label'       => __( 'Money Acceleration Coaching', 'iws-blocks' ),
			'mark'        => 'money-acceleration',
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
			'mark'        => 'tmi',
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
			'mark'        => 'gen-w',
			'description' => __( 'Building generational wealth', 'iws-blocks' ),
			'url'         => '/genw/',
		),
	),
);
?>
<!-- wp:group {"anchor":"programs","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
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
			<p class="has-muted-color has-text-color"><?php esc_html_e( 'The right program depends on where you are and what you\'re trying to accomplish. For most people, the starting point is The Millionaire Intensive.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:iws/feature-split <?php echo iws_blocks_attrs( $iws_feature_split_1 ); ?> -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:iws/program-mark {"program":"tmi","layout":"tile","size":76} /-->
		<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Free · Start here', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0"}}}} -->
			<h3 class="wp-block-heading" style="margin-top:0"><?php esc_html_e( 'The Millionaire Intensive', 'iws-blocks' ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'The Millionaire Intensive is free, and it\'s not a teaser. You\'ll learn the framework behind Corporate Life. Think of it as your foundation. Everything else we teach builds on it.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:list -->
	<ul class="wp-block-list">
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'Keep more of what you earn', 'iws-blocks' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'Build a team that works alongside you', 'iws-blocks' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php esc_html_e( 'Put your cash flow to work building wealth', 'iws-blocks' ); ?></li>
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

	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"36px"}}}} -->
	<p style="margin-top:36px"><?php echo wp_kses_post( __( '<strong>Not ready for The Big Table yet? Most people aren\'t.</strong> You may need to make more first, and that is what our Income Acceleration programs are for: real estate, publishing, business, marketing, or wherever you want to grow.', 'iws-blocks' ) ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"14px","margin":{"top":"18px"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group" style="margin-top:18px">
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_1 ); ?> /-->
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_2 ); ?> /-->
		<!-- wp:iws/link-group-card <?php echo iws_blocks_attrs( $iws_link_group_card_3 ); ?> /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
