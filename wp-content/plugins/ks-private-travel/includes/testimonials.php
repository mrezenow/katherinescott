<?php
/**
 * Testimonials: a "Testimonials" post type, the [ks_testimonials] carousel and the
 * [ks_testimonials_list] page.
 *
 * Each testimonial is a post: title = client name as it should appear
 * ("Sarah & James, London"), content = the quote, excerpt = the trip
 * ("Honeymoon in the Maldives"). The "Review details" box adds:
 *   _ks_date        when the client wrote it (Y-m-d). Sets the order and is shown.
 *   _ks_stars       1 to 5, or 0 for none.
 *   _ks_short       shorter version for the carousel.
 *   _ks_source      "google" to show a small Google badge.
 *   _ks_source_url  link to the original review.
 *
 * Newest first everywhere. Without a date, the day the testimonial was added counts.
 *
 * Google reviews: set the "Google reviews link" in Settings → Travel Collection to
 * add a "Read all reviews on Google" link. To pull reviews in automatically later,
 * hook the `kspt_testimonials` filter (see README).
 *
 * No Review / AggregateRating schema is output on purpose: Google gives no stars to
 * reviews of a business on its own site.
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
 * Testimonials to show, newest first, as plain arrays so other sources can be merged in.
 *
 * @param int $limit Maximum number, or 0 for all.
 * @return array[] Each: id, quote, short, name, trip, date, added, order, stars, source, url.
 */
function kspt_get_testimonials( $limit = 0 ) {
	$items = array();
	foreach ( get_posts(
		array(
			'post_type'   => 'ks_testimonial',
			'numberposts' => -1,
		)
	) as $p ) {
		$items[] = array(
			'id'     => 'testimonial-' . $p->ID,
			'quote'  => trim( wp_strip_all_tags( $p->post_content ) ),
			'short'  => trim( (string) get_post_meta( $p->ID, '_ks_short', true ) ),
			'name'   => get_the_title( $p ),
			'trip'   => $p->post_excerpt,
			'date'   => (string) get_post_meta( $p->ID, '_ks_date', true ),
			'added'  => $p->post_date,
			'order'  => (int) $p->menu_order,
			'stars'  => kspt_testimonial_stars( $p->ID ),
			'source' => (string) get_post_meta( $p->ID, '_ks_source', true ),
			'url'    => (string) get_post_meta( $p->ID, '_ks_source_url', true ),
		);
	}
	/**
	 * Filter the testimonials before they are sorted, e.g. to merge in Google reviews.
	 *
	 * An added item needs quote, name and date (Y-m-d); the other keys are optional.
	 *
	 * @param array[] $items Testimonials.
	 */
	$items = (array) apply_filters( 'kspt_testimonials', $items );
	$blank = array_fill_keys( array( 'id', 'quote', 'short', 'name', 'trip', 'date', 'added', 'source', 'url' ), '' ) + array(
		'order' => 0,
		'stars' => 0,
	);
	foreach ( $items as $i => $item ) {
		$items[ $i ] = array_merge( $blank, $item );
	}
	usort(
		$items,
		function ( $a, $b ) {
			$day_a = substr( $a['date'] ? $a['date'] : $a['added'], 0, 10 );
			$day_b = substr( $b['date'] ? $b['date'] : $b['added'], 0, 10 );
			// Same day: the "Order" field, then the latest added.
			return array( $day_b, $a['order'], $b['added'] ) <=> array( $day_a, $b['order'], $a['added'] );
		}
	);
	return $limit > 0 ? array_slice( $items, 0, $limit ) : $items;
}

/**
 * Stars a client gave, 0 to 5.
 *
 * Testimonials added before version 0.7.0 have no saved value. All were five stars.
 *
 * @param int $post_id Testimonial.
 * @return int
 */
function kspt_testimonial_stars( $post_id ) {
	return metadata_exists( 'post', $post_id, '_ks_stars' ) ? min( 5, max( 0, (int) get_post_meta( $post_id, '_ks_stars', true ) ) ) : 5;
}

/**
 * Address of the Testimonials page, or '' while there is none.
 *
 * @return string
 */
function kspt_testimonials_url() {
	$page = get_page_by_path( 'testimonials' );
	return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

/**
 * The Google "G", in the surrounding text colour.
 *
 * @return string SVG.
 */
function kspt_google_icon() {
	return '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.35 11.1H12v2.98h5.35c-.23 1.43-1.66 4.2-5.35 4.2a5.98 5.98 0 0 1 0-11.96c1.84 0 3.07.78 3.78 1.46l2.58-2.49A9.4 9.4 0 0 0 12 2.6a9.4 9.4 0 1 0 0 18.8c5.42 0 9.02-3.81 9.02-9.18 0-.62-.07-1.09-.15-1.56z"/></svg>';
}

/**
 * Pieces of one testimonial that the carousel and the page share, escaped.
 *
 * @param array $t Testimonial.
 * @return string[] stars, name, badge.
 */
function kspt_testimonial_parts( $t ) {
	$stars = (int) $t['stars'];
	return array(
		'stars' => $stars ? sprintf(
			'<div class="ks-quote__stars" role="img" aria-label="%1$s">%2$s</div>',
			/* translators: %d: number of stars */
			esc_attr( sprintf( _n( '%d star out of five', '%d stars out of five', $stars, 'ks-private-travel' ), $stars ) ),
			str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars )
		) : '',
		'name'  => '<span class="ks-quote__name">' . ( $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '" rel="noopener" target="_blank">' . esc_html( $t['name'] ) . '</a>' : esc_html( $t['name'] ) ) . '</span>',
		'badge' => 'google' === $t['source'] ? '<span class="ks-quote__source">' . kspt_google_icon() . esc_html__( 'Google review', 'ks-private-travel' ) . '</span>' : '',
	);
}

