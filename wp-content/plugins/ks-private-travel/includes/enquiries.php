<?php
/**
 * Enquiry form: [ks_enquiry_form].
 *
 * Every "Enquire" button on the site leads to this one form (Contact page,
 * anchor #enquiry), so there is a single, well-tested path for leads.
 *
 * Each valid enquiry is
 * 1. saved as a private "Enquiry" in wp-admin first, so no lead is lost if email fails;
 * 2. emailed to Settings → Travel Collection → "Send enquiries to", with Reply-To
 *    set to the client so Katherine can simply press Reply;
 * 3. optionally acknowledged to the client (Settings → "Email each client…").
 *
 * A separate, unticked box asks for the newsletter; the answer is kept with the enquiry.
 * Enquiries are deleted 24 months after the last contact: see enquiry-retention.php.
 *
 * Spam protection without third-party scripts: honeypot field, minimum fill time,
 * strict validation, and five submissions per hour per IP address. A nonce is
 * checked for logged-in users; for visitors it is not enforced because WordPress
 * nonces are identical for every logged-out visitor (so they stop no bot) and go
 * stale on cached pages, which would silently reject real clients.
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
				'labels'              => array(
					'name'          => __( 'Enquiries', 'ks-private-travel' ),
					'singular_name' => __( 'Enquiry', 'ks-private-travel' ),
					'edit_item'     => __( 'Enquiry', 'ks-private-travel' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 22,
				'supports'            => array( 'title', 'editor' ),
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
			)
		);
	}
);

/**
 * Form fields: name => array( label, type, required, options|maxlength ).
 */
function kspt_enquiry_fields() {
	return array(
		'ks_name'       => array( __( 'Your name', 'ks-private-travel' ), 'text', true, 100 ),
		'ks_email'      => array( __( 'Email', 'ks-private-travel' ), 'email', true, 150 ),
		'ks_phone'      => array( __( 'Telephone', 'ks-private-travel' ), 'tel', false, 40 ),
		'ks_contact_by' => array( __( 'Best way to reach you', 'ks-private-travel' ), 'select', false, array( 'Email', 'Telephone', 'Video call' ) ),
		'ks_interest'   => array( __( 'Where are you dreaming of?', 'ks-private-travel' ), 'text', false, 200 ),
		'ks_when'       => array( __( 'When would you like to travel?', 'ks-private-travel' ), 'text', false, 200 ),
		'ks_party'      => array( __( 'Who is travelling?', 'ks-private-travel' ), 'select', false, array( 'Just me', 'Two of us', 'Family with children', 'Group of friends', 'Not sure yet' ) ),
		'ks_budget'     => array( __( 'Approximate budget', 'ks-private-travel' ), 'text', false, 100 ),
		'ks_message'    => array( __( 'Tell me a little more', 'ks-private-travel' ), 'textarea', false, 5000 ),
	);
}

/**
 * The phone and email line offered when the form cannot be used.
 *
 * @return string HTML.
 */
function kspt_enquiry_fallback() {
	$bits = array();
	if ( kspt_opt( 'phone' ) ) {
		$bits[] = '<a href="' . esc_url( kspt_phone_uri(), array( 'tel' ) ) . '">' . esc_html( kspt_opt( 'phone' ) ) . '</a>';
	}
	if ( kspt_opt( 'email' ) ) {
		$bits[] = '<a href="mailto:' . esc_attr( antispambot( kspt_opt( 'email' ) ) ) . '">' . esc_html( antispambot( kspt_opt( 'email' ) ) ) . '</a>';
	}
	/* translators: %s: phone number and/or email address links */
	return $bits ? ' ' . sprintf( __( 'You can also reach me on %s.', 'ks-private-travel' ), implode( ' ' . __( 'or', 'ks-private-travel' ) . ' ', $bits ) ) : '';
}

