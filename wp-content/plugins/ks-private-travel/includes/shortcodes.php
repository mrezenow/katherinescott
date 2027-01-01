<?php
/**
 * Shortcodes used by the theme's footer and Contact page.
 *
 * [ks_social_links]    Icon links to every social profile set in Settings → Travel Collection.
 * [ks_contact_icons]   Header: email, telephone and WhatsApp as three line icons.
 * [ks_contact_details] Phone, email and location.
 * [ks_memberships]     Who holds the ABTA, IATA, ATOL and AITO memberships, with their logos.
 * [ks_legal_line]      Footer: the logos, copyright, company details, agency and financial protection.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'ks_social_links',
	function () {
		$profiles = kspt_social_profiles();
		if ( ! $profiles ) {
			return '';
		}
		$icons  = require KSPT_DIR . 'includes/icons.php';
		$labels = kspt_fields();
		$html   = '<ul class="ks-social">';
		foreach ( $profiles as $key => $url ) {
			$html .= sprintf(
				'<li><a href="%1$s" rel="me noopener" target="_blank" aria-label="%2$s"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="%3$s"/></svg></a></li>',
				esc_url( $url ),
				/* translators: %s: social network name */
				esc_attr( sprintf( __( 'Katherine Scott on %s', 'ks-private-travel' ), $labels[ $key ][0] ) ),
				esc_attr( $icons[ $key ] ?? '' )
			);
		}
		return $html . '</ul>';
	}
);

add_shortcode(
	'ks_contact_icons',
	function () {
		// Outline icons from Tabler Icons (MIT), see CREDITS.md. The theme sets their colour and line weight.
		$links = array(
			array( home_url( '/contact/#enquiry' ), __( 'Email Katherine: go to the enquiry form', 'ks-private-travel' ), '<path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10"/><path d="M3 7l9 6l9 -6"/>' ),
			/* translators: %s: phone number */
			array( kspt_phone_uri(), sprintf( __( 'Call Katherine on %s', 'ks-private-travel' ), kspt_opt( 'phone' ) ), '<path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>' ),
			array( kspt_whatsapp_url(), __( 'Message Katherine on WhatsApp', 'ks-private-travel' ), '<path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"/><path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1"/>' ),
		);
		$html = '';
		foreach ( $links as list( $url, $label, $paths ) ) {
			if ( $url ) {
				$html .= sprintf(
					'<a href="%1$s" aria-label="%2$s" title="%2$s"%3$s><svg viewBox="0 0 24 24" aria-hidden="true">%4$s</svg></a>',
					esc_url( $url, array( 'https', 'http', 'tel' ) ),
					esc_attr( $label ),
					0 === strpos( $url, 'https://wa.me/' ) ? ' target="_blank" rel="noopener"' : '',
					$paths
				);
			}
		}
		return '<div class="ks-contact-icons">' . $html . '</div>';
	}
);

add_shortcode(
	'ks_contact_details',
	function () {
		$rows  = array();
		$phone = kspt_opt( 'phone' );
		$email = kspt_opt( 'email' );
		if ( $phone ) {
			$rows[] = '<li><span>' . esc_html__( 'Telephone', 'ks-private-travel' ) . '</span><a href="' . esc_url( kspt_phone_uri(), array( 'tel' ) ) . '">' . esc_html( $phone ) . '</a></li>';
		}
		if ( $email ) {
			$rows[] = '<li><span>' . esc_html__( 'Email', 'ks-private-travel' ) . '</span><a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></li>';
		}
		$place = kspt_based_in();
		if ( $place ) {
			$rows[] = '<li><span>' . esc_html__( 'Based in', 'ks-private-travel' ) . '</span>' . esc_html( $place ) . '</li>';
		}
		return $rows ? '<ul class="ks-contact-list">' . implode( '', $rows ) . '</ul>' : '';
	}
);

/**
 * The agency that holds the memberships. Never blank, so they never read as Katherine's own.
 *
 * @return string
 */
function kspt_agency() {
	return kspt_opt( 'agency' ) ? kspt_opt( 'agency' ) : kspt_defaults()['agency'];
}

/**
 * One plain sentence saying who holds the memberships.
 *
 * The member is the agency Katherine is a partner of, not Katherine. ABTA's Code of Conduct
 * forbids presenting a non-member as a member, and the CAA requires agents to name
 * the ATOL holder, so the agency is always named.
 *
 * @return string Plain text, or '' when nothing is set.
 */
