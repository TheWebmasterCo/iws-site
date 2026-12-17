<?php
/**
 * Pull side: strip page-builder markup from imported content.
 *
 * Posts built with Thrive Architect, Elementor or OptimizePress come over as
 * the HTML the live site shows, which is wrapped in builder divs, classes,
 * inline styles, data attributes, scripts and shortcodes. This keeps the
 * words, headings, lists, links, images, quotes, tables and video embeds as
 * plain semantic HTML and drops everything else, so no builder code reaches
 * the new site. Block-editor content is left as blocks; only builder
 * shortcodes are removed from it.
 *
 * @package IWS_Sync
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcode prefixes that belong to builders and plugins the new site won't run.
 *
 * @return string[]
 */
function iws_sync_builder_shortcode_prefixes() {
	/**
	 * Filter the shortcode name prefixes removed from imported content.
	 *
	 * @param string[] $prefixes Prefixes, lower case.
	 */
	return apply_filters(
		'iws_sync_builder_shortcode_prefixes',
		array( 'tcb', 'tve', 'thrive', 'tqb', 'tva', 'tl_', 'tvo', 'elementor', 'op_', 'op3', 'optimizepress', 'et_', 'vc_', 'fusion', 'rev_slider', 'wpforms', 'gravityform', 'contact-form', 'ninja_form', 'wpcode', 'rocket' )
	);
}

/**
 * Remove builder shortcodes (opening, closing and self-closing), keeping any
 * text they wrap.
 *
 * @param string $html Content.
 * @return string
 */
function iws_sync_strip_builder_shortcodes( $html ) {
	$names = implode( '|', array_map( fn( $p ) => preg_quote( $p, '#' ), iws_sync_builder_shortcode_prefixes() ) );
	return (string) preg_replace( '#\[/?(?:' . $names . ')[a-z0-9_-]*(?:\s[^\]]*)?/?\]#i', '', $html );
}

/**
 * Tags and attributes kept in cleaned content. No class, id, style or data-*.
 *
 * @return array
 */
function iws_sync_clean_allowed_html() {
	$none = array();
	$tags = array(
		'p'          => $none,
		'br'         => $none,
		'h2'         => $none,
		'h3'         => $none,
		'h4'         => $none,
		'h5'         => $none,
		'h6'         => $none,
		'strong'     => $none,
		'b'          => $none,
		'em'         => $none,
		'i'          => $none,
		'u'          => $none,
		's'          => $none,
		'sub'        => $none,
		'sup'        => $none,
		'mark'       => $none,
		'small'      => $none,
		'code'       => $none,
		'pre'        => $none,
		'hr'         => $none,
		'ul'         => $none,
		'ol'         => array(
			'start'    => true,
			'reversed' => true,
		),
		'li'         => $none,
		'dl'         => $none,
		'dt'         => $none,
		'dd'         => $none,
		'blockquote' => array( 'cite' => true ),
		'q'          => array( 'cite' => true ),
		'cite'       => $none,
		'figure'     => $none,
		'figcaption' => $none,
		'time'       => array( 'datetime' => true ),
		'abbr'       => array( 'title' => true ),
		'a'          => array(
			'href'   => true,
			'title'  => true,
			'target' => true,
			'rel'    => true,
		),
		'img'        => array(
			'src'    => true,
			'alt'    => true,
			'width'  => true,
			'height' => true,
		),
		'iframe'     => array(
			'src'             => true,
			'title'           => true,
			'width'           => true,
			'height'          => true,
			'allow'           => true,
			'allowfullscreen' => true,
		),
		'audio'      => array(
			'src'      => true,
			'controls' => true,
		),
		'video'      => array(
			'src'      => true,
			'controls' => true,
			'poster'   => true,
		),
		'source'     => array(
			'src'  => true,
			'type' => true,
		),
		'table'      => $none,
		'caption'    => $none,
		'thead'      => $none,
		'tbody'      => $none,
		'tfoot'      => $none,
		'tr'         => $none,
		'th'         => array(
			'scope'   => true,
			'colspan' => true,
			'rowspan' => true,
		),
		'td'         => array(
			'colspan' => true,
			'rowspan' => true,
		),
	);

	/**
	 * Filter the tags and attributes kept when builder markup is cleaned.
	 *
	 * @param array $tags wp_kses() allowed HTML.
	 */
	return apply_filters( 'iws_sync_clean_allowed_html', $tags );
}

