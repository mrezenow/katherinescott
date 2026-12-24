<?php
/**
 * Applies the changes agreed on 24 December 2026 to a site that is already live.
 *
 * Page text and photos live in the database, so a new theme or plugin file cannot change
 * them. Each step here looks for the original wording or photo and replaces only that;
 * if it has been edited by hand, the step is skipped and reported. Page edits are saved
 * as normal WordPress revisions, so they can be undone from the editor.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Run every step.
 *
 * @return string[] Log lines.
 */
function kspt_run_site_update() {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // Photo downloads can outlast a 30-second limit.
	}
	$data        = require KSPT_DIR . 'includes/starter-data.php';
	$experiences = array_column( $data['experiences'], null, 0 );
	$rest        = ' The protection that applies depends on what you book, so I will explain exactly what covers your holiday before you pay anything.';
	$first       = 'I work through Select World Travel (ABTA 89917, IATA 9123382-2).' . $rest; // Wording used by version 0.4.0.
	$protection  = 'I work through Select World Travel (ABTA 89917, IATA 9123382-2, ATOL 3262), which is also a member of AITO, the Specialist Travel Association.' . $rest;

	return array_merge(
		array(
			kspt_update_about_photo(),
			kspt_replace_text( 'about-me', array( 'Placeholder: ATOL and ABTA (or equivalent) membership numbers go here once confirmed.', $first ), $protection, 'About Me: ABTA, IATA, ATOL and AITO wording' ),
			kspt_replace_text( 'contact', array( 'Placeholder answer: ATOL and ABTA details once confirmed.', $first ), $protection, 'Contact: financial protection answer' ),
			kspt_remove_destinations_intro(),
			kspt_update_destinations_line( $data['pages']['destinations'][3] ),
			kspt_swap_photo( 'destinations', 'page', 'silvia trigo', $data['pages']['destinations'][4], 'Destinations: world map' ),
			kspt_swap_photo( 'grand-rail-journeys', 'ks_experience', 'Jennifer Latuperisa-Andresen', $experiences['Grand Rail Journeys'][2], 'Grand Rail Journeys: photo' ),
			kspt_swap_photo( 'villas-private-homes', 'ks_experience', 'VJ Von Art', $experiences['Villas & Private Homes'][2], 'Villas & Private Homes: photo' ),
		),
		kspt_swap_city_breaks( $experiences['Wellness'], array_search( 'Wellness', array_column( $data['experiences'], 0 ), true ) ),
		array( kspt_fill_blank_settings( array( 'abta', 'atol', 'facebook' ) ) )
	);
}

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
 * Replace a featured image, but only while it is still the original stock photo.
 *
 * @param string $slug       Post slug.
 * @param string $type       Post type.
 * @param string $old_author Photographer of the original photo.
 * @param array  $photo      New photo, as in starter-data.php.
 * @param string $label      Name of the change, for the log.
 * @return string Log line.
 */
function kspt_swap_photo( $slug, $type, $old_author, $photo, $label ) {
	$post = get_page_by_path( $slug, OBJECT, $type );
	if ( ! $post ) {
		return "Not changed – {$label} (page not found)";
	}
	$thumb  = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
	$credit = $thumb ? (string) get_post_field( 'post_excerpt', $thumb, 'raw' ) : (string) get_post_meta( $post->ID, '_ks_image_credit', true );
	if ( false === strpos( $credit, $old_author ) ) {
		$done = isset( $photo['file'] ) ? $thumb && get_post_meta( $thumb, '_kspt_bundled', true ) === $photo['file'] : false !== strpos( $credit, $photo[2] );
		return $done ? "Already done – {$label}" : "Not changed – {$label} (you have already chosen another photo)";
	}
	$old_credit = get_post_meta( $post->ID, '_ks_image_credit', true );
	kspt_set_photo( $post->ID, $photo );
	if ( $thumb && (int) get_post_meta( $post->ID, '_thumbnail_id', true ) === $thumb ) {
		// Download failed: the old photo is still showing, so keep its credit and allow another try.
		update_post_meta( $post->ID, '_ks_image_credit', $old_credit );
		delete_post_meta( $post->ID, '_ks_image_url' );
		delete_post_meta( $post->ID, '_ks_image_alt' );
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

/**
 * Fill settings that were saved blank before their values were known.
 *
 * Settings that have never been saved already use kspt_defaults().
 *
 * @param string[] $keys Setting keys.
 * @return string Log line.
 */
function kspt_fill_blank_settings( $keys ) {
	$label    = 'Settings: ABTA and ATOL numbers and Facebook link';
	$saved    = get_option( 'kspt_settings' );
	$defaults = kspt_defaults();
	if ( ! is_array( $saved ) ) {
		return "Already done – {$label}";
	}
	$filled = $saved;
	foreach ( $keys as $key ) {
		if ( empty( $filled[ $key ] ) ) {
			$filled[ $key ] = $defaults[ $key ];
		}
	}
	if ( $filled === $saved ) {
		return "Already done – {$label}";
	}
	update_option( 'kspt_settings', $filled );
	return "Changed – {$label}";
}
