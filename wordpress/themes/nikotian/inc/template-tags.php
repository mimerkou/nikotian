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
	if ( nk_current_section() !== $key ) {
		return '';
	}
	// On an instrument page the collection is the current section, not the current page (as in the demo).
	return is_singular( 'instrument' ) ? ' aria-current="true"' : ' aria-current="page"';
}

/**
 * «Πιάνα» (button of the submenu): aria-current="true" inside the piano collections, as in the demo.
 */
function nk_current_parent(): string {
	return in_array( nk_current_section(), array( 'new-pianos', 'used-pianos', 'electric-pianos' ), true ) ? ' aria-current="true"' : '';
}

/**
 * Print markup in <head> before the stylesheets of the page (the demo's <link rel="preload"> of a hero image).
 * The callback receives the URL of the theme's assets/ folder.
 */
function nk_preload( callable $print ): void {
	add_action( 'wp_head', static function () use ( $print ): void {
		$print( esc_url( NK_URI . '/assets/' ) );
	}, 6 );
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
