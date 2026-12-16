<?php
/**
 * Pattern: the site's main menu (Mega Nav), as the header template part uses
 * it. Light panels for How It Works and Programs, The Big Table dark, small
 * dropdowns for Results and Learn, and the extras for the full-page menu on
 * phones. Registered in iws-blocks.php (not in the inserter).
 *
 * Edit it in the Site Editor: Patterns → Template Parts → Header.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints one Menu Link block.
 *
 * @param string $label       Link text.
 * @param string $url         URL.
 * @param string $description Optional one-line description.
 * @param array  $extra       Extra attributes (className, opensInNewTab).
 */
$iws_link = static function ( $label, $url, $description = '', $extra = array() ) {
	$attrs = array_merge(
		array(
			'label' => $label,
			'url'   => $url,
		),
		$description ? array( 'description' => $description ) : array(),
		$extra
	);
	echo '<!-- wp:iws/menu-link ' . iws_blocks_attrs( $attrs ) . " /-->\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block attributes JSON.
};

$iws_tile = array( 'className' => 'is-style-tile' );
$iws_new  = array( 'opensInNewTab' => true );

$iws_item_how      = array(
	'label' => __( 'How It Works', 'iws-blocks' ),
	'url'   => '/#how',
);
$iws_next_tmi      = array(
	'layout'    => 'line',
	'program'   => 'tmi',
	'lineLabel' => __( 'Next live', 'iws-blocks' ),
	'className' => 'is-style-dark',
);
$iws_item_programs = array(
	'label' => __( 'Programs', 'iws-blocks' ),
	'url'   => '/#programs',
);
$iws_item_table    = array(
	'label'     => __( 'The Big Table', 'iws-blocks' ),
	'url'       => '/the-big-table/',
	'tone'      => 'dark',
	'highlight' => true,
);
$iws_item_results  = array(
	'label' => __( 'Results', 'iws-blocks' ),
	'url'   => '/#proof',
	'panel' => 'compact',
);
$iws_item_learn    = array(
	'label' => __( 'Learn', 'iws-blocks' ),
	'url'   => '/podcast/',
	'panel' => 'compact',
);