/**
 * Clean one post's content.
 *
 * @param string $html Content.
 * @return string
 */
function iws_sync_clean_content( $html ) {
	$html = iws_sync_strip_builder_shortcodes( (string) $html );

	// Block-editor content: keep the blocks as they are, and clean only the
	// Classic (freeform) chunks between them.
	if ( str_contains( $html, '<!-- wp:' ) ) {
		$blocks = parse_blocks( $html );
		foreach ( $blocks as $i => $block ) {
			if ( null === $block['blockName'] && '' !== trim( $block['innerHTML'] ) ) {
				$clean                        = iws_sync_clean_html( $block['innerHTML'] );
				$blocks[ $i ]['innerHTML']    = '' === $clean ? '' : "\n" . $clean . "\n\n";
				$blocks[ $i ]['innerContent'] = array( $blocks[ $i ]['innerHTML'] );
			}
		}
		return serialize_blocks( $blocks );
	}

	return iws_sync_clean_html( $html );
}

/**
 * Clean plain (non-block) HTML down to semantic tags.
 *
 * @param string $html HTML.
 * @return string
 */
function iws_sync_clean_html( $html ) {

	// Things whose contents are code, not words, go entirely.
	$html = (string) preg_replace( '#<(script|style|noscript|template|svg|form|select|textarea|button|object|canvas)\b[^>]*>.*?</\1>#is', '', $html );
	$html = (string) preg_replace( '#<!--.*?-->#s', '', $html );

	// Lazy-loaded images keep their real address in data-src.
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		if ( ! in_array( $tags->get_tag(), array( 'IMG', 'IFRAME' ), true ) ) {
			continue;
		}
		$src = (string) $tags->get_attribute( 'src' );
		foreach ( array( 'data-src', 'data-lazy-src', 'data-opt-src', 'data-original' ) as $attr ) {
			$lazy = $tags->get_attribute( $attr );
			if ( is_string( $lazy ) && '' !== $lazy && ( '' === $src || str_starts_with( $src, 'data:' ) || str_contains( $src, 'placeholder' ) ) ) {
				$tags->set_attribute( 'src', $lazy );
				break;
			}
		}
	}
	$html = $tags->get_updated_html();

	// Builder headings are often h1 (the page has one h1: the title) or divs.
	$html = (string) preg_replace( '#<(/?)h1\b#i', '<$1h2', $html );

	// Block-level wrappers become line breaks so paragraphs stay apart.
	$html = (string) preg_replace( '#</?(div|section|article|aside|header|footer|main|nav)\b[^>]*>#i', "\n\n", $html );

	$html = wp_kses( $html, iws_sync_clean_allowed_html() );

	// Images and iframes with nothing to load, links with nothing in them.
	$html = (string) preg_replace( '#<img\b(?![^>]*\bsrc="(?:https?:)?//)[^>]*>#i', '', $html );
	$html = (string) preg_replace( '#<a\b[^>]*>(?:\s|&nbsp;)*</a>#i', '', $html );

	// Empty elements left behind, repeated until nothing changes.
	do {
		$before = $html;
		$html   = (string) preg_replace( '#<(p|strong|b|em|i|u|span|h[2-6]|li|ul|ol|figure|blockquote)\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>#i', '', $html );
	} while ( $html !== $before );

	$html = (string) preg_replace( '#^(?:\s|&nbsp;|\xC2\xA0)+$#m', '', $html );
	$html = str_replace( "\xC2\xA0", ' ', $html );
	$html = (string) preg_replace( "#[ \t]+\n#", "\n", $html );
	$html = (string) preg_replace( "#\n{3,}#", "\n\n", $html );

	return trim( $html );
}