/**
 * "Read all reviews on Google", once the link is saved in Settings → Travel Collection.
 *
 * @return string
 */
function kspt_google_reviews_link() {
	return kspt_opt( 'google_reviews' ) ? '<p class="ks-reviews-link"><a href="' . esc_url( kspt_opt( 'google_reviews' ) ) . '" rel="noopener" target="_blank">' . kspt_google_icon() . esc_html__( 'Read all reviews on Google', 'ks-private-travel' ) . '</a></p>' : '';
}

/*
 * [ks_testimonials] The carousel: the 12 newest, or [ks_testimonials limit="6"].
 */
add_shortcode(
	'ks_testimonials',
	function ( $atts ) {
		$atts  = shortcode_atts( array( 'limit' => 12 ), $atts, 'ks_testimonials' );
		$items = kspt_get_testimonials( (int) $atts['limit'] );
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

		$page   = kspt_testimonials_url();
		$slides = '';
		foreach ( $items as $i => $t ) {
			$part    = kspt_testimonial_parts( $t );
			$quote   = $t['short'] ? $t['short'] : $t['quote'];
			$slides .= sprintf(
				'<figure class="ks-quote%7$s" role="group" aria-roledescription="slide" aria-label="%1$s">%2$s<blockquote>%3$s</blockquote><figcaption>%4$s%5$s%6$s</figcaption></figure>',
				/* translators: 1: slide number, 2: total */
				esc_attr( sprintf( __( '%1$d of %2$d', 'ks-private-travel' ), $i + 1, count( $items ) ) ),
				$part['stars'],
				wpautop( esc_html( $quote ) ),
				$part['name'],
				$t['trip'] ? '<span class="ks-quote__trip">' . esc_html( $t['trip'] ) . '</span>' : '',
				$part['badge'] . ( $t['short'] && $page && $t['id'] ? '<a class="ks-quote__more" href="' . esc_url( $page . '#' . $t['id'] ) . '">' . esc_html__( 'Read in full', 'ks-private-travel' ) . '<span class="screen-reader-text"> – ' . esc_html( $t['trip'] ? $t['trip'] : $t['name'] ) . '</span></a>' : '' ),
				strlen( $quote ) > 280 ? ' ks-quote--long' . ( strlen( $quote ) > 600 ? ' ks-quote--xlong' : '' ) : ''
			);
		}

		return '<div class="ks-carousel" aria-roledescription="carousel" aria-label="' . esc_attr__( 'Client testimonials', 'ks-private-travel' ) . '">'
			. '<div class="ks-carousel__track" tabindex="0">' . $slides . '</div>'
			. '<div class="ks-carousel__controls"><button type="button" class="ks-carousel__prev" aria-label="' . esc_attr__( 'Previous testimonial', 'ks-private-travel' ) . '">←</button><div class="ks-carousel__dots"></div><button type="button" class="ks-carousel__next" aria-label="' . esc_attr__( 'Next testimonial', 'ks-private-travel' ) . '">→</button></div>'
			. '</div>'
			. ( $page ? '<p class="ks-reviews-link"><a href="' . esc_url( $page ) . '">' . esc_html__( 'Read all testimonials', 'ks-private-travel' ) . '</a></p>' : '' )
			. kspt_google_reviews_link();
	}
);

/*
 * [ks_testimonials_list] Every testimonial in full, for the Testimonials page.
 */
add_shortcode(
	'ks_testimonials_list',
	function () {
		$rows = '';
		foreach ( kspt_get_testimonials() as $t ) {
			$part  = kspt_testimonial_parts( $t );
			$time  = $t['date'] ? strtotime( $t['date'] ) : 0;
			$rows .= sprintf(
				'<article class="ks-words__item"%1$s><header class="ks-words__trip">%2$s%3$s%4$s</header><figure class="ks-words__quote">%5$s<blockquote>%6$s</blockquote></figure></article>',
				$t['id'] ? ' id="' . esc_attr( $t['id'] ) . '"' : '',
				$t['trip'] ? '<h2>' . esc_html( $t['trip'] ) . '</h2>' . $part['name'] : '<h2>' . $part['name'] . '</h2>',
				$time ? '<time datetime="' . esc_attr( gmdate( 'Y-m', $time ) ) . '">' . esc_html( date_i18n( 'F Y', $time ) ) . '</time>' : '',
				$part['badge'],
				$part['stars'],
				wpautop( esc_html( $t['quote'] ) )
			);
		}
		return $rows ? '<div class="ks-words">' . $rows . '</div>' . kspt_google_reviews_link() : '';
	}
);