function kspt_memberships_text() {
	$numbers = array();
	foreach ( array(
		'abta' => 'ABTA',
		'iata' => 'IATA',
		'atol' => 'ATOL',
	) as $key => $name ) {
		if ( kspt_opt( $key ) ) {
			$numbers[] = $name . ' ' . kspt_opt( $key );
		}
	}
	$numbers = implode( ', ', $numbers );
	$agency  = kspt_agency();
	$aito    = (bool) kspt_opt( 'aito' );
	if ( ! $numbers && ! $aito ) {
		return '';
	}
	$holder = $numbers ? "{$agency} ({$numbers})" : $agency;
	return $aito
		/* translators: %s: agency name and membership numbers */
		? sprintf( __( 'Katherine Scott is a partner of %s, a member of AITO.', 'ks-private-travel' ), $holder )
		/* translators: %s: agency name and membership numbers */
		: sprintf( __( 'Katherine Scott is a partner of %s.', 'ks-private-travel' ), $holder );
}

/**
 * The membership logos, embossed on the slate footer.
 *
 * The files in assets/logos are tonal, transparent versions of the artwork Ian supplied,
 * made with tools/emboss-logo.py for the footer's slate (#40484d). A logo shows when its
 * setting is filled in and its file exists. They are paired so that phones show two rows of two.
 * Styles are inline so that updating the plugin alone is enough.
 *
 * @return string HTML.
 */
function kspt_logos_html() {
	$logos = array();
	foreach ( array(
		'abta' => array( 'ABTA', 129, 56 ),
		'atol' => array( 'ATOL', 84, 84 ),
		'iata' => array( 'IATA', 129, 83 ),
		'aito' => array( 'AITO', 92, 42 ),
	) as $key => $logo ) {
		$file = 'assets/logos/' . $key . '.webp';
		if ( ! kspt_opt( $key ) || ! file_exists( plugin_dir_path( KSPT_FILE ) . $file ) ) {
			continue;
		}
		$logos[] = sprintf(
			'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="lazy" style="width:%3$dpx;height:auto">',
			esc_url( plugins_url( $file, KSPT_FILE ) ),
			/* translators: 1: logo name, 2: agency name */
			esc_attr( sprintf( __( '%1$s (held by %2$s)', 'ks-private-travel' ), $logo[0], kspt_agency() ) ),
			$logo[1],
			$logo[2]
		);
	}
	$html = '';
	foreach ( array_chunk( $logos, 2 ) as $pair ) {
		$html .= '<div style="display:flex;align-items:center;gap:1.5rem">' . implode( '', $pair ) . '</div>';
	}
	return $html ? '<div class="ks-logos" style="display:flex;flex-wrap:wrap;align-items:center;gap:1.25rem 1.5rem;margin:0 0 1.5rem">' . $html . '</div>' : '';
}

add_shortcode(
	'ks_memberships',
	function () {
		$text = kspt_memberships_text();
		return $text ? '<div class="ks-memberships">' . kspt_logos_html() . '<p class="ks-legal" style="margin:0 0 .5rem">' . esc_html( $text ) . '</p></div>' : '';
	}
);

/**
 * The footer's legal wording, as given by Ian on 31 December 2026 and 1 January 2027.
 *
 * The registered office is left out at Ian's request. UK law requires it somewhere on the website
 * (SI 2015/17, regulation 25): the terms page shows it, and the footer links there on every page.
 *
 * A sentence whose details are blank in Settings is left out.
 *
 * @return string[] Plain-text paragraphs.
 */
function kspt_legal_paragraphs() {
	$company = kspt_opt( 'company_name' ) ? kspt_opt( 'company_name' ) : trim( get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ) );
	$agency  = kspt_agency();
	$out     = array( sprintf( '© %1$s %2$s. All rights reserved.', wp_date( 'Y' ), $company ) );
	if ( kspt_opt( 'company_number' ) ) {
		$out[] = sprintf( '%1$s is registered in England and Wales, company number %2$s.', $company, kspt_opt( 'company_number' ) );
	}
	$numbers = implode( ', ', array_filter( array( kspt_opt( 'abta' ) ? 'ABTA ' . kspt_opt( 'abta' ) : '', kspt_opt( 'atol' ) ? 'ATOL ' . kspt_opt( 'atol' ) : '' ) ) );
	$out[]   = sprintf( '%1$s is a partner of %2$s. All bookings and payments are processed by %3$s.', $company, $numbers ? "{$agency} ({$numbers})" : $agency, $agency );
	$out[]   = 'All our holidays are covered by ATOL and/or ABTA financial protection. We will confirm which applies before you book. Where a booking is ATOL protected, you will receive an ATOL Certificate.';
	return $out;
}

add_shortcode(
	'ks_legal_line',
	function () {
		$html = '';
		foreach ( kspt_legal_paragraphs() as $text ) {
			$html .= '<p class="ks-legal" style="margin:0 0 .6rem">' . esc_html( $text ) . '</p>';
		}
		return '<div class="ks-legal-block" style="max-width:52rem">' . kspt_logos_html() . $html . '</div>';
	}
);
