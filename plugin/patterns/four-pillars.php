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
	'label'  => __( 'Do It With a Team', 'iws-blocks' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
		<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'How it works', 'iws-blocks' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Make money, keep it, invest it, and do it with a team', 'iws-blocks' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group">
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
</div>
<!-- /wp:group -->