add_action(
	'add_meta_boxes_ks_testimonial',
	function () {
		add_meta_box( 'kspt-review', __( 'Review details', 'ks-private-travel' ), 'kspt_review_box', 'ks_testimonial', 'side', 'high' );
	}
);

/**
 * The "Review details" box on the edit screen.
 *
 * @param WP_Post $post Testimonial.
 */
function kspt_review_box( $post ) {
	wp_nonce_field( 'kspt_review', 'kspt_review_nonce' );
	$meta  = function ( $key ) use ( $post ) {
		return (string) get_post_meta( $post->ID, $key, true );
	};
	$stars = 'auto-draft' === $post->post_status ? 0 : kspt_testimonial_stars( $post->ID );
	echo '<p><label for="ks_date"><strong>' . esc_html__( 'Date written', 'ks-private-travel' ) . '</strong></label><br><input type="date" id="ks_date" name="ks_date" value="' . esc_attr( $meta( '_ks_date' ) ) . '"><br><span class="description">' . esc_html__( 'The newest shows first, and the month appears on the Testimonials page. If blank, the day it was added sets its place and no date is shown.', 'ks-private-travel' ) . '</span></p>';
	echo '<p><label for="ks_stars"><strong>' . esc_html__( 'Stars the client gave', 'ks-private-travel' ) . '</strong></label><br><select id="ks_stars" name="ks_stars">';
	foreach ( array( 5, 4, 3, 2, 1, 0 ) as $n ) {
		echo '<option value="' . (int) $n . '"' . selected( $stars, $n, false ) . '>' . esc_html( $n ? str_repeat( '★', $n ) : __( 'None shown', 'ks-private-travel' ) ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="ks_short"><strong>' . esc_html__( 'Shorter version for the carousel (optional)', 'ks-private-travel' ) . '</strong></label><br><textarea id="ks_short" name="ks_short" rows="4" class="large-text">' . esc_textarea( $meta( '_ks_short' ) ) . '</textarea><span class="description">' . esc_html__( 'Use the client’s own words, with … where something is left out. The full text always shows on the Testimonials page.', 'ks-private-travel' ) . '</span></p>';
	echo '<p><label><input type="checkbox" name="ks_google" value="1"' . checked( $meta( '_ks_source' ), 'google', false ) . '> ' . esc_html__( 'This is a Google review', 'ks-private-travel' ) . '</label></p>';
	echo '<p><label for="ks_source_url"><strong>' . esc_html__( 'Link to the original review (optional)', 'ks-private-travel' ) . '</strong></label><br><input type="url" id="ks_source_url" name="ks_source_url" class="large-text" value="' . esc_attr( $meta( '_ks_source_url' ) ) . '"></p>';
}

add_action(
	'save_post_ks_testimonial',
	function ( $post_id ) {
		if ( ! isset( $_POST['kspt_review_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kspt_review_nonce'] ), 'kspt_review' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$date = isset( $_POST['ks_date'] ) ? sanitize_text_field( wp_unslash( $_POST['ks_date'] ) ) : '';
		update_post_meta( $post_id, '_ks_date', preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : '' );
		update_post_meta( $post_id, '_ks_stars', isset( $_POST['ks_stars'] ) ? min( 5, absint( $_POST['ks_stars'] ) ) : 0 );
		update_post_meta( $post_id, '_ks_short', isset( $_POST['ks_short'] ) ? wp_slash( sanitize_textarea_field( wp_unslash( $_POST['ks_short'] ) ) ) : '' );
		update_post_meta( $post_id, '_ks_source', empty( $_POST['ks_google'] ) ? '' : 'google' );
		update_post_meta( $post_id, '_ks_source_url', isset( $_POST['ks_source_url'] ) ? esc_url_raw( wp_unslash( $_POST['ks_source_url'] ) ) : '' );
	}
);

/*
 * Show the trip and date in the wp-admin list, so two clients with the same name can be told apart.
 */
add_filter(
	'manage_ks_testimonial_posts_columns',
	function ( $columns ) {
		return array_slice( $columns, 0, 2, true ) + array(
			'ks_trip'    => __( 'Trip', 'ks-private-travel' ),
			'ks_written' => __( 'Date written', 'ks-private-travel' ),
		) + $columns;
	}
);
add_action(
	'manage_ks_testimonial_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'ks_trip' === $column ) {
			echo esc_html( get_post_field( 'post_excerpt', $post_id ) );
		} elseif ( 'ks_written' === $column ) {
			$date = (string) get_post_meta( $post_id, '_ks_date', true );
			echo esc_html( $date ? date_i18n( 'j F Y', strtotime( $date ) ) : '—' );
		}
	},
	10,
	2
);
