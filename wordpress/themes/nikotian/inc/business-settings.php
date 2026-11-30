<?php
/**
 * «Στοιχεία επιχείρησης» (menu of the dashboard, for Robert too): address, phones, emails, social links and the recipient of the contact
 * form, for the header, the footer, the instrument pages, the structured data and the form.
 * Saved in the option nk_business; empty fields keep the values of inc/business.php.
 * The contact page and the other Elementor sections keep their own texts (edited in Elementor).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/** Greek phone as typed («210 380 8836») → tel: value (+302103808836). */
function nk_tel( string $display ): string {
	$d = preg_replace( '/\D+/', '', $display );
	if ( '' === $d ) {
		return '';
	}
	if ( 0 === strpos( $d, '00' ) ) {
		return '+' . substr( $d, 2 );
	}
	return 10 === strlen( $d ) ? '+30' . $d : '+' . $d;
}

add_filter( 'nk_business', static function ( array $b ): array {
	$o = get_option( 'nk_business' );
	if ( ! is_array( $o ) ) {
		return $b;
	}
	foreach ( array( 'el', 'en' ) as $l ) {
		if ( ! empty( $o[ 'address_' . $l ] ) ) {
			$b['address'][ $l ] = $o[ 'address_' . $l ];
		}
	}
	if ( ! empty( $o['directions'] ) ) {
		$b['directions'] = $o['directions'];
	}
	foreach ( $b['phones'] as &$p ) {
		$k = $p['key'];
		if ( ! empty( $o[ 'phone_' . $k ] ) ) {
			$p['display'] = $o[ 'phone_' . $k ];
			$p['tel']     = nk_tel( $o[ 'phone_' . $k ] );
		}
		foreach ( array( 'el', 'en' ) as $l ) {
			if ( ! empty( $o[ 'label_' . $k . '_' . $l ] ) ) {
				$p[ 'label_' . $l ] = $o[ 'label_' . $k . '_' . $l ];
			}
		}
	}
	unset( $p );
	if ( ! empty( $o['emails'] ) ) {
		$b['emails'] = array_values( array_filter( array_map( 'sanitize_email', preg_split( '/[\s,]+/', $o['emails'] ) ) ) );
	}
	foreach ( array( 'facebook', 'instagram' ) as $s ) {
		if ( isset( $o[ $s ] ) && '' !== $o[ $s ] ) {
			$b['social'][ $s ] = $o[ $s ];
		}
	}
	if ( ! empty( $o['form_recipient'] ) && is_email( $o['form_recipient'] ) ) {
		$b['form_recipient'] = $o['form_recipient'];
	}
	return $b;
}, 5 );

/** Fields of the page: key => [label, type, help]. */
function nk_business_fields(): array {
	$f = array(
		'address_el'     => array( 'Διεύθυνση (ΕΛ)', 'text', 'π.χ. Σόλωνος 105, 106 78 Αθήνα' ),
		'address_en'     => array( 'Διεύθυνση (EN)', 'text', 'e.g. 105 Solonos Street, 106 78 Athens' ),
		'directions'     => array( 'Σύνδεσμος οδηγιών (Google Maps)', 'url', '' ),
	);
	$names = array(
		'landline-1'     => 'Σταθερό τηλέφωνο 1',
		'landline-2'     => 'Σταθερό τηλέφωνο 2',
		'mobile-karolos' => 'Κινητό 1',
		'mobile-rober'   => 'Κινητό 2',
	);
	foreach ( $names as $k => $label ) {
		$f[ 'phone_' . $k ] = array( $label, 'text', 'Όπως θα εμφανίζεται, π.χ. 210 380 8836.' );
		if ( 0 === strpos( $k, 'mobile' ) ) {
			$f[ 'label_' . $k . '_el' ] = array( $label . ': όνομα (ΕΛ)', 'text', '' );
			$f[ 'label_' . $k . '_en' ] = array( $label . ': όνομα (EN)', 'text', '' );
		}
	}
	$f['emails']         = array( 'Email (ένα σε κάθε γραμμή, με τη σειρά εμφάνισης)', 'textarea', '' );
	$f['facebook']       = array( 'Facebook', 'url', '' );
	$f['instagram']      = array( 'Instagram', 'url', '' );
	$f['form_recipient'] = array( 'Παραλήπτης της φόρμας επικοινωνίας', 'email', 'Εκεί πηγαίνουν τα μηνύματα της φόρμας.' );
	return $f;
}

