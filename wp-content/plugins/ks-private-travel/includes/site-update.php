<?php
/**
 * Applies the changes agreed on 24, 29 and 31 December 2026 and 1 January 2027 to a site that is already live.
 *
 * Page text and photos live in the database, so a new theme or plugin file cannot change
 * them. Each step here looks for the original wording or photo and replaces only that;
 * if it has been edited by hand, the step is skipped and reported. Page edits are saved
 * as normal WordPress revisions, so they can be undone from the editor.
 *
 * About sixty photos are downloaded, which is more than one page load allows on shared
 * hosting. The run therefore stops after a set time and carries on when called again:
 * finished steps report "Already done" and imported photos are reused.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run every step.
 *
 * @param int $seconds Stop starting new work after this long. 0 = no limit.
 * @return array { log: string[], done: int, total: int, finished: bool }
 */
function kspt_run_site_update( $seconds = 0 ) {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // Photo downloads can outlast a 30-second limit.
	}
	kspt_out_of_time( $seconds ? time() + $seconds : PHP_INT_MAX );

	$data        = require KSPT_DIR . 'includes/starter-data.php';
	$experiences = array_column( $data['experiences'], null, 0 );

	// Each step is [ function, arguments... ]. It returns log lines, or null if it ran out of time.
	$steps = array(
		array( 'kspt_update_about_photo' ),
		array( 'kspt_update_about_protection' ),
		array( 'kspt_update_company_details' ),
		array( 'kspt_update_links' ),
		array( 'kspt_update_instagram' ),
		array( 'kspt_add_terms_page' ),
		array( 'kspt_add_privacy_page' ),
		array( 'kspt_update_faqs' ),
		array( 'kspt_select_wording' ),
		array( 'kspt_update_privacy_text' ),
		array( 'kspt_replace_text', 'terms-and-conditions', 'We work in partnership with Select World Travel (ABTA 89917, ATOL 3262) and act as its agent when arranging your booking.', 'We work in partnership with Select World Travel (ABTA 89917, ATOL 3262), a trading name of Select Worldchoice Limited (company number 03514295), and act as its agent when arranging your booking.', 'Terms and conditions: legal name of Select World Travel' ),
		array( 'kspt_replace_passages', 'terms-and-conditions', array( 'Protection varies depending on what you book. We will confirm what applies before you book.' => 'All holidays are covered by ATOL and/or ABTA financial protection. We will confirm which applies before you book.' ), 'Terms and conditions: all holidays covered by ATOL and/or ABTA' ),
		array(
			'kspt_replace_passages',
			'contact',
			array(
				'When you book a package holiday, you will benefit from full financial protection, and I’ll explain what applies before you book.' => 'Every holiday is covered by ATOL and/or ABTA financial protection, and I’ll explain which applies before you book.',
				'Protection depends on what you book, and I’ll explain what applies before you commit.' => 'All holidays are covered by ATOL and/or ABTA financial protection, and I’ll explain which applies before you commit.',
			),
			'Contact FAQs: all holidays covered by ATOL and/or ABTA',
		),
		array(
			'kspt_replace_passages',
			'privacy-policy',
			array(
				'Registered office: 8 Otley Old Road, Leeds, LS16 6HD.' => 'Our registered office is given in our <a href="/terms-and-conditions/">terms and conditions</a>.',
				'Katherine Scott Travel Collection Ltd, 8 Otley Old Road, Leeds, LS16 6HD<br>' => 'Katherine Scott Travel Collection Ltd<br>',
				'when you contact us by telephone, email or social media.' => 'when you contact us by telephone, email, WhatsApp or social media.',
				'including Select World Travel, Facebook and Instagram. Their own privacy policies apply when you visit them or contact us through them.' => 'including Select World Travel, Facebook, Instagram, LinkedIn, Google and WhatsApp. Their own privacy policies apply when you visit them or contact us through them. If you message us on WhatsApp, we receive your telephone number, your profile name and whatever you send. Please do not send card details, passport copies or health information that way.',
				'Revised: 31 December 2026' => 'Revised: 1 January 2027',
			),
			'Privacy policy: address removed, WhatsApp added',
		),
		array( 'kspt_update_hero_button' ),
		array( 'kspt_update_hero_line' ),
		array( 'kspt_add_local_section' ),
		array( 'kspt_update_about_line', $data['pages']['about-me'][3] ),
		array( 'kspt_remove_destinations_intro' ),
		array( 'kspt_update_destinations_line', $data['pages']['destinations'][3] ),
		array( 'kspt_swap_photo', array( 'destinations' ), 'page', array( 'silvia trigo', 'destinations-world-map.jpg', 'Angelo Casto' ), $data['pages']['destinations'][4], 'Destinations: main picture' ),
		array( 'kspt_swap_photo', array( 'experiences' ), 'page', array( 'Roberto Nickson' ), $data['pages']['experiences'][4], 'Experiences: main picture' ),
		array( 'kspt_swap_city_breaks', $experiences['Wellness'], array_search( 'Wellness', array_column( $data['experiences'], 0 ), true ) ),
		array( 'kspt_add_testimonials_page' ),
	);
	foreach ( $data['testimonials'] as $order => $t ) {
		if ( $order < 5 ) { // The five of 29 December. The older four came with the first import.
			$steps[] = array( 'kspt_add_testimonial', $t, $order );
		}
	}
	foreach ( array( 'experiences', 'destinations' ) as $group ) {
		foreach ( $data[ $group ] as $order => $item ) {
			$steps[] = array( 'kspt_update_entry', 'experiences' === $group ? 'ks_experience' : 'ks_destination', $item, $order, $data );
		}
	}
	$steps[] = array( 'kspt_swap_photo', array( 'grand-rail-journeys' ), 'ks_experience', array( 'Jennifer Latuperisa-Andresen', 'Florian Marette' ), $experiences['Grand Rail Journeys'][2], 'Grand Rail Journeys: main picture' );
	$steps[] = array( 'kspt_swap_photo', array( 'villa-stays', 'villas-private-homes' ), 'ks_experience', array( 'VJ Von Art' ), $experiences['Villa Stays'][2], 'Villa Stays: main picture' );
	$steps[] = array( 'kspt_swap_photo', array( 'sporting-journeys-vip-events' ), 'ks_experience', array( 'Wyatt Simpson', 'Karlis Reimanis' ), $experiences['Sporting Journeys & VIP Events'][2], 'Sporting Journeys: main picture' );
	$steps[] = array( 'kspt_swap_photo', array( 'wellness' ), 'ks_experience', array( 'Patrick Robert Doyle' ), $experiences['Wellness'][2], 'Wellness: main picture' );
	$steps[] = array( 'kspt_make_room_for_sport' );
	foreach ( $data['old_places'] as $old => $new ) {
		$steps[] = array( 'kspt_retire_place', $old, $new );
	}
	$steps[] = array( 'kspt_check_leftovers' );

	$log  = array();
	$done = 0;
	foreach ( $steps as $step ) {
		$lines = kspt_out_of_time() ? null : call_user_func_array( array_shift( $step ), $step );
		if ( null === $lines ) {
			break;
		}
		$log = array_merge( $log, (array) $lines );
		++$done;
	}
	return array(
		'log'      => $log,
		'done'     => $done,
		'total'    => count( $steps ),
		'finished' => count( $steps ) === $done,
	);
}

