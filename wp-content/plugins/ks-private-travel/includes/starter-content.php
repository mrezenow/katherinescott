<?php
/**
 * One-click starter content: Tools → KS Starter Content.
 *
 * Creates the six pages, client testimonials and Katherine's three Postcards, sets the front
 * page and posts page, then runs the site update, which adds the destinations and experiences.
 * Safe to run twice: anything that already exists (matched by slug) is skipped.
 *
 * A second button on the same screen runs only the update, for a site that is already set up
 * and has been edited by hand: see site-update.php.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_management_page(
			__( 'KS Starter Content', 'ks-private-travel' ),
			__( 'KS Starter Content', 'ks-private-travel' ),
			'manage_options',
			'kspt-starter',
			'kspt_starter_screen'
		);
	}
);

/**
 * The Tools screen. Work that outlasts one page load carries on by itself.
 */
function kspt_starter_screen() {
	$do = '';
	if ( isset( $_POST['kspt_do'] ) && check_admin_referer( 'kspt_import' ) ) {
		$do = sanitize_key( wp_unslash( $_POST['kspt_do'] ) );
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'Starter content', 'ks-private-travel' ) . '</h1>';

	if ( $do ) {
		$log = 'import' === $do ? kspt_import_starter_content() : array();
		// Labels changed by earlier passes, so the final list reports the whole job.
		$changed = 'continue' === $do ? (array) get_transient( 'kspt_update_changed' ) : array();
		$result  = kspt_run_site_update( 20 );
		foreach ( $result['log'] as $line ) {
			if ( 0 === strpos( $line, 'Changed – ' ) ) {
				$changed[] = substr( $line, strlen( 'Changed – ' ) );
			}
		}
		if ( ! $result['finished'] ) {
			set_transient( 'kspt_update_changed', $changed, HOUR_IN_SECONDS );
			echo '<div class="notice notice-info"><p><strong>' . esc_html( sprintf( /* translators: 1: steps done, 2: all steps. */ __( 'Working: %1$d of %2$d steps done. Photos are being downloaded, so this takes a few minutes. Please keep this page open.', 'ks-private-travel' ), $result['done'], $result['total'] ) ) . '</strong></p>';
			kspt_starter_form( 'continue', __( 'Continue', 'ks-private-travel' ), 'primary' );
			echo '</div></div><script>document.getElementById( "kspt-continue" ).submit();</script>';
			return;
		}
		delete_transient( 'kspt_update_changed' );
		foreach ( $result['log'] as $line ) {
			$label = str_replace( 'Already done – ', '', $line );
			$log[] = in_array( $label, $changed, true ) ? 'Changed – ' . $label : $line;
		}
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Done.', 'ks-private-travel' ) . '</p><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $log ) ) . '</li></ul></div>';
	}

	echo '<h2>' . esc_html__( 'Apply the December changes', 'ks-private-travel' ) . '</h2>';
	echo '<p>' . esc_html__( 'For a site that is already set up. Adds Katherine’s own text and photos to the Experiences, adds Sporting Journeys, replaces the nine sample places with the nine new Destinations (the old pages become drafts and their addresses forward to the new ones), changes the Destinations picture, adds five client testimonials, creates the Testimonials, Terms and conditions and Privacy policy pages, replaces the FAQs on the Contact page, and changes the main pictures of Experiences, Destinations, Sporting Journeys and Wellness. Also applies the 24 December changes if they are not in yet. It replaces only the original text and photos: anything you have since rewritten is left alone and listed for you. Safe to press twice.', 'ks-private-travel' ) . '</p>';
	kspt_starter_form( 'update', __( 'Apply changes', 'ks-private-travel' ), 'primary' );
	echo '<h2>' . esc_html__( 'Set up a new site', 'ks-private-travel' ) . '</h2>';
	echo '<p>' . esc_html__( 'Creates the pages, destinations, experiences and Postcards, with free-licence photography. Existing items with the same slug are left alone, but the site title, tagline and home page setting are reset and any deleted draft item is created again.', 'ks-private-travel' ) . '</p>';
	kspt_starter_form( 'import', __( 'Import starter content', 'ks-private-travel' ), 'secondary' );
	echo '</div>';
}

/**
 * One button on the Tools screen.
 *
 * @param string $action What it does: update, import or continue.
 * @param string $label  Button text.
 * @param string $type   Button style.
 */
function kspt_starter_form( $action, $label, $type ) {
	echo '<form method="post" id="kspt-' . esc_attr( $action ) . '"><input type="hidden" name="kspt_do" value="' . esc_attr( $action ) . '">';
	wp_nonce_field( 'kspt_import' );
	submit_button( $label, $type, 'kspt_button_' . $action );
	echo '</form>';
}

/**
 * Address of a photo on Unsplash's image server.
 *
 * @param array $photo Photo tuple, as in starter-data.php.
 * @return string
 */