add_action( 'admin_menu', static function (): void {
	add_menu_page( 'Στοιχεία επιχείρησης', 'Στοιχεία επιχείρησης', 'edit_pages', 'nk-business', 'nk_business_page', 'dashicons-store', 26 );
} );

// Editors (Robert) may save this page.
add_filter( 'option_page_capability_nk_business', static fn() => 'edit_pages' );

add_action( 'admin_init', static function (): void {
	register_setting(
		'nk_business',
		'nk_business',
		array(
			'type'              => 'array',
			'sanitize_callback' => static function ( $in ): array {
				$out = array();
				foreach ( nk_business_fields() as $k => list( , $type ) ) {
					$v = isset( $in[ $k ] ) ? (string) $in[ $k ] : '';
					switch ( $type ) {
						case 'url':
							$out[ $k ] = esc_url_raw( trim( $v ) );
							break;
						case 'email':
							$out[ $k ] = sanitize_email( $v );
							break;
						case 'textarea':
							$out[ $k ] = sanitize_textarea_field( $v );
							break;
						default:
							$out[ $k ] = sanitize_text_field( $v );
					}
				}
				return $out;
			},
		)
	);
} );

function nk_business_page(): void {
	// Current values (saved, or the theme's) so the form is never empty.
	$b   = nk_business();
	$cur = array(
		'address_el'     => $b['address']['el'],
		'address_en'     => $b['address']['en'],
		'directions'     => $b['directions'],
		'emails'         => implode( "\n", $b['emails'] ),
		'facebook'       => $b['social']['facebook'] ?? '',
		'instagram'      => $b['social']['instagram'] ?? '',
		'form_recipient' => $b['form_recipient'],
	);
	foreach ( $b['phones'] as $p ) {
		$cur[ 'phone_' . $p['key'] ]         = $p['display'];
		$cur[ 'label_' . $p['key'] . '_el' ] = $p['label_el'];
		$cur[ 'label_' . $p['key'] . '_en' ] = $p['label_en'];
	}
	?>
	<div class="wrap">
		<h1>Στοιχεία επιχείρησης</h1>
		<p>Εμφανίζονται στην κεφαλίδα και στο υποσέλιδο κάθε σελίδας, στις σελίδες των οργάνων και στα στοιχεία για τη Google. Τα κείμενα της σελίδας «Επικοινωνία» και των άλλων ενοτήτων αλλάζουν στο Elementor.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'nk_business' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( nk_business_fields() as $k => list( $label, $type, $help ) ) : ?>
					<tr>
						<th scope="row"><label for="nk-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<?php if ( 'textarea' === $type ) : ?>
								<textarea id="nk-<?php echo esc_attr( $k ); ?>" name="nk_business[<?php echo esc_attr( $k ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( $cur[ $k ] ?? '' ); ?></textarea>
							<?php else : ?>
								<input id="nk-<?php echo esc_attr( $k ); ?>" name="nk_business[<?php echo esc_attr( $k ); ?>]" type="<?php echo esc_attr( $type ); ?>" value="<?php echo esc_attr( $cur[ $k ] ?? '' ); ?>" class="regular-text">
							<?php endif; ?>
							<?php if ( $help ) : ?>
								<p class="description"><?php echo esc_html( $help ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Αποθήκευση' ); ?>
		</form>
	</div>
	<?php
}
