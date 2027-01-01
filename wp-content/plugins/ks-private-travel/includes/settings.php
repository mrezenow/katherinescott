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
		'phone'          => array( __( 'Telephone', 'ks-private-travel' ), 'business', 'text' ),
		'whatsapp'       => array( __( 'WhatsApp number (blank hides the header icon)', 'ks-private-travel' ), 'business', 'text' ),
		'email'          => array( __( 'Public email', 'ks-private-travel' ), 'business', 'email' ),
		'enquiry_to'     => array( __( 'Send enquiries to', 'ks-private-travel' ), 'business', 'email' ),
		'autoreply'      => array( __( 'Email each client a short confirmation (turn on once SMTP is set up)', 'ks-private-travel' ), 'business', 'checkbox' ),
		'locality'       => array( __( 'Based in (join two places with “and”; the county is shown only with a single place)', 'ks-private-travel' ), 'business', 'text' ),
		'region'         => array( __( 'County / region', 'ks-private-travel' ), 'business', 'text' ),
		'country'        => array( __( 'Country code (e.g. GB)', 'ks-private-travel' ), 'business', 'text' ),
		'company_name'   => array( __( 'Registered company name', 'ks-private-travel' ), 'business', 'text' ),
		'company_number' => array( __( 'Company registration number', 'ks-private-travel' ), 'business', 'text' ),
		'agency'         => array( __( 'Agency that holds the memberships below (always shown beside them; blank = Select World Travel)', 'ks-private-travel' ), 'business', 'text' ),
		'abta'           => array( __( 'ABTA number (blank hides the logo)', 'ks-private-travel' ), 'business', 'text' ),
		'iata'           => array( __( 'IATA number (blank hides the logo)', 'ks-private-travel' ), 'business', 'text' ),
		'atol'           => array( __( 'ATOL number (blank hides the logo)', 'ks-private-travel' ), 'business', 'text' ),
		'aito'           => array( __( 'Member of AITO (untick to hide the logo)', 'ks-private-travel' ), 'business', 'checkbox' ),
		'google_reviews' => array( __( 'Google reviews link (shows “Read all reviews on Google” under the testimonials)', 'ks-private-travel' ), 'social', 'url' ),
		'google_verify'  => array( __( 'Google Search Console code', 'ks-private-travel' ), 'search', 'code' ),
		'bing_verify'    => array( __( 'Bing Webmaster Tools code', 'ks-private-travel' ), 'search', 'code' ),
		'instagram'      => array( 'Instagram', 'social', 'url' ),
		'facebook'       => array( 'Facebook', 'social', 'url' ),
		'linkedin'       => array( 'LinkedIn', 'social', 'url' ),
		'google'         => array( __( 'Google Business Profile', 'ks-private-travel' ), 'social', 'url' ),
		'pinterest'      => array( 'Pinterest', 'social', 'url' ),
		'youtube'        => array( 'YouTube', 'social', 'url' ),
		'tiktok'         => array( 'TikTok', 'social', 'url' ),
		'x'              => array( 'X (Twitter)', 'social', 'url' ),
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
		'phone'          => '07805 756309',
		'whatsapp'       => '07805 756309',
		'email'          => 'enquiries@katherinescott.travel',
		'enquiry_to'     => 'enquiries@katherinescott.travel',
		'locality'       => 'Harrogate and Leeds',
		'region'         => 'North Yorkshire',
		'country'        => 'GB',
		'agency'         => 'Select World Travel',
		'company_name'   => 'Katherine Scott Travel Collection Ltd',
		'company_number' => '17653795',
		'abta'           => '89917',
		'iata'           => '9123382-2',
		'atol'           => '3262',
		'aito'           => '1',
		'instagram'      => 'https://www.instagram.com/katherinescotttravelcollection/',
		'facebook'       => 'https://www.facebook.com/share/1FGa5Kp2jG/',
		'linkedin'       => 'https://www.linkedin.com/in/katherine-scott-28927b229/',
		'google'         => 'https://maps.app.goo.gl/FSfXHYeFh5uB7tCZ9',
	);
}

/**
 * The places the business works from, e.g. array( 'Harrogate', 'Leeds' ).
 *
 * @return string[]
 */
function kspt_towns() {
	return array_values( array_filter( array_map( 'trim', preg_split( '/,|\s+and\s+|&/', kspt_opt( 'locality' ) ) ) ) );
}

/**
 * Where the business is based, as shown to visitors.
 *
 * The county is added only to a single town: Harrogate and Leeds are in different ones.
 *
 * @return string
 */
function kspt_based_in() {
	return count( kspt_towns() ) > 1 ? kspt_opt( 'locality' ) : implode( ', ', array_filter( array( kspt_opt( 'locality' ), kspt_opt( 'region' ) ) ) );
}

