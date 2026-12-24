<?php
/**
 * One-click starter content: Tools → KS Starter Content.
 *
 * Creates the six pages, nine destinations, nine experiences, client testimonials and
 * Katherine's three Postcards, sets the front page and posts page, and imports the draft photography.
 * Safe to run twice: anything that already exists (matched by slug) is skipped.
 *
 * A second button on the same screen applies the latest agreed changes to a site that is
 * already set up and has been edited by hand: see site-update.php.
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
			function () {
				echo '<div class="wrap"><h1>' . esc_html__( 'Starter content', 'ks-private-travel' ) . '</h1>';
				if ( isset( $_POST['kspt_import'] ) && check_admin_referer( 'kspt_import' ) ) {
					$log = kspt_import_starter_content();
					echo '<div class="notice notice-success"><p>' . esc_html__( 'Done.', 'ks-private-travel' ) . '</p><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $log ) ) . '</li></ul></div>';
				}
				if ( isset( $_POST['kspt_update'] ) && check_admin_referer( 'kspt_import' ) ) {
					$log = kspt_run_site_update();
					echo '<div class="notice notice-success"><p>' . esc_html__( 'Done.', 'ks-private-travel' ) . '</p><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $log ) ) . '</li></ul></div>';
				}
				echo '<h2>' . esc_html__( 'Apply the 24 December changes', 'ks-private-travel' ) . '</h2>';
				echo '<p>' . esc_html__( 'For a site that is already set up. Puts the Maldives photo on About Me and the world map and new wording on Destinations, changes the Grand Rail and Villas photos, swaps City Breaks for Wellness, and fills in the ABTA, IATA, ATOL, AITO and Facebook details. It replaces only the original text and photos: anything you have since rewritten is left alone and listed for you. Safe to press twice.', 'ks-private-travel' ) . '</p>';
				echo '<form method="post">';
				wp_nonce_field( 'kspt_import' );
				submit_button( __( 'Apply changes', 'ks-private-travel' ), 'primary', 'kspt_update' );
				echo '</form>';
				echo '<h2>' . esc_html__( 'Set up a new site', 'ks-private-travel' ) . '</h2>';
				echo '<p>' . esc_html__( 'Creates the draft pages, destinations, experiences and Postcards, with free-licence photography. Existing items with the same slug are left alone, but the site title, tagline and home page setting are reset and any deleted draft item is created again.', 'ks-private-travel' ) . '</p>';
				echo '<form method="post">';
				wp_nonce_field( 'kspt_import' );
				submit_button( __( 'Import starter content', 'ks-private-travel' ), 'secondary', 'kspt_import' );
				echo '</form></div>';
			}
		);
	}
);

/**
 * Attach a photo as the featured image: import into the Media Library when the
 * server can download it, otherwise fall back to the remote URL.
 *
 * @param int   $post_id Post ID.
 * @param array $photo   [ file id, page slug, photographer, alt ].
 */
function kspt_set_photo( $post_id, $photo ) {
	if ( ! $photo ) {
		return;
	}
	if ( isset( $photo['file'] ) ) {
		$id = kspt_import_bundled_image( $photo['file'], $photo['alt'], $post_id );
		if ( $id ) {
			set_post_thumbnail( $post_id, $id );
			delete_post_meta( $post_id, '_ks_image_credit' );
		}
		return;
	}
	list( $file, $slug, $author, $alt ) = $photo;
	$remote                             = 'https://images.unsplash.com/' . $file . '?q=80&auto=format&fit=crop';
	update_post_meta( $post_id, '_ks_image_credit', sprintf( 'Photo: %s on Unsplash (https://unsplash.com/photos/%s)', $author, $slug ) );

	if ( ! ( defined( 'KSPT_NO_SIDELOAD' ) && KSPT_NO_SIDELOAD ) ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = download_url( add_query_arg( 'w', 2400, $remote ) . '&fm=jpg' );
		if ( ! is_wp_error( $tmp ) ) {
			$id = media_handle_sideload(
				array(
					'name'     => sanitize_file_name( strtolower( $alt ) ) . '.jpg',
					'tmp_name' => $tmp,
				),
				$post_id,
				$alt,
				array( 'post_excerpt' => sprintf( 'Photo: %s on Unsplash', $author ) )
			);
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_wp_attachment_image_alt', $alt );
				set_post_thumbnail( $post_id, $id );
				return;
			}
			wp_delete_file( $tmp );
		}
	}
	update_post_meta( $post_id, '_ks_image_url', $remote );
	update_post_meta( $post_id, '_ks_image_alt', $alt );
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
	$have = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_kspt_bundled', // phpcs:ignore WordPress.DB.SlowDBQuery -- admin-only, rare.
			'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $have ) {
		return (int) $have[0];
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
 * Placeholder long-form body for a destination or experience.
 *
 * @param string $title Title.
 * @param string $lede  Opening paragraph.
 * @return string Block markup.
 */
