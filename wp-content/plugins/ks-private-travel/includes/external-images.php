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

/*
 * The first cover on a page is its main picture, and on phones the slowest thing to appear.
 * WordPress marks images with a known width as urgent, which skips covers that point at a
 * remote file (the home page) and marks a card further down instead. Mark the cover, and
 * tell WordPress the "urgent" place is taken.
 */
add_filter(
	'render_block_core/cover',
	function ( $html ) {
		static $seen = false;
		if ( $seen || is_admin() || false === strpos( $html, 'wp-block-cover__image-background' ) ) {
			return $html;
		}
		$seen = true;
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-cover__image-background' ) ) || 'IMG' !== $tags->get_tag() || $tags->get_attribute( 'loading' ) ) {
			return $html;
		}
		$tags->set_attribute( 'fetchpriority', 'high' );
		wp_high_priority_element_flag( false );
		if ( false !== strpos( (string) $tags->get_attribute( 'src' ), 'images.unsplash.com' ) ) {
			add_filter(
				'wp_resource_hints',
				function ( $urls, $type ) {
					return 'preconnect' === $type ? array_merge( $urls, array( 'https://images.unsplash.com' ) ) : $urls;
				},
				10,
				2
			);
		}
		return $tags->get_updated_html();
	},
	20
);

/*
 * Draft photos placed directly in patterns (cover and image blocks) point at one
 * large Unsplash file. Give them a srcset so phones download a phone-sized image.
 * Media Library images get this from WordPress itself, so this does nothing once
 * the final photography is uploaded.
 */
$kspt_unsplash_srcset = function ( $html ) {
	if ( false === strpos( $html, 'images.unsplash.com' ) || false !== strpos( $html, 'srcset=' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<img\b([^>]*?)\ssrc="(https://images\.unsplash\.com/[^"?]+)\?([^"]*)"#',
		function ( $m ) {
			$crop = preg_match( '/\brect=[\d,]+/', $m[3], $rect ) ? $rect[0] . '&' : '';
			$set  = array();
			foreach ( array( 640, 800, 1024, 1200, 1600, 2400 ) as $w ) {
				$set[] = esc_url( $m[2] . '?' . $crop . 'w=' . $w . '&q=65&auto=format&fit=crop' ) . ' ' . $w . 'w';
			}
			$sizes = false !== strpos( $m[1], 'wp-block-cover__image-background' ) ? '100vw' : '(max-width: 781px) 100vw, 50vw';
			return '<img' . $m[1] . ' src="' . esc_url( $m[2] . '?' . $crop . 'w=1600&q=65&auto=format&fit=crop' ) . '" srcset="' . esc_attr( implode( ', ', $set ) ) . '" sizes="' . $sizes . '"';
		},
		$html
	);
};
add_filter( 'render_block_core/cover', $kspt_unsplash_srcset );
add_filter( 'render_block_core/image', $kspt_unsplash_srcset );
unset( $kspt_unsplash_srcset );

/**
 * Credit under the main picture, for photos whose licence asks for one on the page (CC BY).
 *
 * It belongs to the photo, so it goes when another main picture is chosen.
 */
add_filter(
	'render_block_core/post-content',
	function ( $html ) {
		$credit = is_singular() ? (string) get_post_meta( (int) get_post_thumbnail_id( get_queried_object_id() ), '_kspt_credit', true ) : '';
		return $credit ? '<p class="ks-photo-credit" style="max-width:none;margin:.75rem 0 0;text-align:right;font-size:.75rem">' . wp_kses( $credit, array( 'a' => array( 'href' => true ) ) ) . '</p>' . $html : $html;
	}
);
