<?php
/**
 * SEO in the theme (no SEO plugin: the /en/ routing is the theme's own, so the theme also writes the tags):
 *  - <title>, meta description, Open Graph and Twitter tags of the demo per page and language
 *    (sections/seo.json, taken from the demo's <head>); instrument pages from the instrument itself;
 *  - robots: noindex where the demo has it (privacy policy draft, 404);
 *  - JSON-LD: MusicStore on the home page, BreadcrumbList on collections and instruments;
 *  - /sitemap.xml with every page and instrument in Greek and English (hreflang alternates);
 *    WordPress' own wp-sitemap.xml is off. robots.txt points to it.
 * Canonical and hreflang: inc/i18n.php and WordPress core (rel_canonical).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

function nk_seo_data(): array {
	static $data = null;
	if ( null === $data ) {
		$file = NK_DIR . '/sections/seo.json';
		$data = file_exists( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}
	return $data;
}

/** SEO key of the current request (home, about, new-pianos, …, instrument, 404) or ''. */
function nk_seo_key(): string {
	if ( is_404() ) {
		return '404';
	}
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular( 'instrument' ) ) {
		return 'instrument';
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return isset( nk_seo_data()[ $slug ] ) ? $slug : '';
	}
	return '';
}

/** Tags of the current page in the current language. */
function nk_seo_current(): array {
	static $cur = null;
	if ( null !== $cur ) {
		return $cur;
	}
	$key = nk_seo_key();
	$cur = nk_seo_data()[ $key ][ nk_lang() ] ?? array();
	if ( 'instrument' === $key && ! is_404() ) {
		$post = get_queried_object();
		$rec  = nk_instrument_record( $post, nk_lang(), true );
		$c    = nk_instrument_collection( $post->ID );
		if ( $rec && $c ) {
			$site                = nk_t( 'Μουσικός Οίκος Νικοτιάν', 'Nikotian Music House' );
			$cur['title']        = $rec['name'] . ' — ' . nk_collections()[ $c ]['label'][ nk_is_en() ? 1 : 0 ] . ' | ' . $site;
			$cur['og_title']     = $rec['name'];
			$text                = trim( implode( ' ', $rec['lead'] ? $rec['lead'] : $rec['summary'] ) );
			$cur['description']  = '' !== $text ? $text : $rec['name'] . ' — ' . nk_collections()[ $c ]['label'][ nk_is_en() ? 1 : 0 ] . ', ' . $site . '.';
			$cur['og_image_url'] = $rec['gallery'][0]['src'] ?? '';
			$cur['og_image_w']   = $rec['gallery'][0]['width'] ?? 0;
			$cur['og_image_h']   = $rec['gallery'][0]['height'] ?? 0;
			$cur['og_image_alt'] = $rec['gallery'][0]['alt'] ?? $rec['name'];
			$cur['og_type']      = 'product';
		}
	}
	return $cur;
}

function nk_seo_trim( string $d, int $max = 158 ): string {
	$d = trim( preg_replace( '/\s+/u', ' ', $d ) );
	return mb_strlen( $d ) > $max ? preg_replace( '/\s+\S*$/u', '', mb_substr( $d, 0, $max - 3 ) ) . '…' : $d;
}

// <title> exactly as in the demo.
add_filter( 'pre_get_document_title', static function ( string $title ): string {
	$t = nk_seo_current()['title'] ?? '';
	return '' !== $t ? $t : $title;
}, 20 );

