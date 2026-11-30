<?php
/**
 * Business details: one source for header, footer, contact page and structured data
 * (the demo's data/contact.json).
 *
 * Stage 1: the approved demo values, in code. Stage 3 adds an options page («Στοιχεία επιχείρησης»)
 * so Robert can edit them; nk_business() will then read the saved values and fall back to these.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Business details (filterable).
 *
 * @return array{
 *   name: array{el:string,en:string},
 *   address: array{el:string,en:string},
 *   directions: string,
 *   phones: array<int, array{key:string, display:string, tel:string, label_el:string, label_en:string, group:string}>,
 *   emails: string[],
 *   social: array<string,string>,
 *   form_recipient: string
 * }
 */
function nk_business(): array {
	$data = array(
		'name'           => array(
			'el' => 'Μουσικός Οίκος Νικοτιάν',
			'en' => 'Nikotian Music House',
		),
		'address'        => array(
			'el' => 'Σόλωνος 105, 106 78 Αθήνα',
			'en' => '105 Solonos Street, 106 78 Athens',
		),
		'directions'     => 'https://www.google.com/maps/dir/?api=1&destination=Nikotian%2C%20%CE%A3%CF%8C%CE%BB%CF%89%CE%BD%CE%BF%CF%82%20105%2C%20%CE%91%CE%B8%CE%AE%CE%BD%CE%B1',
		'phones'         => array(
			array(
				'key'      => 'landline-1',
				'group'    => 'landline',
				'label_el' => '',
				'label_en' => '',
				'display'  => '210 380 8836',
				'tel'      => '+302103808836',
			),
			array(
				'key'      => 'landline-2',
				'group'    => 'landline',
				'label_el' => '',
				'label_en' => '',
				'display'  => '210 383 9623',
				'tel'      => '+302103839623',
			),
			array(
				'key'      => 'mobile-karolos',
				'group'    => 'mobile',
				'label_el' => 'Κάρολος Νικοτιάν',
				'label_en' => 'Karolos Nikotian',
				'display'  => '697 203 4883',
				'tel'      => '+306972034883',
			),
			array(
				'key'      => 'mobile-rober',
				'group'    => 'mobile',
				'label_el' => 'Ρομπέρ Καραμπετιάν',
				'label_en' => 'Robert Karabetian',
				'display'  => '694 887 3390',
				'tel'      => '+306948873390',
			),
		),
		'emails'         => array( 'knikotian@gmail.com', 'info@nikotian.gr' ),
		'social'         => array(
			'facebook'  => 'https://www.facebook.com/PianaNikotian',
			'instagram' => 'https://www.instagram.com/nikotian_pianos/',
		),
		// Decision 30/11: contact-form messages go to this address only.
		'form_recipient' => 'knikotian@gmail.com',
	);
	return apply_filters( 'nk_business', $data );
}

/**
 * A phone by key ('landline-1', 'mobile-karolos', …).
 */
function nk_phone( string $key ): ?array {
	foreach ( nk_business()['phones'] as $phone ) {
		if ( $phone['key'] === $key ) {
			return $phone;
		}
	}
	return null;
}

/**
 * <a href="tel:…">display</a> for a phone key.
 */
function nk_phone_link( string $key ): string {
	$p = nk_phone( $key );
	return $p ? sprintf( '<a href="%s">%s</a>', esc_url( 'tel:' . $p['tel'] ), esc_html( $p['display'] ) ) : '';
}
