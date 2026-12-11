<?php
/**
 * One-click starter content: Tools → KS Starter Content.
 *
 * Creates the six pages, nine destinations, six experiences, client testimonials and three
 * Postcards, sets the front page and posts page, and imports the draft photography.
 * Safe to run twice: anything that already exists (matched by slug) is skipped.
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
				echo '<p>' . esc_html__( 'Creates the draft pages, destinations, experiences and Postcards with placeholder copy and free-licence photography. Existing items with the same slug are left alone.', 'ks-private-travel' ) . '</p>';
				echo '<form method="post">';
				wp_nonce_field( 'kspt_import' );
				submit_button( __( 'Import starter content', 'ks-private-travel' ), 'primary', 'kspt_import' );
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
 * Placeholder long-form body for a destination, experience or postcard.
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

	// Postcards (blog posts).
	foreach ( $data['posts'] as $post ) {
		list( $title, $excerpt, $when, $photo ) = $post;
		if ( get_page_by_path( sanitize_title( $title ), OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_content' => kspt_placeholder_body( $title, $excerpt ),
				'post_date'    => wp_date( 'Y-m-d H:i:s', strtotime( $when ) ),
			)
		);
		kspt_set_photo( $id, $photo );
		$log[] = "Created postcard {$title}";
	}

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
