<?php
/**
 * Small rendering helpers shared by the block templates.
 *
 * @package Doruva_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline HTML allowed inside short text fields (titles, quotes, labels).
 *
 * @return array
 */
function doruva_blocks_inline_tags() {
	return array(
		'em'     => array(),
		'strong' => array(),
		'br'     => array(),
		'span'   => array( 'class' => true ),
		'a'      => array(
			'href'   => true,
			'rel'    => true,
			'target' => true,
		),
	);
}

/**
 * Escapes a short rich text value for output.
 *
 * @param string $text Text.
 * @return string
 */
function doruva_blocks_text( $text ) {
	return wp_kses( (string) $text, doruva_blocks_inline_tags() );
}

/**
 * Splits a multi-line field into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function doruva_blocks_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Returns an image tag for an attachment with srcset, sizes, width and height.
 *
 * @param int    $id    Attachment ID.
 * @param string $size  Registered size.
 * @param array  $attr  Extra attributes: class, sizes, loading (false for eager), fetchpriority, alt.
 * @return string
 */
function doruva_blocks_image( $id, $size = 'large', $attr = array() ) {
	$id = absint( $id );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	$defaults = array(
		'loading'  => 'lazy',
		'decoding' => 'async',
	);
	$attr     = array_merge( $defaults, $attr );
	if ( isset( $attr['alt'] ) && '' === $attr['alt'] ) {
		unset( $attr['alt'] );
	}
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * CSS value for a palette colour slug.
 *
 * @param string $slug     Palette slug.
 * @param string $fallback Fallback colour.
 * @return string
 */
function doruva_blocks_color( $slug, $fallback = 'transparent' ) {
	$slug = sanitize_key( (string) $slug );
	if ( '' === $slug ) {
		return $fallback;
	}
	return 'var(--wp--preset--color--' . $slug . ', ' . $fallback . ')';
}

/**
 * Formats a number for the current locale (e.g. 3,6 in Turkish).
 *
 * @param float|int|string $value    Value.
 * @param int              $decimals Decimals.
 * @return string
 */
function doruva_blocks_number( $value, $decimals = 0 ) {
	return number_format_i18n( (float) $value, max( 0, min( 3, (int) $decimals ) ) );
}

/**
 * Allowed SVG markup for logos (no scripts, no external references, no event handlers).
 *
 * @return array
 */
function doruva_blocks_svg_tags() {
	$common = array(
		'fill'              => true,
		'fill-rule'         => true,
		'clip-rule'         => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'stroke-miterlimit' => true,
		'stroke-dasharray'  => true,
		'stroke-dashoffset' => true,
		'stroke-opacity'    => true,
		'fill-opacity'      => true,
		'vector-effect'     => true,
		'opacity'           => true,
		'transform'         => true,
		'clip-path'         => true,
		'class'             => true,
		'id'                => true,
	);
	$shape  = array_merge(
		$common,
		array(
			'd'      => true,
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'x1'     => true,
			'x2'     => true,
			'y1'     => true,
			'y2'     => true,
			'points' => true,
		)
	);
	return array(
		'svg'      => array_merge(
			$common,
			array(
				'xmlns'           => true,
				'viewbox'         => true,
				'width'           => true,
				'height'          => true,
				'role'            => true,
				'aria-label'      => true,
				'aria-hidden'     => true,
				'focusable'       => true,
				'preserveaspectratio' => true,
			)
		),
		'title'    => array( 'id' => true ),
		'g'        => $common,
		'path'     => $shape,
		'rect'     => $shape,
		'circle'   => $shape,
		'ellipse'  => $shape,
		'line'     => $shape,
		'polyline' => $shape,
		'polygon'  => $shape,
		'clippath' => array( 'id' => true ),
		'defs'     => array(),
	);
}

/**
 * Sanitizes an inline SVG logo.
 *
 * @param string $svg SVG markup.
 * @return string
 */
function doruva_blocks_svg( $svg ) {
	$svg = (string) $svg;
	if ( false === stripos( $svg, '<svg' ) ) {
		return '';
	}
	$svg = preg_replace( '/<\?xml.*?\?>|<!--.*?-->|<!DOCTYPE.*?>/is', '', $svg );
	return wp_kses( $svg, doruva_blocks_svg_tags() );
}

/**
 * Builds a link tag from text and URL; returns plain text when the URL is empty.
 *
 * @param string $text  Link text.
 * @param string $url   URL.
 * @param string $class Class.
 * @return string
 */
function doruva_blocks_link( $text, $url, $class = '' ) {
	if ( '' === trim( (string) $text ) ) {
		return '';
	}
	if ( '' === trim( (string) $url ) ) {
		return '<span class="' . esc_attr( $class ) . '">' . esc_html( $text ) . '</span>';
	}
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
}

/**
 * The arrow icon used in links and buttons.
 *
 * @return string
 */
function doruva_blocks_arrow() {
	return '<svg class="doruva-blocks-arrow" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/**
 * Small drawn line icons (24 px grid, 1.6 px stroke, currentColor) used by the
 * departments, opening hours and package blocks.
 *
 * @return array<string,string> Icon name => inner SVG markup.
 */
function doruva_blocks_icons() {
	$icons = array(
		'heart'       => '<path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.3a4.3 4.3 0 0 1 7.5 2.5C19.5 15.4 12 20 12 20z"/><path d="M4.8 12.5h3.4l1.6-2.6 2.4 4.6 1.6-2h5.4"/>',
		'stethoscope' => '<path d="M6 3.5v5.2a4 4 0 0 0 8 0V3.5"/><path d="M10 12.7v1.8a4.8 4.8 0 0 0 9.6 0v-2"/><circle cx="19.6" cy="10.4" r="2.1"/>',
		'motion'      => '<circle cx="13" cy="4.8" r="2"/><path d="M7.5 21l2.6-6.4 3.6 3 1.8 3.4"/><path d="M10.1 14.6l1.6-5.6 3.8 2.8 2.7.4"/><path d="M11.7 9L8 10.8l-1.5 3"/>',
		'skin'        => '<circle cx="10.5" cy="10.5" r="6.2"/><path d="M15.1 15.1L20.5 20.5"/><circle cx="10.5" cy="10.5" r="1.6"/>',
		'leaf'        => '<path d="M5 19.5C5 11 10.5 5 20 4.2c0 9.3-5.6 15.3-15 15.3z"/><path d="M5 19.5l8.5-8.5"/>',
		'checkup'     => '<rect x="5.5" y="4.5" width="13" height="16.5" rx="2.5"/><path d="M9.5 4.5V3h5v1.5"/><path d="M9 13.2l2.2 2.2 4.1-4.4"/>',
		'lab'         => '<path d="M9 3h6"/><path d="M10 3v6.2L5.2 17.6A2.3 2.3 0 0 0 7.2 21h9.6a2.3 2.3 0 0 0 2-3.4L14 9.2V3"/><path d="M7.6 15h8.8"/>',
		'calendar'    => '<rect x="4" y="5" width="16" height="15.5" rx="2.5"/><path d="M8 3v4M16 3v4M4 10h16"/><path d="M9 14.6l2 2 4-4"/>',
		'phone'       => '<path d="M6.6 3.8l2.6-.3 1.6 4-1.9 1.4a11 11 0 0 0 5.2 5.2l1.4-1.9 4 1.6-.3 2.6a2 2 0 0 1-2.1 1.8C10.6 17.6 5.4 12.4 4.8 5.9a2 2 0 0 1 1.8-2.1z"/>',
		'message'     => '<path d="M4.5 18.8l1.2-3.6A7.6 7.6 0 1 1 9 18.4z"/><path d="M9 11h6M9 8.4h4.2"/>',
		'clock'       => '<circle cx="12" cy="12" r="8.2"/><path d="M12 7.6V12l3 1.8"/>',
		// Generic glyphs for creator blocks (deliberately not any platform's logo).
		'photo'       => '<rect x="3.5" y="5" width="17" height="14" rx="3"/><path d="M3.8 16.5l4.8-4.6 3.6 3.2 2.6-2.2 5.4 4.6"/><circle cx="15.6" cy="9.2" r="1.6"/>',
		'video'       => '<rect x="3" y="6" width="13" height="12" rx="3"/><path d="M16 10.4l5-3v9.2l-5-3"/>',
		'short'       => '<rect x="6.5" y="2.8" width="11" height="18.4" rx="3"/><path d="M10.6 9.6v4.8l3.8-2.4z"/>',
		'play'        => '<path d="M8 5.5v13l10-6.5z"/>',
		'mail'        => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="M4 7l8 6 8-6"/>',
		'pin'         => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.4"/>',
		'music'       => '<path d="M9 17.5V6l10-2v11"/><circle cx="6.8" cy="17.5" r="2.4"/><circle cx="16.8" cy="15" r="2.4"/>',
		'link'        => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3A4 4 0 0 0 11 18.7l1-1"/>',
		'bag'         => '<path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
		'tag'         => '<path d="M3.5 12.2V4.5h7.7l9.3 9.3-7.7 7.7z"/><circle cx="8" cy="9" r="1.5"/>',
		'gift'        => '<rect x="4" y="9" width="16" height="11" rx="1.5"/><path d="M3 9h18M12 9v11M12 9c-2.5 0-5-1-5-3s3-2 5 3c2-5 5-5 5-3s-2.5 3-5 3"/>',
		'plane'       => '<path d="M10.5 13.5L3.5 11l1.6-1.6 7.2.9 4.6-4.6a2 2 0 0 1 2.8 2.8l-4.6 4.6.9 7.2-1.6 1.6-2.5-7"/>',
		'pot'         => '<path d="M4.5 10h15v4.5a5 5 0 0 1-5 5h-5a5 5 0 0 1-5-5z"/><path d="M2.5 10h19M9 6.5c-.8-1 .8-2 0-3M13 6.5c-.8-1 .8-2 0-3"/>',
		'home'        => '<path d="M4 11l8-6.5 8 6.5"/><path d="M6 9.5V20h12V9.5M10 20v-5h4v5"/>',
		'sparkle'     => '<path d="M12 3c.8 4.6 2.4 6.2 7 7-4.6.8-6.2 2.4-7 7-.8-4.6-2.4-6.2-7-7 4.6-.8 6.2-2.4 7-7z"/><path d="M19 15.5c.3 1.6.9 2.2 2.5 2.5-1.6.3-2.2.9-2.5 2.5-.3-1.6-.9-2.2-2.5-2.5 1.6-.3 2.2-.9 2.5-2.5z"/>',
		'broom'       => '<path d="M15.5 3.5L11 10"/><path d="M8.5 9l6 4-2.8 7.5c-3-.6-6.2-2.8-8-5.4z"/><path d="M8 17l2-3M5.6 15.4l2.2-2.6"/>',
		'chat'        => '<path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 3.5V17A2.5 2.5 0 0 1 4 14.5z"/>',
		'download'    => '<path d="M12 4v11M7.5 10.5L12 15l4.5-4.5"/><path d="M5 19.5h14"/>',
		'eye'         => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
		'comment'     => '<path d="M20 11.5a7.5 7.5 0 0 1-11 6.6L4 19.5l1.4-4.4A7.5 7.5 0 1 1 20 11.5z"/>',
		'stack'       => '<rect x="7" y="7" width="13" height="13" rx="2.5"/><path d="M4 16V6.5A2.5 2.5 0 0 1 6.5 4H16"/>',
		'copy'        => '<rect x="8.5" y="8.5" width="12" height="12" rx="2.5"/><path d="M15.5 8.5V6A2.5 2.5 0 0 0 13 3.5H6A2.5 2.5 0 0 0 3.5 6v7A2.5 2.5 0 0 0 6 15.5h2.5"/>',
		'like'        => '<path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.3a4.3 4.3 0 0 1 7.5 2.5C19.5 15.4 12 20 12 20z"/>',
		'check'       => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	);
	/**
	 * Filters the drawn icons available to Doruva Blocks.
	 *
	 * @param array $icons Icon name => inner SVG markup (paths on a 24 px grid).
	 */
	return (array) apply_filters( 'doruva_blocks_icons', $icons );
}

/**
 * Returns one drawn icon as an inline, decorative SVG.
 *
 * @param string $name Icon name.
 * @return string
 */
function doruva_blocks_icon( $name ) {
	$icons = doruva_blocks_icons();
	$name  = sanitize_key( (string) $name );
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	$svg = '<svg class="doruva-blocks-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
	return wp_kses( $svg, doruva_blocks_svg_tags() );
}

/**
 * Normalises a phone number for tel: and wa.me links (digits and a leading +).
 *
 * @param string $phone Phone number as written.
 * @return string
 */
function doruva_blocks_phone_digits( $phone ) {
	$phone = (string) $phone;
	$plus  = 0 === strpos( trim( $phone ), '+' ) ? '+' : '';
	return $plus . preg_replace( '/\D+/', '', $phone );
}

/**
 * Estimated reading time of a post in whole minutes (at least 1).
 *
 * @param WP_Post|int $post Post.
 * @param int         $wpm  Words per minute.
 * @return int
 */
function doruva_blocks_reading_minutes( $post, $wpm = 200 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 0;
	}
	$text  = wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	/**
	 * Filters the reading speed used for reading-time estimates.
	 *
	 * @param int     $wpm  Words per minute.
	 * @param WP_Post $post Post.
	 */
	$wpm = max( 60, (int) apply_filters( 'doruva_blocks_words_per_minute', $wpm, $post ) );
	return max( 1, (int) ceil( $words / $wpm ) );
}

/**
 * Primary category of a post (first assigned category).
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function doruva_blocks_primary_category( $post_id ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0] : null;
}

/**
 * "8 min read" label.
 *
 * @param int $minutes Minutes.
 * @return string
 */
function doruva_blocks_minutes_label( $minutes ) {
	/* translators: %d: reading time in minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'doruva-blocks' ), $minutes );
}

/**
 * Allowed SVG markup for drawn interface screens: the logo set plus text,
 * gradients and a few presentation attributes. No scripts, no links, no
 * external references, no event handlers, no style attributes.
 *
 * @return array
 */
function doruva_blocks_screen_svg_tags() {
	$tags = doruva_blocks_svg_tags();
	$text = array(
		'font-family'       => true,
		'font-size'         => true,
		'font-weight'       => true,
		'letter-spacing'    => true,
		'text-anchor'       => true,
		'dominant-baseline' => true,
	);
	foreach ( array( 'svg', 'g', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon' ) as $tag ) {
		$tags[ $tag ] = array_merge( $tags[ $tag ], $text );
	}
	$shape                  = $tags['rect'];
	$tags['text']           = array_merge( $shape, array( 'dx' => true, 'dy' => true ) );
	$tags['tspan']          = $tags['text'];
	$gradient               = array(
		'id'                => true,
		'x1'                => true,
		'x2'                => true,
		'y1'                => true,
		'y2'                => true,
		'cx'                => true,
		'cy'                => true,
		'r'                 => true,
		'fx'                => true,
		'fy'                => true,
		'gradientunits'     => true,
		'gradienttransform' => true,
	);
	$tags['lineargradient'] = $gradient;
	$tags['radialgradient'] = $gradient;
	$tags['stop']           = array(
		'offset'       => true,
		'stop-color'   => true,
		'stop-opacity' => true,
	);
	return $tags;
}

/**
 * Sanitizes an inline SVG interface screen.
 *
 * @param string $svg SVG markup.
 * @return string
 */
function doruva_blocks_screen_svg( $svg ) {
	$svg = (string) $svg;
	if ( false === stripos( $svg, '<svg' ) ) {
		return '';
	}
	$svg = preg_replace( '/<\?xml.*?\?>|<!--.*?-->|<!DOCTYPE.*?>/is', '', $svg );
	return wp_kses( $svg, doruva_blocks_screen_svg_tags() );
}

/**
 * A small check or dash icon for comparison tables.
 *
 * @param bool $yes True for a check mark.
 * @return string
 */
function doruva_blocks_mark( $yes ) {
	if ( $yes ) {
		return '<svg class="doruva-blocks-mark is-yes" viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="9" fill="currentColor" opacity=".14"/><path d="M6 10.4l2.6 2.6L14 7.4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}
	return '<svg class="doruva-blocks-mark is-no" viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M6.5 10h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
}
