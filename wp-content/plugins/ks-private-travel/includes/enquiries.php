<?php
/**
 * Enquiry form: [ks_enquiry_form].
 *
 * Every enquiry is saved as a private "Enquiry" in wp-admin (so nothing is lost if
 * email fails) and emailed to the address in Settings → Travel Collection. Spam
 * protection: nonce, honeypot field, minimum fill time and a per-IP rate limit.
 *
 * Link to the form with ?interest=Amalfi%20Coast to prefill the destination.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'ks_enquiry',
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'ks-private-travel' ),
					'singular_name' => __( 'Enquiry', 'ks-private-travel' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 22,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Form fields: name => array( label, type, required, options ).
 */
function kspt_enquiry_fields() {
	return array(
		'ks_name'       => array( __( 'Your name', 'ks-private-travel' ), 'text', true ),
		'ks_email'      => array( __( 'Email', 'ks-private-travel' ), 'email', true ),
		'ks_phone'      => array( __( 'Telephone', 'ks-private-travel' ), 'tel', false ),
		'ks_contact_by' => array( __( 'Best way to reach you', 'ks-private-travel' ), 'select', false, array( 'Email', 'Telephone', 'Video call' ) ),
		'ks_interest'   => array( __( 'Where are you dreaming of?', 'ks-private-travel' ), 'text', false ),
		'ks_when'       => array( __( 'When would you like to travel?', 'ks-private-travel' ), 'text', false ),
		'ks_party'      => array( __( 'Who is travelling?', 'ks-private-travel' ), 'select', false, array( 'Just me', 'Two of us', 'Family with children', 'Group of friends', 'Not sure yet' ) ),
		'ks_budget'     => array( __( 'Approximate budget per person', 'ks-private-travel' ), 'select', false, array( 'Under £5,000', '£5,000 to £10,000', '£10,000 to £20,000', '£20,000 and above', 'Prefer to discuss' ) ),
		'ks_message'    => array( __( 'Tell me a little more', 'ks-private-travel' ), 'textarea', false ),
	);
}

