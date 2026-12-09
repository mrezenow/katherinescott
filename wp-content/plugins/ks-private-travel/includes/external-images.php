<?php
/**
 * Draft-stage images.
 *
 * The starter content tries to import each photo into the Media Library. Where the
 * server cannot download it, the remote URL is kept in `_ks_image_url` and these
 * filters render it wherever a featured image is expected, so the design works
 * before the final photography is in place.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remote image URL for a post, or ''.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function kspt_remote_image( $post_id ) {
	return (string) get_post_meta( $post_id, '_ks_image_url', true );
}

add_filter(
	'has_post_thumbnail',
	function ( $has, $post ) {
		$post = get_post( $post );
		return $has || ( $post && kspt_remote_image( $post->ID ) );
	},
	10,
	2
);

add_filter(
	'post_thumbnail_url',
	function ( $url, $post ) {
		$post = get_post( $post );
		if ( ! $url && $post && kspt_remote_image( $post->ID ) ) {
			$url = add_query_arg( 'w', 2000, kspt_remote_image( $post->ID ) );
		}
		return $url;
	},
	10,
	2
);

add_filter(
	'post_thumbnail_html',
	function ( $html, $post_id, $thumb_id, $size, $attr ) {
		$src = kspt_remote_image( $post_id );
		if ( $html || ! $src ) {
			return $html;
		}
		$alt   = get_post_meta( $post_id, '_ks_image_alt', true );
		$style = is_array( $attr ) && ! empty( $attr['style'] ) ? $attr['style'] : '';
		$set   = array();
		foreach ( array( 600, 900, 1400 ) as $w ) {
			$set[] = esc_url( add_query_arg( 'w', $w, $src ) ) . ' ' . $w . 'w';
		}
		return sprintf(
			'<img src="%1$s" srcset="%2$s" sizes="(max-width: 781px) 100vw, 33vw" alt="%3$s" style="%4$s" loading="lazy" decoding="async">',
			esc_url( add_query_arg( 'w', 1200, $src ) ),
			esc_attr( implode( ', ', $set ) ),
			esc_attr( $alt ),
			esc_attr( $style )
		);
	},
	10,
	5
);
