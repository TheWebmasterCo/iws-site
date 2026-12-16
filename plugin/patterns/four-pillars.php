<?php
/**
 * Pattern: Four pillars (Make, Keep, Invest, Team). Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

$iws_numbered_card_1 = array(
	'number' => '01',
	'label'  => __( 'Make Money', 'iws-blocks' ),
);
$iws_numbered_card_2 = array(
	'number' => '02',
	'label'  => __( 'Keep Money', 'iws-blocks' ),
);
$iws_numbered_card_3 = array(
	'number' => '03',
	'label'  => __( 'Invest Money', 'iws-blocks' ),
);
$iws_numbered_card_4 = array(
	'number' => '04',
	'label'  => __( 'Do It with a Team', 'iws-blocks' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
		<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'How it works', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Make it. Keep it. Invest it. Do it with a team.', 'iws-blocks' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group">
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_1 ); ?> -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Most financial programs tell you to spend less, pay off your debt and start investing someday. Live below your means. We say expand your means. I call your business your cash machine, and we teach you how to build income and wealth at the same time. Someday is not a strategy.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_2 ); ?> -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Here is a question I ask in the room. How many of you have set up an LLC or an S corporation and know that 100% of your compliance is intact? Most people don\'t know. They\'re hoping. We teach you what to ask for, so the tax professionals at your table can do the work.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_3 ); ?> -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Wealthy people don\'t rely on stocks alone. Integrated Wealth Systems shows you how alternative investments work, and gives you the knowledge, relationships and strategies to evaluate them.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
		<!-- wp:iws/numbered-card <?php echo iws_blocks_attrs( $iws_numbered_card_4 ); ?> -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Conflicting strategies from professionals who never talk to each other isn\'t a wealth strategy. You get one coordinated team, starting with a look back at your last three years of returns. Nobody taught you how to lead this team, and that\'s why you\'re here. I\'m asking you to lead your own plan, built for your family. There is not one plan, because every family is different. Married, no kids. Blended families. So many combinations.', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:iws/numbered-card -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
