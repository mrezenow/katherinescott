<?php
/**
 * Enquiries are kept for 24 months after the final contact, then deleted for good.
 *
 * The site cannot see emails or phone calls, so it works from the latest of:
 * - the day the enquiry arrived,
 * - the day the same person last enquired,
 * - the "Last contact" date Katherine sets on the enquiry.
 *
 * Nothing is deleted without notice: Katherine is emailed a list at least 30 days before.
 * If that email cannot be sent, nothing on it is deleted and it is tried again the next day.
 * Changing the date, or a new enquiry from the same person, cancels the deletion.
 *
 * The Privacy policy page states the 24 months: change both together.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

const KSPT_KEEP_MONTHS = 24;
const KSPT_NOTICE_DAYS = 30;

/**
 * When an enquiry's own record says the last contact was, as Y-m-d.
 *
 * @param int $post_id Enquiry.
 * @return string
 */
function kspt_enquiry_contact( $post_id ) {
	return max( get_post_field( 'post_date', $post_id ) ? substr( get_post_field( 'post_date', $post_id ), 0, 10 ) : '', (string) get_post_meta( $post_id, '_kspt_last_contact', true ) );
}

/**
 * When an enquiry is due for deletion, counting every enquiry from the same address.
 *
 * @param int $post_id Enquiry.
 * @return int Timestamp.
 */
function kspt_enquiry_expires( $post_id ) {
	$last  = kspt_enquiry_contact( $post_id );
	$email = get_post_meta( $post_id, '_kspt_email', true );
	foreach ( $email ? kspt_enquiries_for( $email ) : array() as $p ) {
		$last = max( $last, kspt_enquiry_contact( $p->ID ) );
	}
	return ( new DateTimeImmutable( $last, wp_timezone() ) )->modify( '+' . KSPT_KEEP_MONTHS . ' months' )->getTimestamp();
}

add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'kspt_enquiry_retention' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'kspt_enquiry_retention' );
		}
	}
);
add_action( 'kspt_enquiry_retention', 'kspt_run_retention' );

/**
 * Daily: delete what is due and was announced, then announce what is due next.
 */
function kspt_run_retention() {
	$ids  = get_posts(
		array(
			'post_type'   => 'ks_enquiry',
			'post_status' => array( 'private', 'publish', 'draft', 'pending' ),
			'numberposts' => -1,
			'fields'      => 'ids',
			'date_query'  => array( array( 'before' => ( KSPT_KEEP_MONTHS - 2 ) . ' months ago' ) ),
		)
	);
	$soon = array();
	$gone = array();
	foreach ( $ids as $id ) {
		$expires = kspt_enquiry_expires( $id );
		if ( $expires > time() + KSPT_NOTICE_DAYS * DAY_IN_SECONDS ) {
			delete_post_meta( $id, '_kspt_notice' ); // Contact since the notice, so it needs a new one.
			continue;
		}
		$notice = (int) get_post_meta( $id, '_kspt_notice', true );
		if ( ! $notice ) {
			$soon[ $id ] = max( $expires, time() + KSPT_NOTICE_DAYS * DAY_IN_SECONDS );
		} elseif ( $expires <= time() && $notice <= time() - KSPT_NOTICE_DAYS * DAY_IN_SECONDS ) {
			$gone[] = $id;
		}
	}
	foreach ( $gone as $id ) { // Decided above for all, so that one deletion cannot change another's date.
		wp_delete_post( $id, true );
	}
	if ( ! $soon ) {
		return;
	}

	$lines = array();
	foreach ( $soon as $id => $when ) {
		$lines[] = '- ' . get_post_field( 'post_title', $id ) . ' (' . get_post_meta( $id, '_kspt_email', true ) . '), ' . sprintf( /* translators: %s: date */ __( 'to be deleted after %s', 'ks-private-travel' ), wp_date( 'j F Y', $when ) )
			. ( get_post_meta( $id, '_kspt_news', true ) ? '. ' . __( 'Asked for your newsletter: before then, check they are on your mailing list with the date they signed up.', 'ks-private-travel' ) : '' )
			. "\n  " . admin_url( 'post.php?post=' . (int) $id . '&action=edit' );
	}
	$sent = wp_mail(
		kspt_opt( 'enquiry_to' ) ? kspt_opt( 'enquiry_to' ) : get_option( 'admin_email' ),
		__( 'Old enquiries about to be deleted from your website', 'ks-private-travel' ),
		__( "These enquiries are nearly 24 months past the last contact the website knows about. The website cannot see your emails or calls.\n\nStill in touch with someone here? Open their enquiry, set \"Last contact\" to the date you last spoke, and press Update. It will then be kept for 24 months from that date.\n\nIf you do nothing, the website deletes them for good:", 'ks-private-travel' )
			. "\n\n" . implode( "\n\n", $lines ) . "\n\n"
			. __( 'Copies in your email account are not deleted by the website. Please delete those yourself, so that your privacy policy stays true.', 'ks-private-travel' )
	);
	if ( $sent ) {
		foreach ( array_keys( $soon ) as $id ) {
			update_post_meta( $id, '_kspt_notice', time() );
		}
	}
}

/*
 * The "Last contact" box on each enquiry.
 */
add_action(
	'add_meta_boxes_ks_enquiry',
	function () {
		add_meta_box( 'kspt-contact', __( 'Last contact', 'ks-private-travel' ), 'kspt_contact_box', 'ks_enquiry', 'side', 'high' );
	}
);

/**
 * Contents of the box.
 *
 * @param WP_Post $post Enquiry.
 */
function kspt_contact_box( $post ) {
	wp_nonce_field( 'kspt_contact', 'kspt_contact_nonce' );
	echo '<p><label for="kspt_last_contact">' . esc_html__( 'Date you were last in touch', 'ks-private-travel' ) . '</label><br><input type="date" id="kspt_last_contact" name="kspt_last_contact" max="' . esc_attr( wp_date( 'Y-m-d' ) ) . '" value="' . esc_attr( kspt_enquiry_contact( $post->ID ) ) . '"></p>';
	/* translators: %s: date */
	echo '<p>' . esc_html( sprintf( __( 'Kept until %s, 24 months after the last contact with this person. You will be emailed at least 30 days before it is deleted.', 'ks-private-travel' ), wp_date( 'j F Y', kspt_enquiry_expires( $post->ID ) ) ) ) . '</p>';
}

add_action(
	'save_post_ks_enquiry',
	function ( $post_id ) {
		if ( ! isset( $_POST['kspt_contact_nonce'], $_POST['kspt_last_contact'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kspt_contact_nonce'] ) ), 'kspt_contact' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$date = sanitize_text_field( wp_unslash( $_POST['kspt_last_contact'] ) );
		if ( preg_match( '/^(\d{4})-(\d\d)-(\d\d)$/', $date, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
			update_post_meta( $post_id, '_kspt_last_contact', min( $date, wp_date( 'Y-m-d' ) ) );
		}
	}
);