/**
 * Whether this page load has used its time. Passing a timestamp sets the limit.
 *
 * @param int|null $limit New limit.
 * @return bool
 */
function kspt_out_of_time( $limit = null ) {
	static $until = PHP_INT_MAX;
	if ( null !== $limit ) {
		$until = $limit;
	}
	return time() >= $until;
}

/**
 * Text for a destination or experience, with its photos in place.
 *
 * @param string $file    Body file in includes/content/.
 * @param int    $post_id Post the photos belong to, or 0.
 * @param array  $data    Starter data.
 * @return string|null Block markup, or null if time ran out before every photo was in.
 */
function kspt_entry_body( $file, $post_id, $data ) {
	$body = (string) file_get_contents( KSPT_DIR . 'includes/content/' . $file . '.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
	preg_match_all( '#<!-- kspt-photo:([a-z-]+) -->#', $body, $marks );
	foreach ( $marks[1] as $n => $key ) {
		if ( kspt_out_of_time() ) {
			return null;
		}
		$photo = $data['inline'][ $key ];
		$id    = kspt_import_photo( $photo, $post_id, 2000 );
		$block = sprintf(
			'<!-- wp:image {%1$s"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide"} -->' . "\n"
			. '<figure class="wp-block-image alignwide size-full"><img src="%2$s" alt="%3$s"%4$s style="aspect-ratio:3/2;object-fit:cover"/></figure>' . "\n"
			. '<!-- /wp:image -->',
			$id ? '"id":' . $id . ',' : '',
			esc_url( $id ? wp_get_attachment_url( $id ) : kspt_photo_url( $photo ) . '&w=1600' ),
			esc_attr( $photo[3] ),
			$id ? ' class="wp-image-' . $id . '"' : ''
		);
		$body = str_replace( $marks[0][ $n ], $block, $body );
	}
	return $body;
}

/**
 * Create a destination or experience, or give an existing one its new name, text and summary.
 *
 * Only the first draft's wording is replaced. A page whose photos could not be downloaded
 * shows them from Unsplash and is tried again on the next run.
 *
 * @param string $type  Post type.
 * @param array  $item  [ title, excerpt, photo, body file ].
 * @param int    $order Menu order.
 * @param array  $data  Starter data.
 * @return string[]|null Log lines, or null if time ran out.
 */
function kspt_update_entry( $type, $item, $order, $data ) {
	list( $title, $excerpt, $photo, $file ) = $item;

	$slug = sanitize_title( $title );
	$old  = isset( $data['renamed'][ $title ] ) ? $data['renamed'][ $title ] : null;
	$post = get_page_by_path( $slug, OBJECT, $type );
	if ( ! $post && $old ) {
		$post = get_page_by_path( $old[1], OBJECT, $type );
	}

	if ( ! $post ) {
		foreach ( array_filter( array( $slug, $old ? $old[1] : '' ) ) as $name ) {
			if ( get_page_by_path( $name . '__trashed', OBJECT, $type ) ) {
				return array( "Not changed – {$title} (it is in the Bin)" );
			}
		}
		$body = kspt_entry_body( $file, 0, $data );
		if ( null === $body ) {
			return null;
		}
		$log = kspt_add_entry(
			array(
				'post_type'    => $type,
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_excerpt' => $excerpt,
				'post_content' => wp_slash( $body ),
				'menu_order'   => $order,
			),
			$photo
		);
		$new = get_page_by_path( $slug, OBJECT, $type );
		if ( ! $new ) {
			return array( "Failed – {$log}" );
		}
		update_post_meta( $new->ID, '_kspt_body', md5( $new->post_content ) );
		return array( "Changed – {$title}: page" );
	}

	$log = array();
	if ( ! has_post_thumbnail( $post ) ) { // An earlier run stopped before the main picture was in.
		kspt_set_photo( $post->ID, $photo );
	}

	$ours   = get_post_meta( $post->ID, '_kspt_body', true );
	$first  = false !== strpos( $post->post_content, 'Placeholder copy. Katherine will replace this' );
	$remote = $ours && md5( $post->post_content ) === $ours && false !== strpos( $post->post_content, 'images.unsplash.com' );
	$fields = array();
	if ( $first || $remote ) {
		$body = kspt_entry_body( $file, $post->ID, $data );
		if ( null === $body ) {
			return null;
		}
		if ( $body !== $post->post_content ) {
			$fields['post_content'] = $body;
		}
	} elseif ( ! $ours && false !== strpos( (string) file_get_contents( KSPT_DIR . 'includes/content/' . $file . '.html' ), '<!-- kspt-photo:' ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		$log[] = "Not changed – {$title}: text (it has already been rewritten)";
	}
	if ( $old && html_entity_decode( $post->post_title ) === $old[0] ) {
		$fields['post_title'] = $title;
		if ( $post->post_name === $old[1] ) {
			$fields['post_name'] = $slug; // WordPress forwards the old address.
		}
	}
	if ( in_array( html_entity_decode( $post->post_excerpt ), $data['old_excerpts'], true ) ) {
		$fields['post_excerpt'] = $excerpt;
	}
	if ( $fields ) {
		$log[] = kspt_save_page( $post->ID, $fields, "{$title}: page" );
		if ( isset( $fields['post_content'] ) ) {
			update_post_meta( $post->ID, '_kspt_body', md5( get_post_field( 'post_content', $post->ID, 'raw' ) ) );
		}
	}
	return $log ? $log : array( "Already done – {$title}: page" );
}

/**
 * Add a client testimonial, unless it is on the site already or has been put in the Bin.
 *
 * @param array $t     [ name, quote, trip, optional shorter version ].
 * @param int   $order Place among testimonials of the same day.
 * @return string Log line.
 */
function kspt_add_testimonial( $t, $order ) {
	$label = "Testimonial: {$t[0]}, {$t[2]}";
	$key   = sanitize_title( $t[0] . ' ' . $t[2] );
	$start = function ( $text ) { // First 30 letters, so punctuation and layout do not matter.
		return substr( preg_replace( '/[^a-z]/', '', strtolower( html_entity_decode( wp_strip_all_tags( $text ) ) ) ), 0, 30 );
	};
	foreach ( get_posts(
		array(
			'post_type'   => 'ks_testimonial',
			'numberposts' => -1,
			'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash' ),
		)
	) as $p ) {
		$same = html_entity_decode( $p->post_title ) === $t[0] && ( $p->post_excerpt === $t[2] || $start( $p->post_content ) === $start( $t[1] ) );
		if ( $same || get_post_meta( $p->ID, '_kspt_testimonial', true ) === $key ) {
			return 'trash' === $p->post_status ? "Not changed – {$label} (it is in the Bin)" : "Already done – {$label}";
		}
	}
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'ks_testimonial',
				'post_status'  => 'publish',
				'post_title'   => $t[0],
				'post_content' => $t[1],
				'post_excerpt' => $t[2],
				'menu_order'   => $order,
				'meta_input'   => array(
					'_kspt_testimonial' => $key,
					'_ks_stars'         => 5,
					'_ks_short'         => isset( $t[3] ) ? $t[3] : '',
				),
			)
		),
		true
	);
	return is_wp_error( $id ) ? "Failed – {$label}: " . $id->get_error_message() : "Changed – {$label}";
}

