<?php
/**
 * Pattern: How it works (why IWS is different, team diagram, Corporate Life, four pillars, quiz band). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_team_diagram_1   = array(
	'hubTitle' => __( 'One plan', 'iws-blocks' ),
	'hubText'  => __( 'built before the year starts', 'iws-blocks' ),
	'caption'  => __( 'Your integrating layer: one team, one playbook, one plan.', 'iws-blocks' ),
	'nodes'    => array(
		array(
			'title' => __( 'Tax strategists', 'iws-blocks' ),
			'sub'   => '',
		),
		array(
			'title' => __( 'Entity specialists', 'iws-blocks' ),
			'sub'   => '',
		),
		array(
			'title' => __( 'Trust attorneys', 'iws-blocks' ),
			'sub'   => '',
		),
		array(
			'title' => __( 'Investment experts', 'iws-blocks' ),
			'sub'   => '',
		),
	),
);
$iws_tagged_callout_1 = array(
	'tag'   => __( 'Corporate Life', 'iws-blocks' ),
	'style' => array( 'spacing' => array( 'margin' => array( 'top' => '56px' ) ) ),
);
$iws_numbered_card_1  = array(
	'number' => '01',
	'label'  => __( 'Make Money', 'iws-blocks' ),
);
$iws_numbered_card_2  = array(
	'number' => '02',
	'label'  => __( 'Keep Money', 'iws-blocks' ),
);
$iws_numbered_card_3  = array(
	'number' => '03',
	'label'  => __( 'Invest Money', 'iws-blocks' ),
);
$iws_numbered_card_4  = array(
	'number' => '04',
	'label'  => __( 'Do It With a Team', 'iws-blocks' ),
);
?>
<!-- wp:group {"anchor":"how","align":"full","className":"is-style-section-cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div id="how" class="wp-block-group alignfull is-style-section-cream" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"56px","top":"32px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'How it works', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'What makes Integrated Wealth Systems different', 'iws-blocks' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'You may not have a CPA, financial advisor or an estate attorney right now. Many of our clients who are employees didn\'t either. They didn\'t need this type of team at first because no one taught them how to build one.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php echo wp_kses_post( __( 'Yet if you have a team like this right now, how often do they speak to each other? If the answer is never, <strong>you\'re in a trap created by the financial services industry.</strong> One where specialists work in silos, so you stay in the dark about how the wealthy keep more of their money. This system, built for the average consumer, shows up for you every April, in a tax bill that\'s bigger than it should be.', 'iws-blocks' ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Integrated Wealth Systems serves as your integrating layer. We\'re a coordinated team of tax strategists, entity specialists, trust attorneys and investment experts who work from the same wealth playbook. This means one plan, built before the year starts, designed for you to keep more of what you earn.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"20px","bottom":"20px","left":"20px","right":"20px"}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-card" style="padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px">
				<!-- wp:iws/team-diagram <?php echo iws_blocks_attrs( $iws_team_diagram_1 ); ?> /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:iws/tagged-callout <?php echo iws_blocks_attrs( $iws_tagged_callout_1 ); ?> -->
	<!-- wp:paragraph -->
	<p><?php echo wp_kses_post( __( 'Keep in mind, you can\'t optimize a paycheck. Your money is taxed before you get it. <strong>A legal operating company changes this.</strong> It gives you a structure to run income through and write expenses against, allowing you to grow your wealth. This is the first move in Corporate Life (which works even if you keep your job).', 'iws-blocks' ) ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:iws/tagged-callout -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"14px","margin":{"top":"28px"}}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group" style="margin-top:28px">
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_1 ); ?> -->
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'Build income and wealth at the same time', 'iws-blocks' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php echo wp_kses_post( __( 'Almost all other financial programs stress cutting back and paying off debt before investing. <strong>Integrated Wealth Systems shows you how to build income and wealth at the same time.</strong>', 'iws-blocks' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_2 ); ?> -->
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'Claim what\'s rightfully yours', 'iws-blocks' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php echo wp_kses_post( __( 'Even incorporated business owners overpay on taxes. Too many rely on default CPA advice that leaves legal savings on the table that the tax code allows. <strong>Integrated Wealth Systems makes sure you claim what\'s rightfully yours.</strong>', 'iws-blocks' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_3 ); ?> -->
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'Vet alternative investments with confidence', 'iws-blocks' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php echo wp_kses_post( __( 'The wealthy grow their wealth using alternative investments. <strong>Integrated Wealth Systems connects you to opportunities generating 10%-30% returns</strong>, and gives you a team and strategies for vetting them with confidence.', 'iws-blocks' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_4 ); ?> -->
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading"><?php esc_html_e( 'One coordinated team', 'iws-blocks' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php echo wp_kses_post( __( 'The average consumer gets conflicting financial advice from professionals who don\'t talk to each other. <strong>Integrated Wealth Systems gives you one coordinated team.</strong> You begin with an audit of your last 3 years of taxes to get back what you overpaid.', 'iws-blocks' ) ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-section-dark","style":{"border":{"radius":"10px"},"spacing":{"margin":{"top":"44px"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group is-style-section-dark" style="border-radius:10px;margin-top:44px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.4"},"layout":{"selfStretch":"fixed","flexSize":"36rem"}},"fontSize":"large"} -->
		<p class="has-large-font-size" style="font-weight:700;line-height:1.4"><?php esc_html_e( 'The quiz and your 1:1 call are your first two steps, so you can start building your wealth plan.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Start the quiz', 'iws-blocks' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