add_shortcode(
	'ks_enquiry_form',
	function () {
		$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'sent' === $status ) {
			return '<div class="ks-notice" id="enquiry" role="status"><strong>' . esc_html__( 'Thank you.', 'ks-private-travel' ) . '</strong> ' . esc_html__( 'Your enquiry is with me and I will be in touch personally, usually within one working day.', 'ks-private-travel' ) . '</div>';
		}
		$prefill = isset( $_GET['interest'] ) ? sanitize_text_field( wp_unslash( $_GET['interest'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

		ob_start();
		if ( 'error' === $status ) {
			echo '<div class="ks-notice" role="alert">' . esc_html__( 'Please add your name, a valid email address and tick the privacy box, then try again.', 'ks-private-travel' ) . '</div>';
		}
		?>
		<form class="ks-form" id="enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="kspt_enquiry">
			<input type="hidden" name="ks_started" value="<?php echo esc_attr( time() ); ?>">
			<input type="hidden" name="ks_return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'kspt_enquiry', 'ks_nonce' ); ?>
			<div class="ks-hp" aria-hidden="true"><label for="ks_website">Website</label><input type="text" id="ks_website" name="ks_website" tabindex="-1" autocomplete="off"></div>
			<?php
			foreach ( kspt_enquiry_fields() as $name => $f ) :
				$full = in_array( $f[1], array( 'textarea' ), true ) || 'ks_interest' === $name;
				$req  = $f[2] ? ' required' : '';
				?>
				<div class="ks-field<?php echo $full ? ' ks-field--full' : ''; ?>">
					<label for="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $f[0] ); ?><?php echo $f[2] ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
					<?php if ( 'textarea' === $f[1] ) : ?>
						<textarea id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" placeholder="<?php esc_attr_e( 'A milestone to celebrate, a hotel you loved, things you would rather avoid…', 'ks-private-travel' ); ?>"></textarea>
					<?php elseif ( 'select' === $f[1] ) : ?>
						<select id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>">
							<option value=""><?php esc_html_e( 'Please choose', 'ks-private-travel' ); ?></option>
							<?php foreach ( $f[3] as $opt ) : ?>
								<option><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input type="<?php echo esc_attr( $f[1] ); ?>" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo 'ks_interest' === $name ? ' value="' . esc_attr( $prefill ) . '"' : ''; ?><?php echo $req; // phpcs:ignore ?> autocomplete="<?php echo esc_attr( array( 'ks_name' => 'name', 'ks_email' => 'email', 'ks_phone' => 'tel' )[ $name ] ?? 'off' ); ?>">
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<div class="ks-field ks-field--full">
				<label class="ks-consent"><input type="checkbox" name="ks_consent" value="1" required> <span><?php echo wp_kses_post( sprintf( /* translators: %s: privacy policy URL */ __( 'I am happy for Katherine to contact me about this enquiry. See the <a href="%s">privacy notice</a>.', 'ks-private-travel' ), esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ) ) ); ?></span></label>
			</div>
			<button type="submit"><?php esc_html_e( 'Send my enquiry', 'ks-private-travel' ); ?></button>
		</form>
		<?php
		return ob_get_clean();
	}
);

/**
 * Handle a submission.
 */
function kspt_handle_enquiry() {
	$return = isset( $_POST['ks_return'] ) ? esc_url_raw( wp_unslash( $_POST['ks_return'] ) ) : home_url( '/contact/' );
	$return = wp_validate_redirect( $return, home_url( '/contact/' ) );
	$back   = function ( $status ) use ( $return ) {
		wp_safe_redirect( add_query_arg( 'enquiry', $status, $return ) . '#enquiry' );
		exit;
	};

	if ( ! isset( $_POST['ks_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ks_nonce'] ) ), 'kspt_enquiry' ) ) {
		$back( 'error' );
	}
	// Bots: honeypot filled, or submitted in under three seconds. Pretend success.
	$started = isset( $_POST['ks_started'] ) ? (int) $_POST['ks_started'] : 0;
	if ( ! empty( $_POST['ks_website'] ) || ( time() - $started ) < 3 ) {
		$back( 'sent' );
	}
	$ip_key = 'kspt_rl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$back( 'sent' );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$data = array();
	foreach ( kspt_enquiry_fields() as $name => $f ) {
		$raw           = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$data[ $name ] = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	}
	if ( '' === $data['ks_name'] || ! is_email( $data['ks_email'] ) || empty( $_POST['ks_consent'] ) ) {
		$back( 'error' );
	}

	$lines = array();
	foreach ( kspt_enquiry_fields() as $name => $f ) {
		if ( '' !== $data[ $name ] ) {
			$lines[] = $f[0] . ': ' . $data[ $name ];
		}
	}
	$body = implode( "\n", $lines );

	wp_insert_post(
		array(
			'post_type'    => 'ks_enquiry',
			'post_status'  => 'private',
			/* translators: 1: name, 2: destination */
			'post_title'   => sprintf( __( '%1$s – %2$s', 'ks-private-travel' ), $data['ks_name'], $data['ks_interest'] ? $data['ks_interest'] : __( 'general enquiry', 'ks-private-travel' ) ),
			'post_content' => $body,
		)
	);

	$to = kspt_opt( 'enquiry_to' ) ? kspt_opt( 'enquiry_to' ) : get_option( 'admin_email' );
	wp_mail(
		$to,
		/* translators: %s: enquirer name */
		sprintf( __( 'New travel enquiry from %s', 'ks-private-travel' ), $data['ks_name'] ),
		$body,
		array( 'Reply-To: ' . $data['ks_name'] . ' <' . $data['ks_email'] . '>' )
	);

	$back( 'sent' );
}
add_action( 'admin_post_nopriv_kspt_enquiry', 'kspt_handle_enquiry' );
add_action( 'admin_post_kspt_enquiry', 'kspt_handle_enquiry' );
