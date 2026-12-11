<?php
/**
 * Testimonials: a "Testimonials" post type and the [ks_testimonials] carousel.
 *
 * Each testimonial is a post: title = client name as it should appear
 * ("Sarah & James, London"), content = the quote, excerpt = the trip
 * ("Honeymoon in the Maldives"). Optional custom fields:
 *   _ks_source      "google" to show a small Google badge.
 *   _ks_source_url  link to the original review.
 *
 * Google reviews: set the "Google reviews link" in Settings → Travel Collection to
 * add a "Read all reviews on Google" link under the carousel. To pull reviews in
 * automatically later, hook the `kspt_testimonials` filter (see README).
 *
 * No Review / AggregateRating schema is output on purpose: Google ignores
 * self-serving reviews of a business on its own site.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'ks_testimonial',
			array(
				'labels'        => array(
					'name'          => __( 'Testimonials', 'ks-private-travel' ),
					'singular_name' => __( 'Testimonial', 'ks-private-travel' ),
					'add_new_item'  => __( 'Add testimonial', 'ks-private-travel' ),
					'edit_item'     => __( 'Edit testimonial', 'ks-private-travel' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-format-quote',
				'menu_position' => 23,
				'supports'      => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields' ),
			)
		);
	}
);

/**
 * Testimonials to show, as plain arrays so other sources can be merged in.
 *
 * @param int $limit Maximum number.
 * @return array[] Each: quote, name, trip, source, url.
 */
function kspt_get_testimonials( $limit = 8 ) {
	$items = array();
	foreach ( get_posts(
		array(
			'post_type'   => 'ks_testimonial',
			'numberposts' => $limit,
			'orderby'     => 'menu_order date',
			'order'       => 'ASC',
		)
	) as $p ) {
		$items[] = array(
			'quote'  => trim( wp_strip_all_tags( $p->post_content ) ),
			'name'   => get_the_title( $p ),
			'trip'   => $p->post_excerpt,
			'source' => (string) get_post_meta( $p->ID, '_ks_source', true ),
			'url'    => (string) get_post_meta( $p->ID, '_ks_source_url', true ),
		);
	}
	/**
	 * Filter the testimonials before display, e.g. to merge in Google reviews.
	 *
	 * @param array[] $items Testimonials.
	 */
	return apply_filters( 'kspt_testimonials', $items );
}

add_shortcode(
	'ks_testimonials',
	function () {
		$items = kspt_get_testimonials();
		if ( ! $items ) {
			return '';
		}
		wp_enqueue_script(
			'kspt-testimonials',
			plugins_url( 'assets/testimonials.js', KSPT_FILE ),
			array(),
			'0.2.0',
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$google = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.35 11.1H12v2.98h5.35c-.23 1.43-1.66 4.2-5.35 4.2a5.98 5.98 0 0 1 0-11.96c1.84 0 3.07.78 3.78 1.46l2.58-2.49A9.4 9.4 0 0 0 12 2.6a9.4 9.4 0 1 0 0 18.8c5.42 0 9.02-3.81 9.02-9.18 0-.62-.07-1.09-.15-1.56z"/></svg>';

		$slides = '';
		foreach ( array_values( $items ) as $i => $t ) {
			$badge   = 'google' === $t['source'] ? '<span class="ks-quote__source">' . $google . esc_html__( 'Google review', 'ks-private-travel' ) . '</span>' : '';
			$name    = $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '" rel="noopener" target="_blank">' . esc_html( $t['name'] ) . '</a>' : esc_html( $t['name'] );
			$slides .= sprintf(
				'<figure class="ks-quote%7$s" role="group" aria-roledescription="slide" aria-label="%1$s"><div class="ks-quote__stars" aria-label="%2$s">★★★★★</div><blockquote>%3$s</blockquote><figcaption><span class="ks-quote__name">%4$s</span>%5$s%6$s</figcaption></figure>',
				/* translators: 1: slide number, 2: total */
				esc_attr( sprintf( __( '%1$d of %2$d', 'ks-private-travel' ), $i + 1, count( $items ) ) ),
				esc_attr__( 'Five stars', 'ks-private-travel' ),
				wpautop( esc_html( $t['quote'] ) ),
				$name,
				$t['trip'] ? '<span class="ks-quote__trip">' . esc_html( $t['trip'] ) . '</span>' : '',
				$badge,
				strlen( $t['quote'] ) > 280 ? ' ks-quote--long' . ( strlen( $t['quote'] ) > 600 ? ' ks-quote--xlong' : '' ) : ''
			);
		}

		$more = kspt_opt( 'google_reviews' ) ? '<p class="ks-reviews-link"><a href="' . esc_url( kspt_opt( 'google_reviews' ) ) . '" rel="noopener" target="_blank">' . $google . esc_html__( 'Read all reviews on Google', 'ks-private-travel' ) . '</a></p>' : '';

		return '<div class="ks-carousel" aria-roledescription="carousel" aria-label="' . esc_attr__( 'Client testimonials', 'ks-private-travel' ) . '">'
			. '<div class="ks-carousel__track" tabindex="0">' . $slides . '</div>'
			. '<div class="ks-carousel__controls"><button type="button" class="ks-carousel__prev" aria-label="' . esc_attr__( 'Previous testimonial', 'ks-private-travel' ) . '">←</button><div class="ks-carousel__dots"></div><button type="button" class="ks-carousel__next" aria-label="' . esc_attr__( 'Next testimonial', 'ks-private-travel' ) . '">→</button></div>'
			. '</div>' . $more;
	}
);
