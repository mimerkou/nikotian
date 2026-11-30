<?php
/**
 * Contact form of the demo (contact page), working:
 *  - posts to admin-post.php (no JavaScript needed); the demo's js/contact.js still prefills the message from
 *    «Ρωτήστε για το μοντέλο» (?interest=…&item=…);
 *  - anti-spam without cookies or third parties: hidden honeypot field, minimum time on the page,
 *    at most 5 messages per hour from the same address;
 *  - the message goes to the form recipient of nk_business() (knikotian@gmail.com), Reply-To the visitor;
 *  - nothing is stored in WordPress;
 *  - sending through the SMTP account set in wp-config.php (NK_SMTP_HOST, NK_SMTP_PORT, NK_SMTP_USER,
 *    NK_SMTP_PASS), e.g. website@nikotian.gr; without them, WordPress' default mail.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Tokens of the form template (sections/contact.json) ---------- */

add_filter( 'nk_form_token', static function ( string $out, string $token, string $lang ): string {
	switch ( $token ) {
		case 'action':
			return esc_url( admin_url( 'admin-post.php' ) );
		case 'hidden':
			return sprintf(
				'<input type="hidden" name="action" value="nk_contact"><input type="hidden" name="nk_lang" value="%s"><input type="hidden" name="nk_ts" value="%d">'
				. '<div class="visually-hidden" aria-hidden="true"><label for="cf-website">Website</label><input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>',
				esc_attr( $lang ),
				time()
			);
		case 'status':
			$state = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( '1' === $state || '0' === $state ) {
				return nk_contact_status_html( '1' === $state, $lang );
			}
			return '';
	}
	return $out;
}, 10, 3 );

/** The message after sending, in a language. */
function nk_contact_message( bool $ok, string $lang ): string {
	if ( $ok ) {
		return 'en' === $lang
			? 'Thank you. Your message has been sent and we will reply soon.'
			: 'Ευχαριστούμε. Το μήνυμά σας στάλθηκε και θα σας απαντήσουμε σύντομα.';
	}
	$phone = nk_phone( 'landline-1' );
	return 'en' === $lang
		? 'Your message could not be sent. Please try again, or call us on ' . ( $phone['display'] ?? '' ) . '.'
		: 'Το μήνυμα δεν στάλθηκε. Δοκιμάστε ξανά ή καλέστε μας στο ' . ( $phone['display'] ?? '' ) . '.';
}

/** The message as the status line under the send button (same markup for the page and the script). */
function nk_contact_status_html( bool $ok, string $lang ): string {
	return sprintf(
		'<p class="t-body cf__status cf__status--%s" id="cf-status" role="%s" tabindex="-1">%s</p>',
		$ok ? 'ok' : 'error',
		$ok ? 'status' : 'alert',
		esc_html( nk_contact_message( $ok, $lang ) )
	);
}

/* ---------- Sending ---------- */

