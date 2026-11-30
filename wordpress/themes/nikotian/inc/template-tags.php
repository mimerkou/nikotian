<?php
/**
 * Small helpers for the templates.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site sections: key = path (English slug, as in the demo), with the Greek and English labels.
 */
function nk_sections(): array {
	return array(
		'about'           => array( 'Ο Οίκος', 'The House' ),
		'services'        => array( 'Υπηρεσίες', 'Services' ),
		'new-pianos'      => array( 'Καινούργια', 'New' ),
		'used-pianos'     => array( 'Μεταχειρισμένα', 'Pre-owned' ),
		'electric-pianos' => array( 'Ηλεκτρικά', 'Electric' ),
		'guitars'         => array( 'Κιθάρες', 'Guitars' ),
		'contact'         => array( 'Επικοινωνία', 'Contact' ),
		'privacy'         => array( 'Πολιτική απορρήτου', 'Privacy policy' ),
	);
}

/**
 * Label of a section in the current language.
 */
function nk_label( string $key ): string {
	$s = nk_sections()[ $key ] ?? array( $key, $key );
	return nk_t( $s[0], $s[1] );
}

/**
 * The section the current page belongs to ('' on the home page).
 */
function nk_current_section(): string {
	$p = nk_request_path();
	if ( 'en' === $p || 0 === strpos( $p, 'en/' ) ) {
		$p = ltrim( substr( $p, 2 ), '/' );
	}
	$first = explode( '/', $p )[0];
	// Instrument pages belong to their collection (set by the templates in stage 2).
	return (string) apply_filters( 'nk_current_section', $first );
}

/**
 * aria-current="page" for the link of the current section.
 */
function nk_current( string $key ): string {
	return nk_current_section() === $key ? ' aria-current="page"' : '';
}

/**
 * Header style: the home page starts transparent over the hero (no modifier); every other page
 * uses the light bar (.site-header--light), as in the demo.
 */
function nk_header_class(): string {
	$class = 'site-header';
	if ( ! apply_filters( 'nk_header_transparent', false ) ) {
		$class .= ' site-header--light';
	}
	return $class;
}

/**
 * Theme asset URL (logo, images that are part of the design).
 */
function nk_asset( string $relative ): string {
	return NK_URI . '/assets/' . ltrim( $relative, '/' );
}
