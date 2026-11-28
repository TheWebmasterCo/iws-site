<?php
/**
 * Video URL helpers shared by blocks that embed video.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse a YouTube or Vimeo URL.
 *
 * @param string $url Public video URL as pasted by an editor.
 * @return array{provider:string,id:string}|null Null when the URL is not supported.
 */
function iws_blocks_parse_video_url( $url ) {
	$url = trim( (string) $url, " \n\r\t\v\0" );
	if ( '' === $url ) {
		return null;
	}

	if ( preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return array(
			'provider' => 'youtube',
			'id'       => $m[1],
		);
	}

	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
		return array(
			'provider' => 'vimeo',
			'id'       => $m[1],
		);
	}

	return null;
}

/**
 * Privacy-friendly autoplay embed URL for a parsed video.
 *
 * @param array{provider:string,id:string} $video Parsed video.
 * @return string
 */
function iws_blocks_video_embed_url( $video ) {
	if ( 'youtube' === $video['provider'] ) {
		return 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $video['id'] ) . '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
	}
	return 'https://player.vimeo.com/video/' . rawurlencode( $video['id'] ) . '?autoplay=1&dnt=1';
}

/**
 * Fallback poster when no image was chosen (YouTube only; Vimeo needs a chosen poster).
 *
 * @param array{provider:string,id:string} $video Parsed video.
 * @return string Empty string when none is available.
 */
function iws_blocks_video_fallback_poster( $video ) {
	if ( 'youtube' === $video['provider'] ) {
		return 'https://i.ytimg.com/vi/' . rawurlencode( $video['id'] ) . '/hqdefault.jpg';
	}
	return '';
}