add_shortcode(
	'ks_enquiry_form',
	function () {
		// phpcs:disable WordPress.Security.NonceVerification -- display only.
		$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';
		if ( 'sent' === $status ) {
			return '<div class="ks-notice" id="enquiry" role="status" tabindex="-1"><strong>' . esc_html__( 'Thank you.', 'ks-private-travel' ) . '</strong> ' . esc_html__( 'Your enquiry is with me and I will be in touch personally, usually within one working day.', 'ks-private-travel' ) . '</div>';
		}
		// Values to put back after a failed submission, so nothing has to be retyped.
		$old = array();
		if ( 'error' === $status && isset( $_GET['ks_t'] ) ) {
			$old = get_transient( 'kspt_old_' . sanitize_key( $_GET['ks_t'] ) );
			$old = is_array( $old ) ? $old : array();
		}
		if ( empty( $old['ks_interest'] ) && isset( $_GET['interest'] ) ) {
			$old['ks_interest'] = sanitize_text_field( wp_unslash( $_GET['interest'] ) );
		}
		// phpcs:enable

		$messages = array(
			'error' => __( 'Please add your name, a valid email address and tick the privacy box, then send again.', 'ks-private-travel' ),
			'busy'  => __( 'Sorry, I could not accept another enquiry from this connection just now.', 'ks-private-travel' ),
		);
		$auto     = array(
			'ks_name'  => 'name',
			'ks_email' => 'email',
			'ks_phone' => 'tel',
		);

		ob_start();
		?>
		<form class="ks-form" id="enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( isset( $messages[ $status ] ) ) : ?>
				<div class="ks-notice ks-field--full" role="alert"><?php echo esc_html( $messages[ $status ] ) . wp_kses_post( kspt_enquiry_fallback() ); ?></div>
			<?php endif; ?>
			<input type="hidden" name="action" value="kspt_enquiry">
			<input type="hidden" name="ks_started" value="<?php echo esc_attr( time() ); ?>">
			<input type="hidden" name="ks_return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'kspt_enquiry', 'ks_nonce', false ); ?>
			<div class="ks-hp" aria-hidden="true"><label for="ks_website">Website</label><input type="text" id="ks_website" name="ks_website" tabindex="-1" autocomplete="off"></div>
			<?php
			foreach ( kspt_enquiry_fields() as $name => $f ) :
				$value = $old[ $name ] ?? '';
				$full  = 'textarea' === $f[1] || 'ks_interest' === $name;
				$attrs = ( $f[2] ? ' required' : '' ) . ( is_int( $f[3] ) ? ' maxlength="' . (int) $f[3] . '"' : '' );
				?>
				<div class="ks-field<?php echo $full ? ' ks-field--full' : ''; ?>">
					<label for="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $f[0] ); ?><?php echo $f[2] ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
					<?php if ( 'textarea' === $f[1] ) : ?>
						<textarea id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- built from ints above. ?> placeholder="<?php esc_attr_e( 'A milestone to celebrate, a hotel you loved, things you would rather avoid…', 'ks-private-travel' ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
					<?php elseif ( 'select' === $f[1] ) : ?>
						<select id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>">
							<option value=""><?php esc_html_e( 'Please choose', 'ks-private-travel' ); ?></option>
							<?php foreach ( $f[3] as $opt ) : ?>
								<option<?php selected( $value, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input type="<?php echo esc_attr( $f[1] ); ?>" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- built from ints above. ?> autocomplete="<?php echo esc_attr( $auto[ $name ] ?? 'off' ); ?>">
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<div class="ks-field ks-field--full">
				<label class="ks-consent"><input type="checkbox" name="ks_consent" value="1" required<?php checked( ! empty( $old['ks_consent'] ) ); ?>> <span><?php echo wp_kses_post( sprintf( /* translators: %s: privacy policy URL */ __( 'I am happy for Katherine to contact me about this enquiry. See the <a href="%s">privacy notice</a>.', 'ks-private-travel' ), esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ) ) ); ?></span></label>
				<label class="ks-consent"><input type="checkbox" name="ks_news" value="1"<?php checked( ! empty( $old['ks_news'] ) ); ?>> <span><?php echo esc_html( kspt_news_label() ); ?></span></label>
			</div>
			<button type="submit"><?php esc_html_e( 'Send my enquiry', 'ks-private-travel' ); ?></button>
		</form>
		<?php
		return ob_get_clean();
	}
);

/**
 * Wording of the newsletter box. It is saved with each sign-up as the record of consent.
 *
 * @return string
 */
function kspt_news_label() {
	return __( 'I would also like Katherine’s newsletter and travel news by email. I can unsubscribe at any time. (Optional)', 'ks-private-travel' );
}

/**
 * A name safe to use inside an email header ("Name <address>").
 *
 * @param string $name Name as typed.
 * @return string
 */
function kspt_header_name( $name ) {
	return trim( preg_replace( '/[\r\n"<>,;:]+/', ' ', $name ) );
}

/**
 * Handle a submission (admin-post.php, logged in or not).
 */
