<?php
/**
 * Destinations and Experiences post types, plus a shared Region taxonomy.
 *
 * Single URLs nest under the matching page (/destinations/amalfi-coast/), so the
 * Destinations and Experiences pages stay ordinary, editable pages.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register post types and taxonomy.
 */
function kspt_register_content_types() {
	$common = array(
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'hierarchical'  => false,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions', 'custom-fields' ),
		'menu_position' => 21,
	);

	register_post_type(
		'ks_destination',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => __( 'Destinations', 'ks-private-travel' ),
					'singular_name' => __( 'Destination', 'ks-private-travel' ),
					'add_new_item'  => __( 'Add destination', 'ks-private-travel' ),
					'edit_item'     => __( 'Edit destination', 'ks-private-travel' ),
				),
				'menu_icon' => 'dashicons-location-alt',
				'rewrite'   => array(
					'slug'       => 'destinations',
					'with_front' => false,
				),
			)
		)
	);

	register_post_type(
		'ks_experience',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => __( 'Experiences', 'ks-private-travel' ),
					'singular_name' => __( 'Experience', 'ks-private-travel' ),
					'add_new_item'  => __( 'Add experience', 'ks-private-travel' ),
					'edit_item'     => __( 'Edit experience', 'ks-private-travel' ),
				),
				'menu_icon' => 'dashicons-star-filled',
				'rewrite'   => array(
					'slug'       => 'experiences',
					'with_front' => false,
				),
			)
		)
	);

	register_taxonomy(
		'ks_region',
		array( 'ks_destination', 'ks_experience', 'post' ),
		array(
			'labels'            => array(
				'name'          => __( 'Regions', 'ks-private-travel' ),
				'singular_name' => __( 'Region', 'ks-private-travel' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'region' ),
		)
	);

	// Pages use their excerpt as the hero subtitle and meta description.
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'kspt_register_content_types' );

/**
 * End every destination and experience with a prefilled enquiry button.
 */
add_filter(
	'the_content',
	function ( $content ) {
		if ( ! is_singular( array( 'ks_destination', 'ks_experience' ) ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$url = add_query_arg( 'interest', rawurlencode( get_the_title() ), home_url( '/contact/' ) ) . '#enquiry';
		return $content . sprintf(
			'<div class="wp-block-buttons" style="margin-top:2.5rem"><div class="wp-block-button ks-dark-outline is-style-outline"><a class="wp-block-button__link wp-element-button" href="%1$s">%2$s</a></div></div>',
			esc_url( $url ),
			/* translators: %s: destination or experience name */
			esc_html( sprintf( __( 'Enquire about %s', 'ks-private-travel' ), get_the_title() ) )
		);
	}
);