// The instrument template printed its own description in stage 2; the SEO block replaces it.
add_action( 'wp_head', static function (): void {
	$cur = nk_seo_current();
	if ( ! $cur ) {
		return;
	}
	$out  = array();
	$desc = (string) ( $cur['description'] ?? '' );
	if ( 'instrument' === nk_seo_key() ) {
		$desc = nk_seo_trim( $desc ); // the demo's page descriptions are kept as written
	}
	if ( '' !== $desc ) {
		$out[] = sprintf( '<meta name="description" content="%s">', esc_attr( $desc ) );
	}
	if ( ! empty( $cur['robots'] ) ) {
		$out[] = sprintf( '<meta name="robots" content="%s">', esc_attr( $cur['robots'] ) );
	}
	$url   = is_404() ? '' : nk_alternate_url( nk_lang() );
	$image = ! empty( $cur['og_image_url'] ) ? $cur['og_image_url'] : ( ! empty( $cur['og_image'] ) ? NK_URI . '/' . $cur['og_image'] : '' );
	$out[] = '<meta property="og:type" content="' . esc_attr( $cur['og_type'] ?? 'website' ) . '">';
	$out[] = '<meta property="og:site_name" content="' . esc_attr( nk_t( 'Μουσικός Οίκος Νικοτιάν', 'Nikotian Music House' ) ) . '">';
	$out[] = '<meta property="og:locale" content="' . ( nk_is_en() ? 'en_GB' : 'el_GR' ) . '">';
	$out[] = '<meta property="og:locale:alternate" content="' . ( nk_is_en() ? 'el_GR' : 'en_GB' ) . '">';
	$out[] = '<meta property="og:title" content="' . esc_attr( $cur['og_title'] ?? ( $cur['title'] ?? '' ) ) . '">';
	if ( '' !== $desc ) {
		$out[] = '<meta property="og:description" content="' . esc_attr( $desc ) . '">';
	}
	if ( $url ) {
		$out[] = '<meta property="og:url" content="' . esc_url( $url ) . '">';
	}
	if ( $image ) {
		$out[] = '<meta property="og:image" content="' . esc_url( $image ) . '">';
		if ( empty( $cur['og_image_url'] ) ) {
			$out[] = '<meta property="og:image:type" content="image/jpeg">';
			$out[] = '<meta property="og:image:width" content="1200">';
			$out[] = '<meta property="og:image:height" content="630">';
		} elseif ( ! empty( $cur['og_image_w'] ) ) {
			$out[] = '<meta property="og:image:width" content="' . (int) $cur['og_image_w'] . '">';
			$out[] = '<meta property="og:image:height" content="' . (int) $cur['og_image_h'] . '">';
		}
		if ( ! empty( $cur['og_image_alt'] ) ) {
			$out[] = '<meta property="og:image:alt" content="' . esc_attr( $cur['og_image_alt'] ) . '">';
		}
	}
	$out[] = '<meta name="twitter:card" content="summary_large_image">';
	echo implode( "\n", $out ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 2 );

// Theme colour of the demo (dark on the home page, under the transparent header).
add_filter( 'nk_theme_color', static function ( string $c ): string {
	$t = nk_seo_current()['theme_color'] ?? '';
	return '' !== $t ? $t : $c;
} );

// WordPress' own robots tag would add «noindex» on top of ours only when the site is set to discourage search
// engines; keep core's max-image-preview and nothing else.

/* ---------- JSON-LD ---------- */

add_action( 'wp_head', static function (): void {
	if ( is_404() ) {
		return;
	}
	$graph = array();
	$biz   = nk_business();
	$home  = nk_url( '' );
	$lang  = nk_lang();
	if ( is_front_page() ) {
		$graph[] = array(
			'@type'         => 'MusicStore',
			'@id'           => nk_url( '', 'el' ) . '#business',
			'name'          => $biz['name'][ $lang ],
			'alternateName' => 'Nikotian',
			'url'           => $home,
			'logo'          => nk_asset( 'logo/nikotian-C-heritage-refined-light.svg' ),
			'image'         => NK_URI . '/assets/og/' . ( 'en' === $lang ? 'og-image-en.jpg' : 'og-image.jpg' ),
			'foundingDate'  => '1929',
			'address'       => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'en' === $lang ? '105 Solonos Street' : 'Σόλωνος 105',
				'postalCode'      => '106 78',
				'addressLocality' => 'en' === $lang ? 'Athens' : 'Αθήνα',
				'addressCountry'  => 'GR',
			),
			'telephone'     => array_values( array_map( static fn( $p ) => $p['tel'], $biz['phones'] ) ),
			'email'         => $biz['emails'],
			'sameAs'        => array_values( array_filter( $biz['social'] ) ),
			'inLanguage'    => 'en' === $lang ? 'en' : 'el',
		);
	}
	$crumbs = null;
	if ( is_singular( 'instrument' ) ) {
		$post = get_queried_object();
		$c    = nk_instrument_collection( $post->ID );
		$rec  = nk_instrument_record( $post, $lang );
		if ( $c && $rec ) {
			$col    = nk_collections()[ $c ];
			$crumbs = array(
				array( nk_t( 'Αρχική', 'Home' ), $home ),
				array( $col['label'][ 'en' === $lang ? 1 : 0 ], nk_url( $col['page'] ) ),
				array( $rec['name'], nk_instrument_url( $post ) ),
			);
		}
	} elseif ( is_page() && ! is_front_page() ) {
		$crumbs = array(
			array( nk_t( 'Αρχική', 'Home' ), $home ),
			array( nk_page_title(), nk_alternate_url( $lang ) ),
		);
	}
	if ( $crumbs ) {
		$items = array();
		foreach ( $crumbs as $n => $c ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $n + 1,
				'name'     => $c[0],
				'item'     => $c[1],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
	}
	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
	) . "</script>\n";
}, 30 );

/* ---------- /sitemap.xml ---------- */

add_filter( 'wp_sitemaps_enabled', '__return_false' );

add_action( 'init', static function (): void {
	add_rewrite_rule( '^sitemap\.xml$', 'index.php?nk_sitemap=1', 'top' );
}, 9 );

add_filter( 'query_vars', static function ( array $v ): array {
	$v[] = 'nk_sitemap';
	return $v;
} );

/** All public URLs: [ el URL, en URL or '', lastmod ]. */
function nk_sitemap_entries(): array {
	$out = array();
	foreach ( nk_site_pages() as $slug => $titles ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page || 'publish' !== $page->post_status ) {
			continue;
		}
		$noindex = ! empty( nk_seo_data()[ 'home' === $slug ? 'home' : $slug ]['el']['robots'] );
		if ( $noindex ) {
			continue;
		}
		$path  = 'home' === $slug ? '' : $slug;
		$out[] = array( nk_url( $path, 'el' ), nk_url( $path, 'en' ), get_post_modified_time( 'c', true, $page ) );
	}
	$instruments = get_posts(
		array(
			'post_type'   => 'instrument',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
		)
	);
	foreach ( $instruments as $p ) {
		if ( ! nk_instrument_collection( $p->ID ) ) {
			continue;
		}
		$out[] = array(
			nk_instrument_url( $p, 'el' ),
			nk_instrument_has_en( $p->ID ) ? nk_instrument_url( $p, 'en' ) : '',
			get_post_modified_time( 'c', true, $p ),
		);
	}
	return $out;
}