/**
 * Create the Testimonials page, unless there is one already.
 *
 * @return string Log line.
 */
function kspt_add_testimonials_page() {
	$label = 'Testimonials: page';
	if ( get_page_by_path( 'testimonials__trashed' ) ) {
		return "Not changed – {$label} (it is in the Bin)";
	}
	$page = get_page_by_path( 'testimonials' );
	$id   = $page ? $page->ID : wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Testimonials',
				'post_name'    => 'testimonials',
				'post_excerpt' => 'What clients say about the holidays I have planned for them, in their own words.',
				'post_content' => (string) file_get_contents( KSPT_DIR . 'includes/content/page-testimonials.html' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
				'menu_order'   => 5,
				'meta_input'   => array(
					'_wp_page_template' => 'page-hero',
					'_kspt_photo_due'   => 1,
				),
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return "Failed – {$label}: " . $id->get_error_message();
	}
	if ( ! get_post_meta( $id, '_kspt_photo_due', true ) ) { // Ours and finished, or a page made by hand.
		return "Already done – {$label}";
	}
	$photo = has_post_thumbnail( $id ) ? 0 : kspt_import_bundled_image( 'testimonials-giza.jpg', 'The pyramids at Giza, Egypt, under a dark sky', $id );
	if ( $photo ) {
		set_post_thumbnail( $id, $photo );
		update_post_meta( $id, '_ks_image_credit', 'Photo: Moxin Wang on Unsplash (https://unsplash.com/photos/a-group-of-people-riding-camels-in-front-of-three-pyramids-LqKS08FCehc)' );
	} elseif ( ! has_post_thumbnail( $id ) ) {
		return "Failed – {$label}: the photo could not be added. Press the button again";
	}
	delete_post_meta( $id, '_kspt_photo_due' );
	return "Changed – {$label}";
}

/**
 * Create the Terms and conditions page, once. After that it belongs to the editor.
 *
 * @return string Log line.
 */
function kspt_add_terms_page() {
	$label = 'Terms and conditions: page';
	if ( get_page_by_path( 'terms-and-conditions__trashed' ) ) {
		return "Not changed – {$label} (it is in the Bin)";
	}
	if ( get_page_by_path( 'terms-and-conditions' ) ) {
		return "Already done – {$label}";
	}
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Terms and conditions',
				'post_name'    => 'terms-and-conditions',
				'post_excerpt' => 'How Katherine Scott Travel Collection works with you and with Select World Travel: contracts, payments, financial protection, changes and complaints.',
				'post_content' => (string) file_get_contents( KSPT_DIR . 'includes/content/page-terms.html' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
				'menu_order'   => 20,
			)
		),
		true
	);
	return is_wp_error( $id ) ? "Failed – {$label}: " . $id->get_error_message() : "Changed – {$label}";
}

/**
 * Create the Privacy policy page, once. After that it belongs to the editor.
 *
 * WordPress makes its own draft at the same address (/privacy-policy/) when it is
 * installed, full of "Suggested text:" notes. That draft is filled in and published
 * rather than left to take the address. Any other
 * page there is left alone.
 *
 * @return string Log line.
 */