// The Big Table video still, once `wp iws media` has imported it.
$iws_poster     = iws_blocks_seed_media( 'bigtable-poster' );
$iws_poster_src = $iws_poster ? wp_get_attachment_image_url( $iws_poster['id'], 'large' ) : '';
$iws_image      = array(
	'id'              => $iws_poster ? $iws_poster['id'] : 0,
	'sizeSlug'        => 'large',
	'linkDestination' => 'custom',
	'className'       => 'is-style-play iws-mnav-desktop-only',
);
?>
<!-- wp:iws/mega-nav -->
<!-- wp:iws/mega-item <?php echo iws_blocks_attrs( $iws_item_how ); ?> -->
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"className":"is-style-eyebrow iws-mnav-desktop-only"} -->
<p class="is-style-eyebrow iws-mnav-desktop-only"><?php esc_html_e( 'How it works', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"iws-mnav-desktop-only","style":{"typography":{"fontSize":"24px","fontWeight":"900","lineHeight":"1.2"}}} -->
<p class="iws-mnav-desktop-only" style="font-size:24px;font-weight:900;line-height:1.2"><?php esc_html_e( 'Make it. Keep it. Invest it. Do it with a team.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"muted","className":"iws-mnav-desktop-only"} -->
<p class="iws-mnav-desktop-only has-muted-color has-text-color"><?php esc_html_e( 'There is a sequence to all of this. Get it right and you create a domino effect.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php $iws_link( __( 'What makes IWS different', 'iws-blocks' ), '/#how', __( 'One team, one playbook', 'iws-blocks' ) ); ?>
</div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group">
<?php
$iws_link( __( '01 · Make Money', 'iws-blocks' ), '/#make-money', __( 'Build income and wealth at the same time.', 'iws-blocks' ), $iws_tile );
$iws_link( __( '02 · Keep Money', 'iws-blocks' ), '/#keep-money', __( 'Know what to ask for, so your tax team can do the work.', 'iws-blocks' ), $iws_tile );
$iws_link( __( '03 · Invest Money', 'iws-blocks' ), '/#invest-money', __( 'How alternative investments work, and how to evaluate them.', 'iws-blocks' ), $iws_tile );
$iws_link( __( '04 · Do It with a Team', 'iws-blocks' ), '/#team', __( 'One coordinated team, working from the same playbook.', 'iws-blocks' ), $iws_tile );
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:group {"backgroundColor":"bedrock","textColor":"on-dark","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-on-dark-color has-bedrock-background-color has-text-color has-background"><!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php esc_html_e( 'Corporate Life', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontSize":"22px","fontWeight":"900","lineHeight":"1.2"}}} -->
<p class="has-white-color has-text-color" style="font-size:22px;font-weight:900;line-height:1.2"><?php esc_html_e( 'The first move', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'A legitimate operating company of your own, without giving up your paycheck.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"iws-mnav-more"} -->
<p class="iws-mnav-more"><a href="/#corporate-life"><?php esc_html_e( 'See how it works', 'iws-blocks' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"backgroundColor":"cream","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-cream-background-color has-background"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>The quiz is your first step.</strong> Let\'s find out where you are and where to start.', 'iws-blocks' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"iws-mnav-more"} -->
<p class="iws-mnav-more"><a href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:iws/mega-item -->

<!-- wp:iws/mega-item <?php echo iws_blocks_attrs( $iws_item_programs ); ?> -->
<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Make more money', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php
$iws_link( __( 'Fast Cash Coaching', 'iws-blocks' ), '/fast-cash-coaching/', __( 'Mentoring program', 'iws-blocks' ) );
$iws_link( __( 'Money Acceleration Coaching', 'iws-blocks' ), '/money-acceleration-coaching/', __( '3, 6 and 12-month coaching', 'iws-blocks' ) );
?>
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Learn it live', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php $iws_link( __( 'The Millionaire Intensive', 'iws-blocks' ), '/the-millionaire-intensive/', __( 'Free. The full Corporate Life framework', 'iws-blocks' ) ); ?>
<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Next generation', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php $iws_link( __( 'Gen W', 'iws-blocks' ), '/genw/', __( 'Building generational wealth', 'iws-blocks' ) ); ?>
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'The destination', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php
$iws_link( __( 'The Big Table', 'iws-blocks' ), '/the-big-table/', __( 'A global community of business owners', 'iws-blocks' ) );
$iws_link( __( 'Apply or book a call', 'iws-blocks' ), '/the-big-table/', __( 'Talk with our team', 'iws-blocks' ) );
?>
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"backgroundColor":"bedrock","textColor":"on-dark","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-on-dark-color has-bedrock-background-color has-text-color has-background"><!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php esc_html_e( 'Free · Start here', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontSize":"22px","fontWeight":"900","lineHeight":"1.2"}}} -->
<p class="has-white-color has-text-color" style="font-size:22px;font-weight:900;line-height:1.2"><?php esc_html_e( 'The Millionaire Intensive', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'The framework behind Corporate Life. Everything else we teach builds on it.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:iws/upcoming-events <?php echo iws_blocks_attrs( $iws_next_tmi ); ?> /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-red"} -->
<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="/the-millionaire-intensive/"><?php esc_html_e( 'Join free', 'iws-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"backgroundColor":"cream","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-cream-background-color has-background"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Not sure which fits?</strong> The 2-minute quiz shows where you are and where to start.', 'iws-blocks' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"iws-mnav-more"} -->
<p class="iws-mnav-more"><a href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:iws/mega-item -->

<!-- wp:iws/mega-item <?php echo iws_blocks_attrs( $iws_item_table ); ?> -->
<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"28%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:28%"><!-- wp:paragraph {"className":"is-style-eyebrow iws-mnav-desktop-only"} -->
<p class="is-style-eyebrow iws-mnav-desktop-only"><?php esc_html_e( 'The destination', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php
$iws_link( __( 'The Big Table', 'iws-blocks' ), '/the-big-table/', __( 'A global community of business owners', 'iws-blocks' ) );
$iws_link( __( 'Client case studies', 'iws-blocks' ), '/#proof', __( 'Watch the case study videos', 'iws-blocks' ) );
$iws_link( __( 'Apply or book a call', 'iws-blocks' ), '/the-big-table/', __( 'Talk with our team', 'iws-blocks' ) );
?>
</div>
<!-- /wp:column -->
<?php if ( $iws_poster ) : ?>

<!-- wp:column {"verticalAlignment":"top","width":"44%","className":"iws-mnav-desktop-only"} -->
<div class="wp-block-column is-vertically-aligned-top iws-mnav-desktop-only" style="flex-basis:44%"><!-- wp:image <?php echo iws_blocks_attrs( $iws_image ); ?> -->
<figure class="wp-block-image size-large is-style-play iws-mnav-desktop-only"><a href="/the-big-table/"><img src="<?php echo esc_url( $iws_poster_src ); ?>" alt="<?php esc_attr_e( 'Watch: Inside The Big Table', 'iws-blocks' ); ?>" class="wp-image-<?php echo (int) $iws_poster['id']; ?>"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<?php endif; ?>

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontSize":"22px","fontWeight":"300","lineHeight":"1.4"}}} -->
<p class="has-white-color has-text-color" style="font-size:22px;font-weight:300;line-height:1.4"><?php esc_html_e( 'Pull up a chair. Ask the questions you don\'t know who else to ask.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"on-dark-muted","style":{"typography":{"fontSize":"15px"}}} -->
<p class="has-on-dark-muted-color has-text-color" style="font-size:15px"><?php esc_html_e( 'Tax strategy, corporate structure, trusts, life insurance and self-directed IRAs, with a collective Rolodex decades in the making.', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"18px"}}}} -->
<div class="wp-block-buttons" style="margin-top:18px"><!-- wp:button {"className":"is-style-red"} -->
<div class="wp-block-button is-style-red"><a class="wp-block-button__link wp-element-button" href="/the-big-table/"><?php esc_html_e( 'Apply or book a call', 'iws-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:iws/mega-item -->

<!-- wp:iws/mega-item <?php echo iws_blocks_attrs( $iws_item_results ); ?> -->
<?php
$iws_link( __( 'Client case studies', 'iws-blocks' ), '/#proof', __( 'Watch the case study videos', 'iws-blocks' ) );
$iws_link( __( 'As seen on', 'iws-blocks' ), '/#seen', __( 'The View, CNBC, Forbes', 'iws-blocks' ) );
$iws_link( __( 'Meet Loral', 'iws-blocks' ), '/#loral', __( '"The Millionaire Maker"', 'iws-blocks' ) );
?>
<!-- /wp:iws/mega-item -->

<!-- wp:iws/mega-item <?php echo iws_blocks_attrs( $iws_item_learn ); ?> -->
<?php
$iws_link( __( 'Podcast', 'iws-blocks' ), '/podcast/', __( 'Real Money Talks', 'iws-blocks' ) );
$iws_link( __( 'Blog', 'iws-blocks' ), '/blog/', __( 'Articles & News', 'iws-blocks' ) );
$iws_link( __( 'YouTube', 'iws-blocks' ), 'https://www.youtube.com/channel/UCh0WrzMl0KfuNvQq04Ncs7Q', '', $iws_new );
?>
<!-- /wp:iws/mega-item -->

<!-- wp:iws/mega-nav-extras -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/quiz/"><?php esc_html_e( 'Take the quiz: Find my leak', 'iws-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Member Login', 'iws-blocks' ); ?></p>
<!-- /wp:paragraph -->
<?php
$iws_link( __( 'Academy Login', 'iws-blocks' ), 'https://integratedwealthsystems.customerhub.com/login/' );
$iws_link( __( 'TMI Quick Start', 'iws-blocks' ), '/quickstart/' );
$iws_link( __( 'Calendar', 'iws-blocks' ), '/events/' );
$iws_link( __( 'Millionaires in Training group', 'iws-blocks' ), 'https://www.facebook.com/groups/iwsmillionairesintraining/', '', $iws_new );
?>
</div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Questions? <a href="tel:+17755889200">+1 (775) 588-9200</a>', 'iws-blocks' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:iws/mega-nav-extras -->
<!-- /wp:iws/mega-nav -->
