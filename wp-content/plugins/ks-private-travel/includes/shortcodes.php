<?php
/**
 * Shortcodes used by the theme's footer and Contact page.
 *
 * [ks_social_links]    Icon links to every social profile set in Settings → Travel Collection.
 * [ks_contact_details] Phone, email and location.
 * [ks_memberships]     Who holds the ABTA and IATA numbers, with their logos once supplied.
 * [ks_legal_line]      Memberships, then copyright, company number and ATOL.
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
		$place = trim( implode( ', ', array_filter( array( kspt_opt( 'locality' ), kspt_opt( 'region' ) ) ) ) );
		if ( $place ) {
			$rows[] = '<li><span>' . esc_html__( 'Based in', 'ks-private-travel' ) . '</span>' . esc_html( $place ) . '</li>';
		}
		return $rows ? '<ul class="ks-contact-list">' . implode( '', $rows ) . '</ul>' : '';
	}
);

/**
 * One plain sentence saying who holds the ABTA and IATA numbers.
 *
 * Katherine works through an agency that is the member. ABTA's Code of Conduct
 * forbids presenting a non-member as a member, so the agency is always named.
 *
 * @return string Plain text, or '' when no number is set.
 */
function kspt_memberships_text() {
	$numbers = array();
	if ( kspt_opt( 'abta' ) ) {
		$numbers[] = 'ABTA ' . kspt_opt( 'abta' );
	}
	if ( kspt_opt( 'iata' ) ) {
		$numbers[] = 'IATA ' . kspt_opt( 'iata' );
	}
	if ( ! $numbers ) {
		return '';
	}
	$numbers = implode( ', ', $numbers );
	/* translators: 1: agency name, 2: membership numbers */
	return kspt_opt( 'agency' ) ? sprintf( __( 'Katherine Scott works through %1$s (%2$s).', 'ks-private-travel' ), kspt_opt( 'agency' ), $numbers ) : $numbers;
}

/**
 * The memberships sentence with any logos that have been supplied.
 *
 * @return string HTML.
 */
function kspt_memberships_html() {
	$text = kspt_memberships_text();
	if ( ! $text ) {
		return '';
	}
	$logos = '';
	foreach ( array(
		'abta' => 'ABTA',
		'iata' => 'IATA',
	) as $key => $name ) {
		if ( kspt_opt( $key ) && kspt_opt( $key . '_logo' ) ) {
			$logos .= sprintf(
				'<img src="%1$s" alt="%2$s" loading="lazy" style="height:3rem;width:auto;background:#fff;padding:.35rem;border-radius:3px">',
				esc_url( kspt_opt( $key . '_logo' ) ),
				esc_attr( trim( $name . ', ' . kspt_opt( 'agency' ), ', ' ) )
			);
		}
	}
	return '<div class="ks-memberships">' . ( $logos ? '<p style="display:flex;gap:.75rem;margin:0 0 .75rem">' . $logos . '</p>' : '' ) . '<p class="ks-legal" style="margin:0 0 .5rem">' . esc_html( $text ) . '</p></div>';
}
add_shortcode( 'ks_memberships', 'kspt_memberships_html' );

add_shortcode(
	'ks_legal_line',
	function () {
		$bits = array( '&copy; ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ) ) );
		if ( kspt_opt( 'company_number' ) ) {
			$bits[] = esc_html__( 'Company no.', 'ks-private-travel' ) . ' ' . esc_html( kspt_opt( 'company_number' ) );
		}
		if ( kspt_opt( 'atol' ) ) {
			$bits[] = 'ATOL ' . esc_html( kspt_opt( 'atol' ) );
		}
		return '<div class="ks-legal-block">' . kspt_memberships_html() . '<p class="ks-legal">' . implode( ' · ', $bits ) . '</p></div>';
	}
);