function kspt_add_privacy_page() {
	$label = 'Privacy policy: page';
	$page  = get_page_by_path( 'privacy-policy' );
	if ( get_option( 'kspt_privacy_added' ) ) {
		return $page && 'publish' === $page->post_status ? "Already done – {$label}" : "Not changed – {$label} (it has been unpublished, moved or put in the Bin)";
	}
	if ( $page && false === strpos( $page->post_content, 'privacy-policy-tutorial' ) ) { // A CSS class found only in WordPress's own draft.
		return "Not changed – {$label} (there is already a page at /privacy-policy/ with its own text)";
	}
	$id = wp_insert_post( // Updates the page when it is given an ID.
		wp_slash(
			array(
				'ID'           => $page ? $page->ID : 0,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Privacy policy',
				'post_name'    => 'privacy-policy',
				'post_excerpt' => 'How Katherine Scott Travel Collection collects, uses, shares and protects your personal information, and the rights you have.',
				'post_content' => (string) file_get_contents( KSPT_DIR . 'includes/content/page-privacy.html' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
				'menu_order'   => 21,
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return "Failed – {$label}: " . $id->get_error_message();
	}
	update_option( 'kspt_privacy_added', '1' );
	update_option( 'wp_page_for_privacy_policy', $id ); // Settings > Privacy. The enquiry form links to this page.
	return "Changed – {$label}";
}

/**
 * Bring a Privacy policy page made by version 0.9.0 up to date: card payments, newsletters,
 * and how long enquiries are kept. Only these passages change, and only where they are as first written.
 *
 * @return string Log line.
 */
function kspt_update_privacy_text() {
	$passages = array(
		'<p>Payments are made to Select World Travel, not to us. Please do not send card or bank details through our enquiry form.</p>'
			=> '<p><strong>When you pay.</strong> Payments go to Select World Travel, not to us. If you pay by card, we may take your card details over the telephone and enter them into Select World Travel’s payment system, or send you a payment link. Please do not send card or bank details through our enquiry form or by email.</p>',
		'<strong>Send you news and offers.</strong> See “Newsletters and offers” below.'
			=> '<strong>Send you newsletters and travel news.</strong> We rely on your consent or, for existing clients, our legitimate interest in keeping in touch. See “Newsletters and offers” below.',
		'<strong>Companies that provide our website and email.</strong> Hostinger hosts both.'
			=> '<strong>Companies that provide our website and email.</strong> Hostinger hosts both. If we use a mailing service to send newsletters, it will receive the names and email addresses of the people on our list.',
		'We will send you newsletters or offers by email only if you have asked for them, or where the law allows us to because you have arranged travel with us before and did not opt out. Making an enquiry does not add you to a mailing list.'
			=> 'We send newsletters, travel news and offers by email. You will receive them only if you have asked for them, for example by ticking the separate box on our enquiry form, or where the law allows us to because you have arranged travel with us before and did not opt out when we gave you the choice. You can enquire without joining our mailing list.',
		'You can stop these messages at any time by using the unsubscribe link in the email or by contacting us. We will still contact you about an enquiry or booking you have in progress.'
			=> 'You can stop these messages at any time by using the unsubscribe link in the email or by contacting us. We will then keep your email address only on a “do not contact” list, so that we do not email you by mistake. We will still contact you about an enquiry or booking you have in progress.',
		'We keep your enquiry for as long as we are helping you with it. After that, we keep only what we still need, and for no longer than we need it. How long that is depends on whether you go on to travel with us, how long tax and other laws require records to be kept, and how long a complaint or claim could still be made. Select World Travel decides how long it keeps its own booking and payment records.'
			=> 'We keep your enquiry for 24 months after our final contact with you, and then delete it. We may keep some records for longer if the law requires it, for example for tax, or if we need them to deal with a complaint or claim. If you join our mailing list, we keep your details for that purpose until you unsubscribe. Select World Travel decides how long it keeps its own booking and payment records.',
	);
	return kspt_replace_passages( 'privacy-policy', $passages, 'Privacy policy: card payments, newsletters, and enquiries kept for 24 months' );
}

/**
 * Replace several passages in one page. Any that have been edited by hand are left and counted.
 *
 * @param string               $slug     Page slug.
 * @param array<string,string> $passages Original passage => replacement.
 * @param string               $label    Name of the change, for the log.
 * @return string Log line.
 */
function kspt_replace_passages( $slug, $passages, $label ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	$text   = $page->post_content;
	$edited = 0;
	foreach ( $passages as $old => $new ) {
		if ( false !== strpos( $text, $new ) ) { // Checked first: some new passages begin with the old one.
			continue;
		}
		$text    = str_replace( $old, $new, $text, $count );
		$edited += $count ? 0 : 1;
	}
	$note = $edited ? " ({$edited} of " . count( $passages ) . ' passages have been edited, so please check them by hand)' : '';
	if ( $text === $page->post_content ) {
		return $edited ? "Not changed – {$label}{$note}" : "Already done – {$label}";
	}
	return kspt_save_page( $page->ID, array( 'post_content' => $text ), $label . $note );
}

/**
 * About Me: who holds the memberships, and that every holiday is covered by ATOL and/or ABTA.
 *
 * @return string Log line.
 */
function kspt_update_about_protection() {
	$label = 'About Me: memberships, and all holidays covered by ATOL and/or ABTA';
	$page  = get_page_by_path( 'about-me' );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	$cover   = 'All holidays are covered by ATOL and/or ABTA financial protection, and I will explain exactly which covers yours before you pay anything.';
	$members = ' Select World Travel (ABTA 89917, IATA 9123382-2, ATOL 3262), which is also a member of AITO, the Specialist Travel Association. ' . $cover;
	$text    = str_replace( 'The protection that applies depends on what you book, so I will explain exactly what covers your holiday before you pay anything.', $cover, $page->post_content );
	$text    = str_replace(
		array(
			'Placeholder: ATOL and ABTA (or equivalent) membership numbers go here once confirmed.',
			'I work through Select World Travel (ABTA 89917, IATA 9123382-2). ' . $cover, // Version 0.4.0.
			'I work through' . $members,
		),
		'I am a partner of' . $members,
		$text
	);
	if ( $text === $page->post_content ) {
		return false !== strpos( $text, $cover ) ? "Already done – {$label}" : "Not changed – {$label} (the original text has been edited)";
	}
	return kspt_save_page( $page->ID, array( 'post_content' => $text ), $label );
}

/**
 * Put the Facebook and LinkedIn links of 1 January 2027 into settings saved earlier, once.
 *
 * WhatsApp and the Google profile are new settings, so their defaults apply without this.
 *
 * @return string Log line.
 */
function kspt_update_links() {
	$label = 'Settings: Facebook and LinkedIn links';
	if ( get_option( 'kspt_links_checked' ) ) {
		return "Already done – {$label}";
	}
	update_option( 'kspt_links_checked', '1' );
	$saved = get_option( 'kspt_settings' );
	$new   = is_array( $saved ) ? $saved : array();
	foreach ( array( 'facebook', 'linkedin' ) as $key ) {
		if ( isset( $new[ $key ] ) && in_array( untrailingslashit( $new[ $key ] ), array( '', 'https://www.facebook.com/katherine.scott.7' ), true ) ) {
			$new[ $key ] = kspt_defaults()[ $key ];
		}
	}
	if ( is_array( $saved ) && $new !== $saved ) {
		update_option( 'kspt_settings', $new );
	}
	return kspt_defaults()['facebook'] === kspt_opt( 'facebook' ) && kspt_defaults()['linkedin'] === kspt_opt( 'linkedin' ) ? "Changed – {$label}" : "Not changed – {$label} (a link has been edited)";
}

/**
 * Replace the Instagram address that no longer exists, wherever it was saved in settings.
 *
 * @return string Log line.
 */
function kspt_update_instagram() {
	$label = 'Settings: Instagram link';
	$saved = get_option( 'kspt_settings' );
	if ( is_array( $saved ) && false !== strpos( $saved['instagram'] ?? '', 'kscottprivatetravelharrogate' ) ) {
		$saved['instagram'] = kspt_defaults()['instagram'];
		update_option( 'kspt_settings', $saved );
		return "Changed – {$label}";
	}
	return "Already done – {$label}";
}

/**
 * Report what this update cannot fix safely: the registered office typed anywhere but the
 * terms page, and a header saved in the Site Editor, which hides the theme's own.
 *
 * @return string[] Log lines, or none.
 */
function kspt_check_leftovers() {
	$log   = array();
	$terms = get_page_by_path( 'terms-and-conditions' );
	foreach ( get_posts(
		array(
			'post_type'   => array( 'page', 'post', 'ks_destination', 'ks_experience', 'ks_testimonial', 'wp_template', 'wp_template_part', 'wp_block' ),
			'post_status' => array( 'publish', 'future', 'private' ),
			'numberposts' => -1,
		)
	) as $post ) {
		if ( ( ! $terms || $terms->ID !== $post->ID ) && preg_match( '/Otley Old|LS16/i', $post->post_content . $post->post_excerpt ) ) {
			$log[] = "Not changed – {$post->post_title}: it still shows the registered office address, so please remove it by hand";
		}
		if ( 'wp_template_part' === $post->post_type && 'header' === $post->post_name && false === strpos( $post->post_content, 'ks_contact_icons' ) ) {
			$log[] = 'Not changed – Header: it was customised in Appearance > Editor, which hides the new icons. Choose "Reset" for the Header part there';
		}
	}
	return $log;
}

/**
 * The FAQs of 31 December 2026, as blocks. The theme's Contact pattern uses them too.
 *
 * @return string
 */
function kspt_faqs() {
	return trim( (string) file_get_contents( KSPT_DIR . 'includes/content/faqs.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
}

/**
 * Replace every question on the Contact page with the new FAQs, once.
 *
 * Ian asked for the whole set to be replaced, so earlier answers go even if they were
 * edited; the page's revisions keep them. Later edits are never touched.
 *
 * @return string Log line.
 */
function kspt_update_faqs() {
	$label = 'Contact: new FAQs';
	$page  = get_page_by_path( 'contact' );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	if ( get_post_meta( $page->ID, '_kspt_faqs', true ) || false !== strpos( $page->post_content, 'ks-faq-group' ) ) {
		return "Already done – {$label}";
	}
	$start = strpos( $page->post_content, '<!-- wp:details {"className":"ks-faq"' );
	$last  = '<!-- /wp:details -->';
	$end   = strrpos( $page->post_content, $last );
	if ( false === $start || false === $end || $end < $start ) {
		return "Not changed – {$label} (the questions were not found on the page)";
	}
	$log = kspt_save_page( $page->ID, array( 'post_content' => substr_replace( $page->post_content, kspt_faqs(), $start, $end + strlen( $last ) - $start ) ), $label );
	if ( 0 === strpos( $log, 'Changed' ) ) {
		update_post_meta( $page->ID, '_kspt_faqs', 1 );
	}
	return $log;
}

/**
 * Update how pages already made describe Katherine's link with Select World Travel, once.
 *
 * About Me and the FAQ say "partner of". The terms say that she works in partnership with Select and
 * acts as its agent. Only that sentence changes, so other edits stay.
 *
 * @return string[] Log lines.
 */
function kspt_select_wording() {
	$label = 'link with Select World Travel';
	if ( get_option( 'kspt_select_wording' ) ) {
		return array( "Already done – Wording: {$label}" );
	}
	$log = array();
	foreach ( array(
		'terms-and-conditions' => array( 'Terms and conditions', '/\bWe (?:act as an agent (?:under|of|for)|are a partner of) Select World Travel( \([^)]*\))?\./u', 'We work in partnership with Select World Travel$1 and act as its agent when arranging your booking.', 'and act as its agent when arranging your booking' ),
		'about-me'             => array( 'About Me', '/\bI work through (?=Select World Travel)/u', 'I am a partner of ', 'I am a partner of Select World Travel' ),
		'contact'              => array( 'Contact FAQs', '/\bI act as an agent (?:under|of|for) (?=Select World Travel)/u', 'I am a partner of ', 'I am a partner of Select World Travel' ),
	) as $slug => list( $name, $old, $new, $done ) ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		$text = preg_replace( $old, $new, $page->post_content );
		if ( $text && $text !== $page->post_content ) {
			$log[] = kspt_save_page( $page->ID, array( 'post_content' => $text ), "{$name}: {$label}" );
		} elseif ( false !== strpos( $page->post_content, $done ) ) {
			$log[] = "Already done – {$name}: {$label}";
		} else {
			$log[] = "Not changed – {$name}: {$label} (the sentence has been edited)";
		}
	}
	if ( ! preg_grep( '/^Failed/', $log ) ) {
		update_option( 'kspt_select_wording', '1' );
	}
	return $log;
}

/**
 * Put the towns and company number into settings saved by an earlier version, once.
 *
 * @return string Log line.
 */
function kspt_update_company_details() {
	$label = 'Settings: Harrogate and Leeds, and the company number';
	if ( get_option( 'kspt_company_checked' ) ) {
		return "Already done – {$label}";
	}
	update_option( 'kspt_company_checked', '1' );
	$saved = get_option( 'kspt_settings' );
	$new   = is_array( $saved ) ? $saved : array();
	if ( isset( $new['locality'] ) && in_array( trim( $new['locality'] ), array( '', 'Harrogate' ), true ) ) {
		$new['locality'] = kspt_defaults()['locality'];
	}
	if ( isset( $new['company_number'] ) && '' === trim( $new['company_number'] ) ) {
		$new['company_number'] = kspt_defaults()['company_number'];
	}
	if ( is_array( $saved ) && $new !== $saved ) {
		update_option( 'kspt_settings', $new );
	}
	return kspt_defaults()['locality'] === kspt_opt( 'locality' ) ? "Changed – {$label}" : "Not changed – {$label} (Based in has been edited)";
}

/**
 * Move Expedition Cruise, Ski and Wellness down one place, below Sporting Journeys.
 *
 * @return string Log line.
 */
function kspt_make_room_for_sport() {
	$label = 'Experiences: Sporting Journeys placed before Expedition Cruise';
	$first = get_page_by_path( 'expedition-cruise', OBJECT, 'ks_experience' );
	if ( ! $first || 6 !== (int) $first->menu_order ) {
		return "Already done – {$label}"; // Moved before, or in an order chosen by hand.
	}
	foreach ( array( 'wellness', 'ski', 'expedition-cruise' ) as $n => $slug ) { // Expedition Cruise last, so an interrupted run starts again.
		$post = get_page_by_path( $slug, OBJECT, 'ks_experience' );
		if ( $post && 8 - $n === (int) $post->menu_order ) {
			wp_update_post(
				array(
					'ID'         => $post->ID,
					'menu_order' => $post->menu_order + 1,
				)
			);
		}
	}
	return "Changed – {$label}";
}

/**
 * Turn one of the first draft's place pages into a draft, once its replacement is live.
 *
 * @param string $old Slug of the old page.
 * @param string $new Slug of the destination that replaces it.
 * @return string|string[] Log line, or none.
 */
function kspt_retire_place( $old, $new ) {
	$post   = get_page_by_path( $old, OBJECT, 'ks_destination' );
	$target = get_page_by_path( $new, OBJECT, 'ks_destination' );
	if ( ! $post || 'trash' === $post->post_status ) {
		return array();
	}
	$label = "Old destination page {$post->post_title}: now a draft, and its address forwards to " . ( $target ? $target->post_title : $new );
	if ( 'publish' !== $post->post_status ) {
		return "Already done – {$label}";
	}
	if ( ! $target || 'publish' !== $target->post_status ) {
		return "Not changed – old destination page {$post->post_title} (its replacement is not published)";
	}
	if ( false === strpos( $post->post_content, 'Placeholder copy. Katherine will replace this' ) ) {
		if ( $post->menu_order < 20 ) { // Keep it on the site, after the nine destinations.
			wp_update_post(
				array(
					'ID'         => $post->ID,
					'menu_order' => $post->menu_order + 20,
				)
			);
		}
		return "Not changed – old destination page {$post->post_title} (it has been rewritten, so it stays on the site)";
	}
	return kspt_save_page( $post->ID, array( 'post_status' => 'draft' ), $label );
}

/*
 * Forward the addresses of the retired place pages. Runs before WordPress guesses at a
 * similar address (priority 10), and only when there is no such page any more.
 */
add_action(
	'template_redirect',
	function () {
		$slug = (string) get_query_var( 'ks_destination' );
		if ( ! is_404() || ! $slug ) {
			return;
		}
		$data   = require KSPT_DIR . 'includes/starter-data.php';
		$target = isset( $data['old_places'][ $slug ] ) ? get_page_by_path( $data['old_places'][ $slug ], OBJECT, 'ks_destination' ) : null;
		if ( $target && 'publish' === $target->post_status ) {
			wp_safe_redirect( get_permalink( $target ), 301, 'KS Travel Collection' );
			exit;
		}
	},
	5
);

/**
 * Replace one exact passage in a page. Several earlier versions of it may be given.
 *
 * @param string          $slug  Page slug.
 * @param string|string[] $old   Original passage, or each version of it.
 * @param string          $new   Replacement.
 * @param string          $label Name of the change, for the log.
 * @return string Log line.
 */
function kspt_replace_text( $slug, $old, $new, $label ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	$content = str_replace( $old, $new, $page->post_content );
	if ( $content === $page->post_content ) {
		return false !== strpos( $page->post_content, $new ) ? "Already done – {$label}" : "Not changed – {$label} (the original text has been edited)";
	}
	return kspt_save_page( $page->ID, array( 'post_content' => $content ), $label );
}

/**
 * Save page fields and describe the result.
 *
 * @param int    $id     Page ID.
 * @param array  $fields Unslashed post fields.
 * @param string $label  Name of the change, for the log.
 * @return string Log line.
 */
function kspt_save_page( $id, $fields, $label ) {
	$saved = wp_update_post( wp_slash( array( 'ID' => $id ) + $fields ), true );
	return is_wp_error( $saved ) ? "Failed – {$label}: " . $saved->get_error_message() : "Changed – {$label}";
}

/**
 * Home hero, once: remove "Discover the difference" and make "Start an enquiry" solid gold.
 *
 * Only those two buttons change, and only inside the hero. The enquiry button keeps its link.
 *
 * @return string Log line.
 */
function kspt_update_hero_button() {
	$label = 'Home: one gold "Start an enquiry" button in the hero';
	$page  = get_post( (int) get_option( 'page_on_front' ) );
	if ( ! $page ) {
		return "Not changed – {$label} (home page not found)";
	}
	if ( get_post_meta( $page->ID, '_kspt_hero_button', true ) || false !== strpos( $page->post_content, 'ks-btn-hero' ) ) {
		return "Already done – {$label}";
	}
	$buttons = '#(<!-- wp:cover \{[^\n]*?"className":"[^"]*\bks-hero\b(?:(?!<!-- /wp:cover -->).)*?<!-- wp:buttons\b[^\n]*?-->)(.*?)(?=<!-- /wp:buttons -->)#s';
	$block   = '#\s*<!-- wp:button\b(?:(?!<!-- /wp:button -->).)*?>\s*%s\s*</a>.*?<!-- /wp:button -->#s';
	$found   = 0;
	$content = preg_replace_callback(
		$buttons,
		function ( $m ) use ( $block, &$found ) {
			$inner = preg_replace_callback(
				sprintf( $block, 'Start an enquiry' ),
				function ( $b ) use ( &$found ) {
					$found = 1;
					$href  = preg_match( '#<a [^>]*?href="([^"]*)"#', $b[0], $h ) ? $h[1] : '/contact/';
					return "\n" . '<!-- wp:button {"className":"ks-btn-hero","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"2.75rem","right":"2.75rem"}}},"fontSize":"medium"} -->' . "\n"
						. '<div class="wp-block-button ks-btn-hero"><a class="wp-block-button__link has-medium-font-size has-custom-font-size wp-element-button" href="' . $href . '" style="padding-top:1.25rem;padding-right:2.75rem;padding-bottom:1.25rem;padding-left:2.75rem">Start an enquiry</a></div>' . "\n"
						. '<!-- /wp:button -->';
				},
				$m[2],
				1
			);
			return $m[1] . ( $found ? preg_replace( sprintf( $block, 'Discover the difference' ), '', $inner, 1 ) : $m[2] );
		},
		$page->post_content,
		1
	);
	if ( ! $found || ! $content ) {
		return "Not changed – {$label} (the hero buttons have been edited)";
	}
	$log = kspt_save_page( $page->ID, array( 'post_content' => $content ), $label );
	if ( 0 === strpos( $log, 'Changed' ) ) {
		update_post_meta( $page->ID, '_kspt_hero_button', 1 );
	}
	return $log;
}

/**
 * Home hero: the small line over "The Art of Travel" says what Katherine does and where.
 *
 * It repeated the logo. Google compares its title for a page with what the page visibly says.
 *
 * @return string Log line.
 */
function kspt_update_hero_line() {
	$label = 'Home: small line over the main heading';
	$page  = get_post( (int) get_option( 'page_on_front' ) );
	$new   = '<p class="ks-eyebrow">Luxury travel agent · Harrogate</p>';
	if ( ! $page || false !== strpos( $page->post_content, $new ) ) {
		return $page ? "Already done – {$label}" : "Not changed – {$label} (home page not found)";
	}
	$content = str_replace( '<p class="ks-eyebrow">Katherine Scott · Travel Collection</p>', $new, $page->post_content, $count );
	return $count ? kspt_save_page( $page->ID, array( 'post_content' => $content ), $label ) : "Not changed – {$label} (the original line has been edited)";
}

/**
 * Home: a short section on where Katherine is based, before Postcards, once.
 *
 * @return string Log line.
 */
function kspt_add_local_section() {
	$label = 'Home: "Your luxury travel agent in Harrogate" section';
	$page  = get_post( (int) get_option( 'page_on_front' ) );
	if ( ! $page ) {
		return "Not changed – {$label} (home page not found)";
	}
	if ( get_post_meta( $page->ID, '_kspt_local_section', true ) || false !== strpos( $page->post_content, 'ks-local' ) ) {
		return "Already done – {$label}"; // Including when it has since been removed by hand.
	}
	$marker = strpos( $page->post_content, '>From my travels</p>' );
	$start  = false === $marker ? false : strrpos( substr( $page->post_content, 0, $marker ), '<!-- wp:group {"align":"full"' );
	if ( false === $start ) {
		return "Not changed – {$label} (the Postcards section has been edited, so there is no safe place for it)";
	}
	$log = kspt_save_page( $page->ID, array( 'post_content' => substr_replace( $page->post_content, kspt_local_section() . "\n\n", $start, 0 ) ), $label );
	if ( 0 === strpos( $log, 'Changed' ) ) {
		update_post_meta( $page->ID, '_kspt_local_section', 1 );
	}
	return $log;
}

/**
 * The home page's local section, as blocks. The theme's Home pattern uses it too.
 *
 * @return string
 */
function kspt_local_section() {
	return trim( (string) file_get_contents( KSPT_DIR . 'includes/content/home-local.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
}

/**
 * About Me: the line over the header said thirty years in luxury travel. Her own text says
 * thirty years in travel, the last fifteen specialising in luxury.
 *
 * @param string $new New line.
 * @return string Log line.
 */
function kspt_update_about_line( $new ) {
	$label = 'About Me: thirty years in travel, not in luxury travel';
	$page  = get_page_by_path( 'about-me' );
	if ( ! $page || $new === $page->post_excerpt ) {
		return $page ? "Already done – {$label}" : "Not changed – {$label} (page not found)";
	}
	if ( 'Thirty years in luxury travel, and the reason I now plan every journey personally.' !== trim( $page->post_excerpt ) ) {
		return "Not changed – {$label} (the original line has been edited)";
	}
	return kspt_save_page( $page->ID, array( 'post_excerpt' => $new ), $label );
}

/**
 * Put the Maldives photo beside Katherine's bio in place of the studio portrait.
 *
 * @return string Log line.
 */
function kspt_update_about_photo() {
	$label = 'About Me: Maldives photo';
	$page  = get_page_by_path( 'about-me' );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	$block = '#<!-- wp:image (?:(?!<!-- /wp:image -->).)*?katherine-scott-800\.webp.*?<!-- /wp:image -->#s';
	if ( ! preg_match( $block, $page->post_content, $m ) ) {
		return false !== strpos( $page->post_content, 'katherine-scott-maldives' ) ? "Already done – {$label}" : "Not changed – {$label} (the original portrait is no longer there)";
	}
	$alt = 'Katherine Scott smiling through a round, mirrored sculpture on a deck in the Maldives, with turquoise sea behind her';
	$id  = kspt_import_bundled_image( 'katherine-scott-maldives.jpg', $alt, $page->ID );
	if ( ! $id ) {
		return "Failed – {$label}: the photo could not be added to the Media Library";
	}
	$new = sprintf(
		'<!-- wp:image {"id":%1$d,"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-ks-arch ks-sticky"} -->' . "\n"
		. '<figure class="wp-block-image size-full is-style-ks-arch ks-sticky"><img src="%2$s" alt="%3$s" class="wp-image-%1$d" style="aspect-ratio:4/5;object-fit:cover"/></figure>' . "\n"
		. '<!-- /wp:image -->',
		$id,
		esc_url( wp_get_attachment_url( $id ) ),
		esc_attr( $alt )
	);
	return kspt_save_page( $page->ID, array( 'post_content' => str_replace( $m[0], $new, $page->post_content ) ), $label );
}

/**
 * Change the line over the Destinations header photo (the page excerpt).
 *
 * @param string $new New line.
 * @return string Log line.
 */
function kspt_update_destinations_line( $new ) {
	$label = 'Destinations: new line over the header';
	$page  = get_page_by_path( 'destinations' );
	if ( ! $page || $new === $page->post_excerpt ) {
		return $page ? "Already done – {$label}" : "Not changed – {$label} (page not found)";
	}
	if ( 'The places I know best, and the hotels, guides and quiet corners that make them special.' !== trim( $page->post_excerpt ) ) {
		return "Not changed – {$label} (the original line has been edited)";
	}
	return kspt_save_page( $page->ID, array( 'post_excerpt' => $new ), $label );
}

/**
 * Remove the paragraph under the Destinations header, which the new line replaces.
 *
 * Matches the original paragraph and the shorter one written by version 0.4.0.
 *
 * @return string Log line.
 */
function kspt_remove_destinations_intro() {
	$label = 'Destinations: old introduction removed, so the new line stands alone';
	$page  = get_page_by_path( 'destinations' );
	if ( ! $page ) {
		return "Not changed – {$label} (page not found)";
	}
	$intro   = '(?:From the cliffs of the Amalfi Coast to the lagoons of French Polynesia, these are the places I know intimately: the|The) right hotel, the right room, the right time of year\. Each is a starting point; your holiday will be designed from scratch\.';
	$content = preg_replace(
		'#<!-- wp:group [^\n]*?-->\s*<div[^>]*>\s*<!-- wp:paragraph [^\n]*?-->\s*<p class="ks-lead">' . $intro . '</p>\s*<!-- /wp:paragraph -->\s*</div>\s*<!-- /wp:group -->\s*#',
		'',
		$page->post_content,
		1,
		$count
	);
	if ( ! $count ) {
		return false === strpos( $page->post_content, 'ks-lead' ) ? "Already done – {$label}" : "Not changed – {$label} (the original text has been edited)";
	}
	return kspt_save_page( $page->ID, array( 'post_content' => $content ), $label );
}

/**
 * Replace a featured image, but only while it is still one of ours.
 *
 * @param string[] $slugs  Post slug, and any earlier ones.
 * @param string   $type   Post type.
 * @param string[] $before Photographers (or bundled file names) of the pictures it may replace.
 * @param array    $photo  New photo, as in starter-data.php.
 * @param string   $label  Name of the change, for the log.
 * @return string Log line.
 */
function kspt_swap_photo( $slugs, $type, $before, $photo, $label ) {
	$post = null;
	foreach ( $slugs as $slug ) {
		$post = $post ? $post : get_page_by_path( $slug, OBJECT, $type );
	}
	if ( ! $post ) {
		return "Not changed – {$label} (page not found)";
	}
	$thumb  = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
	$credit = $thumb ? get_post_field( 'post_excerpt', $thumb, 'raw' ) . get_post_meta( $thumb, '_kspt_bundled', true ) : (string) get_post_meta( $post->ID, '_ks_image_credit', true );
	if ( str_replace( $before, '', $credit ) === $credit ) {
		return false !== strpos( $credit, $photo[2] ) ? "Already done – {$label}" : "Not changed – {$label} (you have already chosen another photo)";
	}
	$old_credit = get_post_meta( $post->ID, '_ks_image_credit', true );
	kspt_set_photo( $post->ID, $photo );
	if ( ( $thumb || isset( $photo[5] ) ) && (int) get_post_meta( $post->ID, '_thumbnail_id', true ) === $thumb ) {
		// Download failed: the old photo is still showing, so keep its credit and allow another try.
		update_post_meta( $post->ID, '_ks_image_credit', $old_credit );
		if ( $thumb ) {
			delete_post_meta( $post->ID, '_ks_image_url' );
			delete_post_meta( $post->ID, '_ks_image_alt' );
		}
		return "Failed – {$label}: the photo could not be added. Press the button again";
	}
	return "Changed – {$label}";
}

/**
 * Add Wellness, then move City Breaks to the Bin.
 *
 * @param array $wellness Experience, as in starter-data.php.
 * @param int   $order    Menu order.
 * @return string[] Log lines.
 */
function kspt_swap_city_breaks( $wellness, $order ) {
	$log = array(
		kspt_add_entry(
			array(
				'post_type'    => 'ks_experience',
				'post_title'   => $wellness[0],
				'post_name'    => 'wellness',
				'post_excerpt' => $wellness[1],
				'post_content' => (string) file_get_contents( KSPT_DIR . 'includes/content/' . $wellness[3] . '.html' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
				'menu_order'   => $order,
			),
			$wellness[2]
		),
	);
	$old = get_page_by_path( 'city-breaks', OBJECT, 'ks_experience' );
	if ( $old && get_page_by_path( 'wellness', OBJECT, 'ks_experience' ) ) {
		wp_trash_post( $old->ID );
		$log[] = 'Moved City Breaks to the Bin (it can be restored from there)';
	}
	return $log;
}