add_action( 'template_redirect', static function (): void {
	if ( ! get_query_var( 'nk_sitemap' ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
	foreach ( nk_sitemap_entries() as list( $el, $en, $mod ) ) {
		foreach ( array_filter( array( $el, $en ) ) as $loc ) {
			echo "<url>\n<loc>" . esc_url( $loc ) . "</loc>\n<lastmod>" . esc_html( $mod ) . "</lastmod>\n";
			if ( $en ) {
				echo '<xhtml:link rel="alternate" hreflang="el" href="' . esc_url( $el ) . '"/>' . "\n";
				echo '<xhtml:link rel="alternate" hreflang="en" href="' . esc_url( $en ) . '"/>' . "\n";
				echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . esc_url( $el ) . '"/>' . "\n";
			}
			echo "</url>\n";
		}
	}
	echo '</urlset>';
	exit;
}, 0 );

add_filter( 'robots_txt', static function ( string $out, $public ): string {
	if ( ! $public ) {
		return $out;
	}
	return rtrim( $out ) . "\n\nSitemap: " . home_url( '/sitemap.xml' ) . "\n";
}, 10, 2 );

// /sitemap.xml must not get a trailing slash.
add_filter( 'redirect_canonical', static function ( $redirect ) {
	return get_query_var( 'nk_sitemap' ) ? false : $redirect;
}, 5 );