function kspt_handle_enquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked below for logged-in users; see file header.
	$return = isset( $_POST['ks_return'] ) ? esc_url_raw( wp_unslash( $_POST['ks_return'] ) ) : '';
	$return = wp_validate_redirect( $return, home_url( '/contact/' ) );
	$back   = function ( $status, $args = array() ) use ( $return ) {
		$args['enquiry'] = $status;
		wp_safe_redirect( add_query_arg( $args, remove_query_arg( array( 'enquiry', 'ks_t' ), $return ) ) . '#enquiry', 303 );
		exit;
	};

	if ( is_user_logged_in() && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ks_nonce'] ?? '' ) ), 'kspt_enquiry' ) ) {
		$back( 'error' );
	}

	// Bots: honeypot filled, or submitted in under three seconds. Pretend success so they move on.
	$started = isset( $_POST['ks_started'] ) ? absint( wp_unslash( $_POST['ks_started'] ) ) : 0;
	if ( ! empty( $_POST['ks_website'] ) || ( time() - $started ) < 3 ) {
		$back( 'sent' );
	}

	// Collect and validate.
	$data = array();
	foreach ( kspt_enquiry_fields() as $name => $f ) {
		$raw = isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised next line.
		$val = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( 'select' === $f[1] ) {
			$val = in_array( $val, $f[3], true ) ? $val : '';
		} elseif ( 'email' === $f[1] ) {
			$val = sanitize_email( $val );
		} else {
			$val = mb_substr( $val, 0, $f[3] );
		}
		$data[ $name ] = $val;
	}
	$consent = ! empty( $_POST['ks_consent'] );
	$news    = ! empty( $_POST['ks_news'] );
	// phpcs:enable

	if ( '' === $data['ks_name'] || ! is_email( $data['ks_email'] ) || ! $consent ) {
		$token = wp_generate_password( 12, false );
		$data['ks_consent'] = $consent;
		$data['ks_news']    = $news;
		set_transient( 'kspt_old_' . strtolower( $token ), $data, 10 * MINUTE_IN_SECONDS );
		$back( 'error', array( 'ks_t' => strtolower( $token ) ) );
	}

	// Five valid enquiries per hour per connection.
	$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_key = 'kspt_rl_' . md5( $ip );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$back( 'busy' );
	}
	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	$lines = array();
	foreach ( kspt_enquiry_fields() as $name => $f ) {
		if ( '' !== $data[ $name ] ) {
			$lines[] = $f[0] . ': ' . $data[ $name ];
		}
	}
	$lines[] = __( 'Newsletter', 'ks-private-travel' ) . ': ' . ( $news ? __( 'Yes, please add me', 'ks-private-travel' ) : __( 'No', 'ks-private-travel' ) );
	$body    = implode( "\n", $lines );

	// 1. Store first.
	$subject = sprintf(
		/* translators: 1: name, 2: destination */
		__( '%1$s – %2$s', 'ks-private-travel' ),
		$data['ks_name'],
		$data['ks_interest'] ? $data['ks_interest'] : __( 'general enquiry', 'ks-private-travel' )
	);
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'ks_enquiry',
			'post_status'  => 'private',
			'post_title'   => $subject,
			'post_content' => $body,
			'meta_input'   => array(
				'_kspt_email' => $data['ks_email'],
				'_kspt_phone' => $data['ks_phone'],
			) + ( $news ? array( '_kspt_news' => current_time( 'Y-m-d H:i' ) . ' ' . kspt_news_label() ) : array() ),
		)
	);

	// 2. Email Katherine.
	$to      = kspt_opt( 'enquiry_to' ) ? kspt_opt( 'enquiry_to' ) : get_option( 'admin_email' );
	$site    = wp_specialchars_decode( trim( get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ) ), ENT_QUOTES );
	$footer  = "\n\n--\n" . sprintf( /* translators: %s: page URL */ __( 'Sent from %s', 'ks-private-travel' ), $return );
	$footer .= $post_id ? "\n" . sprintf( /* translators: %s: admin URL */ __( 'Saved in wp-admin: %s', 'ks-private-travel' ), admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ) ) : '';
	// Keep WordPress's own From address (on the site's domain, so SPF/DKIM can pass); only the name changes.
	$from_name = function () use ( $site ) {
		return kspt_header_name( $site );
	};
	add_filter( 'wp_mail_from_name', $from_name );
	$mailed = wp_mail(
		$to,
		/* translators: %s: enquiry summary */
		sprintf( __( 'New enquiry: %s', 'ks-private-travel' ), $subject ),
		$body . $footer,
		array( 'Reply-To: ' . kspt_header_name( $data['ks_name'] ) . ' <' . $data['ks_email'] . '>' )
	);
	remove_filter( 'wp_mail_from_name', $from_name );
	if ( $post_id ) {
		update_post_meta( $post_id, '_kspt_mailed', $mailed ? '1' : '0' );
	}

	// 3. Optional acknowledgement to the client.
	if ( kspt_opt( 'autoreply' ) && kspt_opt( 'email' ) ) {
		wp_mail(
			$data['ks_email'],
			__( 'Thank you for your enquiry', 'ks-private-travel' ),
			sprintf(
				/* translators: 1: client's name, 2: phone number */
				__( "Dear %1\$s,\n\nThank you for getting in touch. Your enquiry has reached me and I will reply personally, usually within one working day.\n\nIf anything is urgent, please call me on %2\$s.\n\nWith best wishes,\nKatherine Scott", 'ks-private-travel' ),
				$data['ks_name'],
				kspt_opt( 'phone' )
			),
			array( 'From: Katherine Scott <' . kspt_opt( 'email' ) . '>' )
		);
	}

	$back( 'sent' );
}
add_action( 'admin_post_nopriv_kspt_enquiry', 'kspt_handle_enquiry' );
add_action( 'admin_post_kspt_enquiry', 'kspt_handle_enquiry' );

