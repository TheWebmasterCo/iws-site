<?php
/**
 * Pattern: Programs: free starting point plus programs grouped by goal. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_feature_split_1 = array(
	'className'   => 'is-style-ticket',
	'nextProgram' => 'tmi',
	'stampTop'    => __( 'Learn it live', 'iws-blocks' ),
	'stampValue'  => '$0',
	'stampBottom' => __( 'The foundation', 'iws-blocks' ),
);
$iws_program_path    = array(
	'items'           => array(
		array(
			'mark'        => 'tmi',
			'label'       => __( 'Learn it live', 'iws-blocks' ),
			'title'       => __( 'The Millionaire Intensive', 'iws-blocks' ),
			'description' => __( 'Free. The full Corporate Life framework', 'iws-blocks' ),
			'url'         => '/the-millionaire-intensive/',
		),
		array(
			'mark'        => 'fast-cash',
			'label'       => __( 'Income Acceleration', 'iws-blocks' ),
			'title'       => __( 'Fast Cash Coaching', 'iws-blocks' ),
			'description' => __( 'Mentoring program', 'iws-blocks' ),
			'url'         => '/fast-cash-coaching/',
		),
		array(
			'mark'        => 'money-acceleration',
			'label'       => __( 'Income Acceleration', 'iws-blocks' ),
			'title'       => __( 'Money Acceleration Coaching', 'iws-blocks' ),
			'description' => __( '3, 6 and 12-month coaching', 'iws-blocks' ),
			'url'         => '/money-acceleration-coaching/',
		),
		array(
			'mark'        => 'gen-w',
			'label'       => __( 'Next generation', 'iws-blocks' ),
			'title'       => __( 'Gen W', 'iws-blocks' ),
			'description' => __( 'Building generational wealth', 'iws-blocks' ),
			'url'         => '/genw/',
		),
	),
	'linkText'        => __( 'Learn more', 'iws-blocks' ),
	'destMark'        => 'big-table',
	'destLabel'       => __( 'The destination', 'iws-blocks' ),
	'destTitle'       => __( 'The Big Table', 'iws-blocks' ),
	'destDescription' => __( 'A global community of business owners', 'iws-blocks' ),
	'destUrl'         => '/the-big-table/',
	'destLinkText'    => __( 'Apply or book a call', 'iws-blocks' ),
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

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"12px"}},"layout":{"type":"constrained","contentSize":"880px","justifyContent":"left"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:heading {"level":3,"fontSize":"xx-large"} -->
		<h3 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Not ready for The Big Table yet? Most people aren\'t.', 'iws-blocks' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-lead","textColor":"muted"} -->
		<p class="is-style-lead has-muted-color has-text-color"><?php esc_html_e( 'You may need to make more first, and that is what our Income Acceleration programs are for: real estate, publishing, business, marketing, or wherever you want to grow.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:iws/program-path <?php echo iws_blocks_attrs( $iws_program_path ); ?> /-->
</div>
<!-- /wp:group -->