/**
 * The phone number in international form, e.g. "+44 7805 756309".
 *
 * UK numbers are stored the way British clients read them (07805 756309); the
 * tel: link and the structured data need the +44 form so they work from abroad.
 *
 * @param string $key Setting that holds the number: "phone" or "whatsapp".
 * @return string
 */
function kspt_phone_international( $key = 'phone' ) {
	$phone = trim( kspt_opt( $key ) );
	if ( '' === $phone || '+' === $phone[0] ) {
		return $phone;
	}
	if ( 'GB' === strtoupper( kspt_opt( 'country' ) ) && '0' === $phone[0] ) {
		return '+44 ' . ltrim( substr( $phone, 1 ) );
	}
	return $phone;
}

/**
 * The phone number as a tel: URI, e.g. "tel:+447805756309".
 *
 * @return string
 */
function kspt_phone_uri() {
	$digits = preg_replace( '/[^0-9+]/', '', kspt_phone_international() );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Link that opens a WhatsApp chat with Katherine, e.g. "https://wa.me/447805756309".
 *
 * @return string
 */
function kspt_whatsapp_url() {
	$digits = preg_replace( '/[^0-9]/', '', kspt_phone_international( 'whatsapp' ) );
	return $digits ? 'https://wa.me/' . $digits : '';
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
						// WordPress also runs this when code saves the option. A field that was not sent
						// must stay unset, so that its default applies, not become a deliberate blank.
						if ( ! isset( $input[ $key ] ) ) {
							continue;
						}
						$val = trim( (string) $input[ $key ] );
						if ( 'checkbox' === $field[2] ) {
							$clean[ $key ] = $val ? '1' : '';
						} elseif ( 'url' === $field[2] ) {
							$clean[ $key ] = esc_url_raw( $val );
						} elseif ( 'code' === $field[2] ) { // The whole <meta> tag may be pasted, or the code alone.
							$clean[ $key ] = preg_replace( '/[^A-Za-z0-9_\-]/', '', preg_match( '/content=["\'“”]([^"\'“”]+)/u', $val, $m ) ? $m[1] : $val );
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
		'search'   => __( 'Search engines: paste the verification tag or code they give you', 'ks-private-travel' ),
	);
	echo '<div class="wrap"><h1>' . esc_html__( 'Travel Collection settings', 'ks-private-travel' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'kspt' );
	foreach ( $groups as $group => $title ) {
		echo '<h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation">';
		foreach ( kspt_fields() as $key => $field ) {
			if ( $group !== $field[1] ) {
				continue;
			}
			if ( 'checkbox' === $field[2] ) {
				$input = sprintf( '<input type="hidden" name="kspt_settings[%1$s]" value=""><input type="checkbox" id="kspt_%1$s" name="kspt_settings[%1$s]" value="1"%2$s>', esc_attr( $key ), checked( kspt_opt( $key ), '1', false ) );
			} else {
				$input = sprintf( '<input class="regular-text" type="%1$s" id="kspt_%2$s" name="kspt_settings[%2$s]" value="%3$s">', esc_attr( $field[2] ), esc_attr( $key ), esc_attr( kspt_opt( $key ) ) );
			}
			printf(
				'<tr><th scope="row"><label for="kspt_%1$s">%2$s</label></th><td>%3$s</td></tr>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				$input // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
			);
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}

/**
 * Fill membership details and the Facebook link that an older version left blank.
 *
 * Versions 0.4.0 to 0.7.0 blanked the agency, IATA and AITO settings while filling in
 * the ABTA and ATOL numbers. This runs once per site, so a field cleared later stays clear.
 *
 * @return bool Whether anything was filled in.
 */
function kspt_repair_settings() {
	if ( get_option( 'kspt_memberships_checked' ) ) {
		return false;
	}
	update_option( 'kspt_memberships_checked', '1' );
	$saved = get_option( 'kspt_settings' );
	if ( ! is_array( $saved ) ) {
		return false;
	}
	$filled = $saved;
	foreach ( array( 'agency', 'abta', 'iata', 'atol', 'aito', 'facebook' ) as $key ) {
		if ( empty( $filled[ $key ] ) ) {
			$filled[ $key ] = kspt_defaults()[ $key ];
		}
	}
	return $filled !== $saved && update_option( 'kspt_settings', $filled );
}
add_action( 'init', 'kspt_repair_settings' );

// The footer is on every page, so clear LiteSpeed's page cache (Hostinger) when settings change.
add_action(
	'update_option_kspt_settings',
	function () {
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- LiteSpeed Cache's own hook.
	}
);
