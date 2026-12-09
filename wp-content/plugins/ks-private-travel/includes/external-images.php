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
		$attr  = is_array( $attr ) ? $attr : array();
		$alt   = get_post_meta( $post_id, '_ks_image_alt', true );
		$class = isset( $attr['class'] ) ? $attr['class'] : '';
		$cover = false !== strpos( $class, 'wp-block-cover__image-background' );
		$set   = array();
		foreach ( array( 600, 900, 1400, 2000 ) as $w ) {
			$set[] = esc_url( add_query_arg( 'w', $w, $src ) ) . ' ' . $w . 'w';
		}
		$extra = '';
		foreach ( $attr as $key => $val ) {
			if ( 0 === strpos( $key, 'data-' ) ) {
				$extra .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $val ) );
			}
		}
		return sprintf(
			'<img src="%1$s" srcset="%2$s" sizes="%3$s" alt="%4$s" class="%5$s" style="%6$s"%7$s%8$s decoding="async">',
			esc_url( add_query_arg( 'w', $cover ? 2000 : 1200, $src ) ),
			esc_attr( implode( ', ', $set ) ),
			$cover ? '100vw' : '(max-width: 781px) 100vw, 33vw',
			esc_attr( $alt ),
			esc_attr( $class ),
			esc_attr( isset( $attr['style'] ) ? $attr['style'] : '' ),
			$extra,
			$cover ? ' fetchpriority="high"' : ' loading="lazy"'
		);
	},
	10,
	5
);
