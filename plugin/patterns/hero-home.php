<?php
/**
 * Pattern: Homepage hero. Registered in iws-blocks.php.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:iws/hero {"nameplateName":"Loral Langemeier","nameplateRole":"Bestselling Author · Speaker<br>Millionaire Maker &amp; Mentor","nameplateStat":"<strong>10,000+</strong> millionaires created"} -->
<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Integrated Wealth Systems · Loral Langemeier', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'Build the financial architecture that cuts your taxes and <mark>compounds your wealth.</mark>', 'iws-blocks' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'See the top obstacle stealing your income and what fixing it is worth to you today.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz', 'iws-blocks' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- /wp:iws/hero -->