/**
 * Enquiries list: show who, how to reach them and whether the email went out.
 */
add_filter(
	'manage_ks_enquiry_posts_columns',
	function ( $cols ) {
		return array_slice( $cols, 0, 2, true ) + array(
			'kspt_email'  => __( 'Email', 'ks-private-travel' ),
			'kspt_phone'  => __( 'Telephone', 'ks-private-travel' ),
			'kspt_mailed' => __( 'Emailed', 'ks-private-travel' ),
			'kspt_news'   => __( 'Newsletter', 'ks-private-travel' ),
			'kspt_delete' => __( 'Deleted after', 'ks-private-travel' ),
		) + $cols;
	}
);
add_action(
	'manage_ks_enquiry_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'kspt_email' === $col ) {
			$email = get_post_meta( $post_id, '_kspt_email', true );
			echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '';
		} elseif ( 'kspt_phone' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_kspt_phone', true ) );
		} elseif ( 'kspt_news' === $col ) {
			echo get_post_meta( $post_id, '_kspt_news', true ) ? esc_html__( 'Yes', 'ks-private-travel' ) : '–';
		} elseif ( 'kspt_delete' === $col ) {
			echo esc_html( wp_date( 'j M Y', kspt_enquiry_expires( $post_id ) ) );
		} elseif ( 'kspt_mailed' === $col ) {
			$mailed = get_post_meta( $post_id, '_kspt_mailed', true );
			echo '0' === $mailed ? '<strong style="color:#b32d2e">' . esc_html__( 'Failed: reply from here', 'ks-private-travel' ) . '</strong>' : esc_html( '1' === $mailed ? __( 'Yes', 'ks-private-travel' ) : '–' );
		}
	},
	10,
	2
);

/**
 * Tools → Export / Erase Personal Data: include stored enquiries (UK GDPR).
 *
 * @param string $email Data subject's email.
 * @return WP_Post[]
 */
function kspt_enquiries_for( $email ) {
	return get_posts(
		array(
			'post_type'   => 'ks_enquiry',
			'post_status' => 'any',
			'numberposts' => 100,
			'meta_key'    => '_kspt_email', // phpcs:ignore WordPress.DB.SlowDBQuery -- admin-only, rare.
			'meta_value'  => $email, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}
add_filter(
	'wp_privacy_personal_data_exporters',
	function ( $exporters ) {
		$exporters['ks-enquiries'] = array(
			'exporter_friendly_name' => __( 'Travel enquiries', 'ks-private-travel' ),
			'callback'               => function ( $email ) {
				$items = array();
				foreach ( kspt_enquiries_for( $email ) as $p ) {
					$items[] = array(
						'group_id'    => 'ks-enquiries',
						'group_label' => __( 'Travel enquiries', 'ks-private-travel' ),
						'item_id'     => 'ks-enquiry-' . $p->ID,
						'data'        => array(
							array(
								'name'  => get_the_date( '', $p ),
								'value' => nl2br( esc_html( $p->post_content ) ),
							),
						),
					);
				}
				return array(
					'data' => $items,
					'done' => true,
				);
			},
		);
		return $exporters;
	}
);
add_filter(
	'wp_privacy_personal_data_erasers',
	function ( $erasers ) {
		$erasers['ks-enquiries'] = array(
			'eraser_friendly_name' => __( 'Travel enquiries', 'ks-private-travel' ),
			'callback'             => function ( $email ) {
				$posts = kspt_enquiries_for( $email );
				foreach ( $posts as $p ) {
					wp_delete_post( $p->ID, true );
				}
				return array(
					'items_removed'  => count( $posts ) > 0,
					'items_retained' => false,
					'messages'       => array(),
					'done'           => true,
				);
			},
		);
		return $erasers;
	}
);