function kspt_placeholder_body( $title, $lede ) {
	$p = function ( $t ) {
		return "<!-- wp:paragraph -->\n<p>" . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n";
	};
	$h = function ( $t ) {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $t ) . "</h2>\n<!-- /wp:heading -->\n";
	};
	return $p( $lede )
		. $p( 'Placeholder copy. Katherine will replace this with her own first-hand account: when she first visited ' . $title . ', what keeps her coming back and who it suits best.' )
		. $h( 'Why I love it' )
		. $p( 'Two or three short paragraphs on the feeling of the place, written in the first person. Specific details (a particular terrace, a guide by name, the best month for light) are what make this page useful to readers and to search engines.' )
		. $h( 'Where I would have you stay' )
		. $p( 'A shortlist of hotels, villas or lodges with a sentence on each and the kind of traveller it suits.' )
		. $h( 'When to go' )
		. $p( 'Best months, months to avoid, and how long to allow.' );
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
 * Add the postcards and the experiences that have finished copy, then bin the old samples.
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
		if ( empty( $item[3] ) ) {
			continue;
		}
		$log[] = kspt_add_entry(
			array(
				'post_type'    => 'ks_experience',
				'post_title'   => $item[0],
				'post_name'    => sanitize_title( $item[0] ),
				'post_excerpt' => $item[1],
				'post_content' => $body( $item[3] ),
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
 * Run the import.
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

	foreach ( $data['regions'] as $region ) {
		if ( ! term_exists( $region, 'ks_region' ) ) {
			wp_insert_term( $region, 'ks_region' );
		}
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

	// Destinations and experiences.
	foreach ( array(
		'ks_destination' => $data['destinations'],
		'ks_experience'  => $data['experiences'],
	) as $type => $items ) {
		foreach ( $items as $order => $item ) {
			if ( 'ks_experience' === $type && ! empty( $item[3] ) ) {
				continue; // Has finished copy: added by kspt_add_new_entries() below.
			}
			$title   = $item[0];
			$region  = 'ks_destination' === $type ? $item[1] : '';
			$excerpt = 'ks_destination' === $type ? $item[2] : $item[1];
			$photo   = 'ks_destination' === $type ? $item[3] : $item[2];
			if ( get_page_by_path( sanitize_title( $title ), OBJECT, $type ) ) {
				$log[] = "Skipped {$title} (exists)";
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => $type,
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_excerpt' => $excerpt,
					'post_content' => kspt_placeholder_body( $title, $excerpt ),
					'menu_order'   => $order,
				)
			);
			if ( $region ) {
				wp_set_object_terms( $id, $region, 'ks_region' );
			}
			kspt_set_photo( $id, $photo );
			$log[] = "Created {$title}";
		}
	}

	// Postcards, and the experiences that come with finished copy.
	$log = array_merge( $log, kspt_add_new_entries() );

	// Katherine's Maldives photo on About Me.
	$log[] = kspt_update_about_photo();

	// Testimonials: add any missing (matched by name); remove the old draft samples.
	$have  = get_posts(
		array(
			'post_type'   => 'ks_testimonial',
			'numberposts' => -1,
			'post_status' => 'any',
		)
	);
	$names = array();
	foreach ( $have as $p ) {
		if ( 0 === strpos( $p->post_title, 'Sample review' ) ) {
			wp_delete_post( $p->ID, true );
			$log[] = 'Removed a sample testimonial';
		} else {
			$names[] = $p->post_title;
		}
	}
	foreach ( $data['testimonials'] as $order => $t ) {
		if ( in_array( $t[0], $names, true ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'ks_testimonial',
				'post_status'  => 'publish',
				'post_title'   => $t[0],
				'post_content' => $t[1],
				'post_excerpt' => $t[2],
				'menu_order'   => $order,
			)
		);
		$log[] = 'Added testimonial: ' . $t[0];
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
