<?php
/**
 * Business details and social profiles, edited under Settings → Travel Collection.
 *
 * One source of truth: the footer, contact page, enquiry emails and the
 * structured data (schema.org sameAs, telephone, email) all read from here.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => array( label, group, type ).
 */
function kspt_fields() {
	return array(
		'phone'           => array( __( 'Telephone', 'ks-private-travel' ), 'business', 'text' ),
		'email'           => array( __( 'Public email', 'ks-private-travel' ), 'business', 'email' ),
		'enquiry_to'      => array( __( 'Send enquiries to (defaults to admin email)', 'ks-private-travel' ), 'business', 'email' ),
		'locality'        => array( __( 'Town / city', 'ks-private-travel' ), 'business', 'text' ),
		'region'          => array( __( 'County / region', 'ks-private-travel' ), 'business', 'text' ),
		'country'         => array( __( 'Country code (e.g. GB)', 'ks-private-travel' ), 'business', 'text' ),
		'company_number'  => array( __( 'Company registration number', 'ks-private-travel' ), 'business', 'text' ),
		'abta'            => array( __( 'ABTA number', 'ks-private-travel' ), 'business', 'text' ),
		'atol'            => array( __( 'ATOL number', 'ks-private-travel' ), 'business', 'text' ),
		'google_reviews'  => array( __( 'Google reviews link', 'ks-private-travel' ), 'social', 'url' ),
		'instagram'       => array( 'Instagram', 'social', 'url' ),
		'facebook'        => array( 'Facebook', 'social', 'url' ),
		'linkedin'        => array( 'LinkedIn', 'social', 'url' ),
		'pinterest'       => array( 'Pinterest', 'social', 'url' ),
		'youtube'         => array( 'YouTube', 'social', 'url' ),
		'tiktok'          => array( 'TikTok', 'social', 'url' ),
		'x'               => array( 'X (Twitter)', 'social', 'url' ),
	);
}

/**
 * Get one setting.
 *
 * @param string $key Field key.
 * @return string
 */
function kspt_opt( $key ) {
	$opts = get_option( 'kspt_settings', array() );
	if ( isset( $opts[ $key ] ) ) {
		return (string) $opts[ $key ];
	}
	$defaults = kspt_defaults();
	return $defaults[ $key ] ?? '';
}

/**
 * Known facts used until the settings page is first saved.
 *
 * Once saved, the saved values win, including a field deliberately left blank.
 * Networks Katherine is not on stay empty so no icon links to a generic site.
 *
 * @return array<string,string>
 */
function kspt_defaults() {
	return array(
		'locality'  => 'Harrogate',
		'region'    => 'North Yorkshire',
		'country'   => 'GB',
		'instagram' => 'https://www.instagram.com/kscottprivatetravelharrogate/',
	);
}

/**
 * Social profile URLs that have been filled in, in display order.
 *
 * @return array<string,string>
 */
function kspt_social_profiles() {
	$out = array();
	foreach ( kspt_fields() as $key => $field ) {
		if ( 'social' === $field[1] && 'google_reviews' !== $key && kspt_opt( $key ) ) {
			$out[ $key ] = kspt_opt( $key );
		}
	}
	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'kspt',
			'kspt_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $input ) {
					$clean = array();
					foreach ( kspt_fields() as $key => $field ) {
						$val = isset( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';
						if ( 'url' === $field[2] ) {
							$clean[ $key ] = esc_url_raw( $val );
						} elseif ( 'email' === $field[2] ) {
							$clean[ $key ] = sanitize_email( $val );
						} else {
							$clean[ $key ] = sanitize_text_field( $val );
						}
					}
					return $clean;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Travel Collection', 'ks-private-travel' ),
			__( 'Travel Collection', 'ks-private-travel' ),
			'manage_options',
			'kspt-settings',
			'kspt_render_settings'
		);
	}
);

/**
 * Settings screen.
 */
function kspt_render_settings() {
	$groups = array(
		'business' => __( 'Business details', 'ks-private-travel' ),
		'social'   => __( 'Social profiles (leave blank to hide)', 'ks-private-travel' ),
	);
	echo '<div class="wrap"><h1>' . esc_html__( 'Travel Collection settings', 'ks-private-travel' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'kspt' );
	foreach ( $groups as $group => $title ) {
		echo '<h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation">';
		foreach ( kspt_fields() as $key => $field ) {
			if ( $group !== $field[1] ) {
				continue;
			}
			printf(
				'<tr><th scope="row"><label for="kspt_%1$s">%2$s</label></th><td><input class="regular-text" type="%3$s" id="kspt_%1$s" name="kspt_settings[%1$s]" value="%4$s"></td></tr>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				esc_attr( $field[2] ),
				esc_attr( kspt_opt( $key ) )
			);
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}
