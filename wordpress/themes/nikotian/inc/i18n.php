<?php
/**
 * Languages: Greek at the root, English under /en/ (same slugs, as in the demo).
 *
 * One WordPress record per page / instrument; the English text lives in English fields of the same record
 * (added stage by stage). No translation plugin.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Path of the current request relative to the site root, without slashes at either end ('' = home).
 */
function nk_request_path(): string {
	static $path = null;
	if ( null !== $path ) {
		return $path;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$uri  = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $base && 0 === strpos( $uri, $base ) ) {
		$uri = substr( $uri, strlen( $base ) );
	}
	$path = trim( rawurldecode( $uri ), '/' );
	return $path;
}

/**
 * Current language: 'en' under /en/, otherwise 'el'. Works before the main query (from the URL).
 */
function nk_lang(): string {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return 'el';
	}
	$p = nk_request_path();
	return ( 'en' === $p || 0 === strpos( $p, 'en/' ) ) ? 'en' : 'el';
}

function nk_is_en(): bool {
	return 'en' === nk_lang();
}

/**
 * Pick the Greek or English string.
 */
function nk_t( string $el, string $en ): string {
	return nk_is_en() ? $en : $el;
}

/**
 * URL of a site path in a language. '' = home. Paths are the English slugs of the demo (about, new-pianos, …).
 */
function nk_url( string $path = '', ?string $lang = null ): string {
	$lang = $lang ?? nk_lang();
	$path = trim( $path, '/' );
	$full = ( 'en' === $lang ) ? ltrim( 'en/' . $path, '/' ) : $path;
	return home_url( '' === $full ? '/' : user_trailingslashit( '/' . $full ) );
}

/**
 * The same page in the other language (the language switch and hreflang).
 */
function nk_alternate_url( string $lang ): string {
	$p = nk_request_path();
	if ( 'en' === $p || 0 === strpos( $p, 'en/' ) ) {
		$p = ltrim( substr( $p, 2 ), '/' );
	}
	if ( is_404() ) {
		$p = '';
	}
	return (string) apply_filters( 'nk_alternate_url', nk_url( $p, $lang ), $lang );
}

/* ---------- Routing for /en/ ---------- */

add_filter( 'query_vars', static function ( array $vars ): array {
	$vars[] = 'nk_lang';
	return $vars;
} );

/**
 * /en/ and /en/<page>/ point to the same WordPress pages as the Greek URLs.
 * More specific rules (instruments) are added in later stages, before these.
 */
function nk_add_rewrite_rules(): void {
	add_rewrite_rule( '^en/?$', 'index.php?nk_lang=en', 'top' );
	add_rewrite_rule( '^en/(.+?)/?$', 'index.php?pagename=$matches[1]&nk_lang=en', 'top' );
}
add_action( 'init', 'nk_add_rewrite_rules' );

/**
 * /en/ alone = the static front page in English.
 */
add_filter( 'request', static function ( array $vars ): array {
	if ( isset( $vars['nk_lang'] ) && 1 === count( $vars ) && 'page' === get_option( 'show_on_front' ) ) {
		$vars['page_id'] = (int) get_option( 'page_on_front' );
	}
	return $vars;
} );

/**
 * Keep English URLs as they are (WordPress would otherwise redirect /en/about/ to /about/).
 */
add_filter( 'redirect_canonical', static function ( $redirect ) {
	return nk_is_en() ? false : $redirect;
} );

/**
 * English locale on English pages (dates, WordPress core strings).
 */
add_filter( 'locale', static function ( string $locale ): string {
	if ( is_admin() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $locale;
	}
	return nk_is_en() ? 'en_GB' : 'el';
} );

/**
 * Links WordPress builds itself (e.g. get_permalink of a page) on English pages get the /en/ prefix.
 */
add_filter( 'page_link', static function ( string $link ): string {
	if ( ! nk_is_en() || is_admin() ) {
		return $link;
	}
	$home = untrailingslashit( home_url() );
	if ( 0 === strpos( $link, $home . '/' ) && 0 !== strpos( $link, $home . '/en/' ) ) {
		$rest = substr( $link, strlen( $home ) );
		return '/' === $rest ? nk_url( '', 'en' ) : $home . '/en' . $rest;
	}
	return $link;
} );

/**
 * Title of a page in the current language (English title stored in the meta field nk_title_en).
 */
function nk_page_title( $post = null ): string {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( nk_is_en() ) {
		$en = (string) get_post_meta( $post->ID, 'nk_title_en', true );
		if ( '' !== $en ) {
			return $en;
		}
	}
	return get_the_title( $post );
}

/* ---------- <title>, <html lang>, hreflang ---------- */

add_filter( 'document_title_separator', static fn() => '|' );

add_filter( 'document_title_parts', static function ( array $parts ): array {
	$site = nk_t( 'Μουσικός Οίκος Νικοτιάν', 'Nikotian Music House' );
	if ( is_front_page() ) {
		return array( 'title' => $site . ' — ' . nk_t( 'Πιάνα στην Αθήνα από το 1929', 'Pianos in Athens since 1929' ) );
	}
	if ( is_singular() ) {
		$parts['title'] = nk_page_title();
	}
	if ( is_404() ) {
		$parts['title'] = nk_t( 'Η σελίδα δεν βρέθηκε', 'Page not found' );
	}
	unset( $parts['tagline'] );
	$parts['site'] = $site;
	return $parts;
} );

add_action( 'wp_head', static function (): void {
	if ( is_404() || ! apply_filters( 'nk_hreflang', true ) ) {
		return;
	}
	$el = nk_alternate_url( 'el' );
	$en = nk_alternate_url( 'en' );
	printf( '<link rel="alternate" hreflang="el" href="%s">' . "\n", esc_url( $el ) );
	printf( '<link rel="alternate" hreflang="en" href="%s">' . "\n", esc_url( $en ) );
	printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( $el ) );
}, 5 );