function kspt_photo_url( $photo ) {
	return 'https://images.unsplash.com/' . $photo[0] . '?' . ( isset( $photo[4] ) ? 'rect=' . $photo[4] . '&' : '' ) . 'q=80&auto=format&fit=crop';
}

/**
 * Import a photo into the Media Library, once.
 *
 * @param array $photo   Photo tuple.
 * @param int   $post_id Post it belongs to.
 * @param int   $width   Width to download.
 * @return int Attachment ID, or 0 if it could not be downloaded.
 */
function kspt_import_photo( $photo, $post_id, $width ) {
	$source = $photo[0] . ( isset( $photo[4] ) ? ' ' . $photo[4] : '' );
	$have   = kspt_find_attachment( '_kspt_source', $source );
	if ( $have ) {
		return $have;
	}
	if ( defined( 'KSPT_NO_SIDELOAD' ) && KSPT_NO_SIDELOAD ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = download_url( kspt_photo_url( $photo ) . '&w=' . $width . '&fm=jpg', 30 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => sanitize_file_name( strtolower( $photo[3] ) ) . '.jpg',
			'tmp_name' => $tmp,
		),
		$post_id,
		$photo[3],
		array( 'post_excerpt' => sprintf( 'Photo: %s on Unsplash', $photo[2] ) )
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $photo[3] );
	update_post_meta( $id, '_kspt_source', $source );
	return (int) $id;
}

/**
 * Find a picture this plugin imported earlier.
 *
 * @param string $key   Meta key.
 * @param string $value Meta value.
 * @return int Attachment ID, or 0.
 */
function kspt_find_attachment( $key, $value ) {
	$have = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => $key, // phpcs:ignore WordPress.DB.SlowDBQuery -- admin-only, rare.
			'meta_value'  => $value, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $have ? (int) $have[0] : 0;
}

/**
 * Attach a photo as the featured image: import into the Media Library when the
 * server can download it, otherwise fall back to the remote URL.
 *
 * @param int   $post_id Post ID.
 * @param array $photo   Photo tuple.
 */
function kspt_set_photo( $post_id, $photo ) {
	if ( ! $photo ) {
		return;
	}
	if ( isset( $photo[5] ) ) { // Ships with the plugin: [ file, title, author, alt, page, CC BY 2.0 licence ].
		$id = kspt_import_bundled_image( $photo[0], $photo[3], $post_id );
		if ( ! $id ) {
			return;
		}
		$credit = sprintf( 'Photo: %1$s by %2$s, CC BY 2.0, cropped', $photo[1], $photo[2] );
		wp_update_post(
			array(
				'ID'           => $id,
				'post_excerpt' => $credit,
			)
		);
		update_post_meta( $id, '_kspt_credit', sprintf( 'Photo: <a href="%1$s">%2$s</a> by %3$s, <a href="%4$s">CC BY 2.0</a>, cropped', esc_url( $photo[4] ), esc_html( $photo[1] ), esc_html( $photo[2] ), esc_url( $photo[5] ) ) );
		update_post_meta( $post_id, '_ks_image_credit', "{$credit} ({$photo[4]})" );
		delete_post_meta( $post_id, '_ks_image_url' );
		delete_post_meta( $post_id, '_ks_image_alt' );
		set_post_thumbnail( $post_id, $id );
		return;
	}
	update_post_meta( $post_id, '_ks_image_credit', sprintf( 'Photo: %s on Unsplash (https://unsplash.com/photos/%s)', $photo[2], $photo[1] ) );
	$id = kspt_import_photo( $photo, $post_id, 2400 );
	if ( $id ) {
		set_post_thumbnail( $post_id, $id );
		return;
	}
	update_post_meta( $post_id, '_ks_image_url', kspt_photo_url( $photo ) );
	update_post_meta( $post_id, '_ks_image_alt', $photo[3] );
}

/**
 * Copy a picture shipped with the plugin into the Media Library, once.
 *
 * @param string $file    File name in assets/images/.
 * @param string $alt     Alt text.
 * @param int    $post_id Post it belongs to.
 * @return int Attachment ID, or 0 on failure.
 */
