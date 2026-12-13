<?php
/**
 * Title: Section heading
 * Slug: iws/section-heading
 * Categories: iws-sections
 * Keywords: heading, eyebrow, title, intro
 * Description: Eyebrow, H2 and a lead line. Centered; switch the alignment for a left-aligned heading.
 *
 * @package IWS
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
	<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Section label', 'iws' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'A clear headline for this section', 'iws' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","className":"is-style-lead"} -->
	<p class="has-text-align-center is-style-lead"><?php esc_html_e( 'One or two sentences that tell the reader what the section gives them.', 'iws' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