function nk_contact_handle(): void {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public form without a session (cached pages); see the anti-spam checks
	$lang  = ( isset( $_POST['nk_lang'] ) && 'en' === $_POST['nk_lang'] ) ? 'en' : 'el';
	$back  = nk_url( 'contact', $lang );
	$field = static fn( string $k, int $max ): string => isset( $_POST[ $k ] ) ? mb_substr( trim( sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) ), 0, $max ) : '';

	$name    = $field( 'name', 120 );
	$email   = sanitize_email( $field( 'email', 160 ) );
	$phone   = $field( 'phone', 30 );
	$message = $field( 'message', 4000 );
	$product = sanitize_title( $field( 'product', 120 ) );
	$honey   = $field( 'website', 200 );
	$ts      = isset( $_POST['nk_ts'] ) ? (int) $_POST['nk_ts'] : 0;
	// phpcs:enable

	$ajax = ! empty( $_POST['nk_ajax'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$done = static function ( bool $ok ) use ( $back, $ajax, $lang ): void {
		if ( $ajax ) {
			// Sent from the page by js/contact-send.js: the page stays where it is.
			wp_send_json(
				array(
					'ok'      => $ok,
					'message' => nk_contact_message( $ok, $lang ),
				)
			);
		}
		// Without JavaScript: back to the page, at the message under the button.
		wp_safe_redirect( add_query_arg( 'sent', $ok ? '1' : '0', $back ) . '#cf-status', 303 );
		exit;
	};

	// Bots: honeypot filled, or the form sent within 3 seconds of loading (or a timestamp from the future).
	if ( '' !== $honey || ! $ts || time() - $ts < 3 || $ts > time() + 60 ) {
		$done( true ); // say nothing to the bot
	}
	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$done( false );
	}

	// At most 5 messages per hour from the same address.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$limit = 'nk_cf_' . md5( $ip . wp_salt( 'nonce' ) );
	$count = (int) get_transient( $limit );
	if ( $count >= 5 ) {
		$done( false );
	}
	set_transient( $limit, $count + 1, HOUR_IN_SECONDS );

	$item_url = '';
	if ( $product ) {
		$p = get_page_by_path( $product, OBJECT, 'instrument' );
		if ( $p ) {
			$item_url = nk_instrument_url( $p, 'el' );
		}
	}

	$lines = array(
		'Νέο μήνυμα από τη φόρμα επικοινωνίας του site.',
		'',
		'Ονοματεπώνυμο: ' . $name,
		'Email: ' . $email,
		'Τηλέφωνο: ' . ( '' !== $phone ? $phone : '—' ),
		'Γλώσσα σελίδας: ' . ( 'en' === $lang ? 'Αγγλικά' : 'Ελληνικά' ),
	);
	if ( $item_url ) {
		$lines[] = 'Όργανο: ' . $item_url;
	}
	$lines[] = '';
	$lines[] = 'Μήνυμα:';
	$lines[] = $message;

	$to      = nk_business()['form_recipient'];
	$subject = 'Μήνυμα από το site — ' . $name;
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '"' ), '', $name ) . ' <' . $email . '>' );
	$ok      = wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
	$done( (bool) $ok );
}
add_action( 'admin_post_nopriv_nk_contact', 'nk_contact_handle' );
add_action( 'admin_post_nk_contact', 'nk_contact_handle' );

/* ---------- SMTP (wp-config.php) ---------- */

add_action( 'phpmailer_init', static function ( $mailer ): void {
	if ( ! defined( 'NK_SMTP_HOST' ) || ! defined( 'NK_SMTP_USER' ) || ! defined( 'NK_SMTP_PASS' ) ) {
		return;
	}
	$mailer->isSMTP();
	$mailer->Host       = NK_SMTP_HOST;
	$mailer->Port       = defined( 'NK_SMTP_PORT' ) ? (int) NK_SMTP_PORT : 465;
	$mailer->SMTPSecure = 587 === $mailer->Port ? 'tls' : 'ssl';
	$mailer->SMTPAuth   = true;
	$mailer->Username   = NK_SMTP_USER;
	$mailer->Password   = NK_SMTP_PASS;
	$mailer->CharSet    = 'UTF-8';
	$mailer->setFrom( NK_SMTP_USER, 'Ιστοσελίδα Νικοτιάν', false );
} );

/* Message status: styled like the form, in the demo's colours. */
add_action( 'wp_head', static function (): void {
	if ( ! is_page( 'contact' ) ) {
		return;
	}
	echo '<style>.cf__status{margin-top:var(--s-4, 1.25rem);padding:.9rem 1.1rem;border-left:2px solid var(--red);background:var(--ivory);max-width:none}.cf__status--ok{border-left-color:var(--graphite)}.cf__status:focus{outline:none}</style>' . "\n";
}, 20 );

/* Sending without leaving the page (js/contact-send.js); without JavaScript the form posts normally. */
add_action( 'wp_enqueue_scripts', static function (): void {
	if ( ! is_page( 'contact' ) ) {
		return;
	}
	wp_enqueue_script(
		'nk-contact-send',
		NK_URI . '/js/contact-send.js',
		array( 'nk-main' ),
		nk_asset_version( 'js/contact-send.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
} );