function kspt_import_bundled_image( $file, $alt, $post_id ) {
	$have = kspt_find_attachment( '_kspt_bundled', $file );
	if ( $have ) {
		return $have;
	}
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( KSPT_DIR . 'assets/images/' . $file, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		$post_id,
		$alt
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_kspt_bundled', $file );
	return (int) $id;
}

/**
 * Create a postcard or experience unless one with the same slug exists.
 *
 * If an earlier run stopped before its photo was attached (slow hosting), the photo is
 * added now. An entry that already has a photo is never touched.
 *
 * @param array $args  Arguments for wp_insert_post(), including post_type and post_name.
 * @param array $photo Photo tuple.
 * @return string Log line.
 */
function kspt_add_entry( $args, $photo ) {
	$existing = get_page_by_path( $args['post_name'], OBJECT, $args['post_type'] );
	if ( $existing ) {
		if ( ! has_post_thumbnail( $existing ) ) {
			kspt_set_photo( $existing->ID, $photo );
			return "Added the missing photo to {$args['post_title']}";
		}
		return "Skipped {$args['post_title']} (exists)";
	}
	$id = wp_insert_post( array_merge( array( 'post_status' => 'publish' ), $args ), true );
	if ( is_wp_error( $id ) ) {
		return "Could not create {$args['post_title']}: " . $id->get_error_message();
	}
	kspt_set_photo( $id, $photo );
	return "Created {$args['post_title']}";
}

/**
 * Add the postcards and the experiences without photos in the text, then bin the old samples.
 *
 * @return string[] Log lines.
 */
function kspt_add_new_entries() {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // Six photo downloads can outlast a 30-second limit.
	}
	$data = require KSPT_DIR . 'includes/starter-data.php';
	$body = function ( $file ) {
		return (string) file_get_contents( KSPT_DIR . 'includes/content/' . $file . '.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
	};
	$log  = array();

	foreach ( $data['experiences'] as $order => $item ) {
		$content = $body( $item[3] );
		if ( false !== strpos( $content, '<!-- kspt-photo:' ) ) {
			continue; // Has photos in the text: added by kspt_update_entry().
		}
		$log[] = kspt_add_entry(
			array(
				'post_type'    => 'ks_experience',
				'post_title'   => $item[0],
				'post_name'    => sanitize_title( $item[0] ),
				'post_excerpt' => $item[1],
				'post_content' => $content,
				'menu_order'   => $order,
			),
			$item[2]
		);
	}

	$ready = true;
	foreach ( $data['posts'] as $post ) {
		list( $title, $slug, $excerpt, $when, $photo, $file ) = $post;

		$log[] = kspt_add_entry(
			array(
				'post_type'    => 'post',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_excerpt' => $excerpt,
				'post_content' => $body( $file ),
				'post_date'    => wp_date( 'Y-m-d H:i:s', strtotime( $when ) ),
			),
			$photo
		);
		$ready = $ready && get_page_by_path( $slug, OBJECT, 'post' );
	}

	// Bin (not delete) the samples, only once the real postcards are in and only if nobody has rewritten them.
	foreach ( $ready ? $data['old_samples'] : array() as $slug ) {
		$old = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $old ) {
			continue;
		}
		if ( false === strpos( $old->post_content, 'Placeholder copy. Katherine will replace this' ) ) {
			$log[] = "Kept {$old->post_title}: it has been edited";
			continue;
		}
		wp_trash_post( $old->ID );
		$log[] = "Moved sample postcard {$old->post_title} to the Bin";
	}
	return $log;
}

/**
 * Set up a new site. Run kspt_run_site_update() afterwards to add the destinations and experiences.
 *
 * @return string[] Log lines.
 */
function kspt_import_starter_content() {
	$data = require KSPT_DIR . 'includes/starter-data.php';
	$log  = array();

	update_option( 'blogname', 'Katherine Scott' );
	update_option( 'blogdescription', 'Travel Collection' );
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Pages.
	$ids = array();
	foreach ( $data['pages'] as $slug => $page ) {
		list( $title, $pattern, $template, $excerpt, $photo ) = $page;
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			$log[]        = "Skipped page {$title} (exists)";
			continue;
		}
		$content = '';
		if ( $pattern ) {
			$registered = WP_Block_Patterns_Registry::get_instance()->get_registered( $pattern );
			$content    = $registered ? $registered['content'] : '';
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_excerpt'  => $excerpt,
				'post_content'  => $content,
				'page_template' => $template,
				'menu_order'    => count( $ids ),
			)
		);
		kspt_set_photo( $ids[ $slug ], $photo );
		$log[] = "Created page {$title}";
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['postcards'] );

	// Postcards and three of the experiences. kspt_run_site_update() adds the rest.
	$log = array_merge( $log, kspt_add_new_entries() );

	// Katherine's Maldives photo on About Me.
	$log[] = kspt_update_about_photo();

	// Remove the old draft samples and add the client testimonials.
	foreach ( get_posts(
		array(
			'post_type'   => 'ks_testimonial',
			'numberposts' => -1,
			'post_status' => 'any',
		)
	) as $p ) {
		if ( 0 === strpos( $p->post_title, 'Sample review' ) ) {
			wp_delete_post( $p->ID, true );
			$log[] = 'Removed a sample testimonial';
		}
	}
	foreach ( array_slice( $data['testimonials'], 5, null, true ) as $order => $t ) { // kspt_run_site_update() adds the first five.
		$log[] = kspt_add_testimonial( $t, $order );
	}

	// Remove WordPress's sample content if untouched.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello ) {
		wp_delete_post( $hello->ID, true );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_delete_post( $sample->ID, true );
	}

	flush_rewrite_rules();
	return $log;
}
