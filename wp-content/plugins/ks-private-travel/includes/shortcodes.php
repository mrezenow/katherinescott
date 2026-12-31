<?php
/**
 * Shortcodes used by the theme's footer and Contact page.
 *
 * [ks_social_links]    Icon links to every social profile set in Settings → Travel Collection.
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
 * Katherine works through an agency that is the member. ABTA's Code of Conduct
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
		? sprintf( __( 'Katherine Scott works through %s, a member of AITO.', 'ks-private-travel' ), $holder )
		/* translators: %s: agency name and membership numbers */
		: sprintf( __( 'Katherine Scott works through %s.', 'ks-private-travel' ), $holder );
}

/**
 * The membership logos on a white panel.
 *
 * The files in assets/logos are the bodies' own artwork and must not be redrawn or
 * recoloured, so they sit on a white panel. Styles are inline so that updating the
 * plugin alone is enough. The IATA file carries its own wide white border, which the
 * negative margin offsets. The logos are paired so that phones show two rows of two.
 *
 * @return string HTML.
 */
function kspt_logos_html() {
	$logos = array();
	foreach ( array(
		'abta' => array( 'ABTA', 'abta.svg', 117, 45, '0' ),
		'iata' => array( 'IATA', 'iata.svg', 84, 84, '-15px -8px' ),
		'atol' => array( 'ATOL', 'atol.jpg', 56, 56, '0' ),
		'aito' => array( 'AITO', 'aito.svg', 76, 52, '0' ),
	) as $key => $logo ) {
		if ( ! kspt_opt( $key ) ) {
			continue;
		}
		$agency = kspt_agency();
		$logos[] = sprintf(
			'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="lazy" style="width:%3$dpx;height:%4$dpx;margin:%5$s">',
			esc_url( plugins_url( 'assets/logos/' . $logo[1], KSPT_FILE ) ),
			/* translators: 1: logo name, 2: agency name */
			esc_attr( sprintf( __( '%1$s (held by %2$s)', 'ks-private-travel' ), $logo[0], $agency ) ),
			$logo[2],
			$logo[3],
			esc_attr( $logo[4] )
		);
	}
	$pairs = '';
	foreach ( array_chunk( $logos, 2 ) as $pair ) {
		$pairs .= '<div style="display:flex;align-items:center;gap:1.25rem">' . implode( '', $pair ) . '</div>';
	}
	return $pairs ? '<div style="display:inline-flex;flex-wrap:wrap;justify-content:center;gap:1rem 1.25rem;margin:0 0 1rem;padding:1rem 1.25rem;background:#fff;border-radius:3px">' . $pairs . '</div>' : '';
}

add_shortcode(
	'ks_memberships',
	function () {
		$text = kspt_memberships_text();
		return $text ? '<div class="ks-memberships">' . kspt_logos_html() . '<p class="ks-legal" style="margin:0 0 .5rem">' . esc_html( $text ) . '</p></div>' : '';
	}
);

/**
 * The footer's legal wording, as given by Ian on 31 December 2026.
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
		$out[] = sprintf( '%1$s is registered in England and Wales, company number %2$s.', $company, kspt_opt( 'company_number' ) )
			. ( kspt_opt( 'company_office' ) ? ' Registered office: ' . rtrim( kspt_opt( 'company_office' ), '.' ) . '.' : '' );
	}
	$numbers = implode( ', ', array_filter( array( kspt_opt( 'abta' ) ? 'ABTA ' . kspt_opt( 'abta' ) : '', kspt_opt( 'atol' ) ? 'ATOL ' . kspt_opt( 'atol' ) : '' ) ) );
	$out[]   = sprintf( '%1$s acts as an agent under %2$s. All bookings and payments are processed by %3$s.', $company, trim( "{$agency} {$numbers}" ), $agency );
	$out[]   = 'Financial protection varies depending on the arrangements you book. We will confirm what protection applies before you book. Where a booking is ATOL protected, you will receive an ATOL Certificate.';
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
