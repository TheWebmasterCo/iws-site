<?php
/**
 * Pattern: How it works (why IWS is different with the Team Diagram as its centrepiece, then Corporate Life as a dark band), then the four pillars as a Pillar Sequence and the quiz band. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_team_diagram_1 = array(
	'className' => 'is-style-spotlight',
	'hubTitle'  => __( 'One plan', 'iws-blocks' ),
	'hubText'   => __( 'built before the year starts', 'iws-blocks' ),
	'caption'   => __( 'One team, working from the same playbook. Timing is a tax strategy, too.', 'iws-blocks' ),
	'nodes'     => array(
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
		array(
			'title' => __( 'Corporate compliance officers', 'iws-blocks' ),
			'sub'   => '',
		),
		array(
			'title' => __( 'Life insurance advisors', 'iws-blocks' ),
			'sub'   => '',
		),
		array(
			'title' => __( 'Self-directed IRA advisors', 'iws-blocks' ),
			'sub'   => '',
		),
	),
);
$iws_pillar_1       = array(
	'anchor'  => 'make-money',
	'icon'    => 'make',
	'short'   => __( 'Make', 'iws-blocks' ),
	'title'   => __( 'Make it.', 'iws-blocks' ),
	'summary' => __( 'Build income and wealth at the same time.', 'iws-blocks' ),
);
$iws_pillar_2       = array(
	'anchor'  => 'keep-money',
	'icon'    => 'keep',
	'short'   => __( 'Keep', 'iws-blocks' ),
	'title'   => __( 'Keep it.', 'iws-blocks' ),
	'summary' => __( 'Know what to ask for, so your tax team can do the work.', 'iws-blocks' ),
);
$iws_pillar_3       = array(
	'anchor'  => 'invest-money',
	'icon'    => 'invest',
	'short'   => __( 'Invest', 'iws-blocks' ),
	'title'   => __( 'Invest it.', 'iws-blocks' ),
	'summary' => __( 'How alternative investments work, and how to evaluate them.', 'iws-blocks' ),
);
$iws_pillar_4       = array(
	'anchor'  => 'team',
	'icon'    => 'team',
	'short'   => __( 'Team', 'iws-blocks' ),
	'title'   => __( 'Do it with a team.', 'iws-blocks' ),
	'summary' => __( 'One coordinated team, working from the same playbook.', 'iws-blocks' ),
);
?>
<!-- wp:group {"anchor":"how","align":"full","className":"is-style-texture-blueprint","backgroundColor":"cream","textColor":"bedrock","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="how" class="wp-block-group alignfull is-style-texture-blueprint has-bedrock-color has-cream-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
		<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'How it works', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'What makes Integrated Wealth Systems different', 'iws-blocks' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
		<p class="has-text-align-center is-style-lead"><?php esc_html_e( 'Picture a table. You are at the head of it. Around it sit the people who touch your money.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:iws/team-diagram <?php echo iws_blocks_attrs( $iws_team_diagram_1 ); ?> /-->

	<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'You may not have a CPA, a financial advisor or an estate attorney yet. Many of our clients didn\'t when they first came to us. Nobody had ever taught them how to build a financial team, much less how to manage one.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'But if you already have these professionals, here\'s a question: When was the last time your CPA, your financial advisor and your attorney sat in the same room talking about you? If the answer is never, you\'re not alone. You\'ve got specialists making decisions that affect one another without ever having a conversation. And every April, you may be paying the price for it.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No one integrates the playbook across all of these experts. I want transformation, not just information, so we build one team.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"corporate-life","align":"full","className":"is-style-section-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="corporate-life" class="wp-block-group alignfull is-style-section-dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Corporate Life: the first move', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"reading"} -->
			<p class="has-reading-font-size"><?php esc_html_e( 'As an employee, you have limited control over how your paycheck is taxed. A legitimate operating company introduces a different set of financial opportunities, including the ability to deduct qualifying business expenses and put more of your money to work. That\'s the first move in Corporate Life, and you don\'t have to give up your paycheck to get started.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"is-style-pull","textColor":"white","fontSize":"xx-large","style":{"typography":{"fontWeight":"900","lineHeight":"1.2"},"spacing":{"padding":{"left":"24px"}}}} -->
			<p class="is-style-pull has-white-color has-text-color has-xx-large-font-size" style="padding-left:24px;font-weight:900;line-height:1.2"><?php esc_html_e( 'There is a sequence to all of this. Get it right and you create a domino effect. Get it wrong and you have a house of cards.', 'iws-blocks' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"pillars","align":"full","backgroundColor":"white","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div id="pillars" class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Make it. Keep it. Invest it. Do it with a team.', 'iws-blocks' ); ?></h2>
	<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:iws/pillars {"align":"full"} -->
	<!-- wp:iws/pillar <?php echo iws_blocks_attrs( $iws_pillar_1 ); ?> -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Most financial programs tell you to spend less, pay off your debt and start investing someday. Live below your means. We say expand your means. I call your business your cash machine, and we teach you how to build income and wealth at the same time.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"className":"is-style-pull"} -->
	<p class="is-style-pull"><?php esc_html_e( 'Someday is not a strategy.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:iws/pillar -->
	<!-- wp:iws/pillar <?php echo iws_blocks_attrs( $iws_pillar_2 ); ?> -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Here is a question I ask in the room. How many of you have set up an LLC or an S corporation and know that 100% of your compliance is intact? Most people don\'t know. They\'re hoping. We teach you what to ask for, so the tax professionals at your table can do the work.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:iws/pillar -->
	<!-- wp:iws/pillar <?php echo iws_blocks_attrs( $iws_pillar_3 ); ?> -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Wealthy people don\'t rely on stocks alone. Integrated Wealth Systems shows you how alternative investments work, and gives you the knowledge, relationships and strategies to evaluate them.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:iws/pillar -->
	<!-- wp:iws/pillar <?php echo iws_blocks_attrs( $iws_pillar_4 ); ?> -->
	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Conflicting strategies from professionals who never talk to each other isn\'t a wealth strategy. You get one coordinated team, starting with a look back at your last three years of returns. Nobody taught you how to lead this team, and that\'s why you\'re here. I\'m asking you to lead your own plan, built for your family. There is not one plan, because every family is different. Married, no kids. Blended families. So many combinations.', 'iws-blocks' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- /wp:iws/pillar -->
<!-- /wp:iws/pillars -->

<!-- wp:group {"align":"full","className":"is-style-section-cream","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div class="wp-block-group alignfull is-style-section-cream" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"className":"is-style-section-dark","style":{"border":{"radius":"10px"},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group is-style-section-dark" style="border-radius:10px;margin-top:0;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.4"},"layout":{"selfStretch":"fixed","flexSize":"36rem"}},"fontSize":"large"} -->
		<p class="has-large-font-size" style="font-weight:700;line-height:1.4"><?php esc_html_e( 'The quiz is your first step. Let\'s find out where you are and where to start.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
