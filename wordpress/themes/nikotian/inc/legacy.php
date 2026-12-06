<?php
/**
 * Old Joomla URLs (live site until the launch) → the new pages, with 301; the spam the site was used for → 410.
 *
 * Built from the Joomla database (menus, K2 categories and items, articles; 30/11/2026) and the URLs Google
 * shows for nikotian.gr. Rules, not a list, because Joomla answered every page under several URLs:
 *   /<menu path>, /index.php/<menu path>, /gr/… and /index.php/gr/… (Greek), /en/… (English),
 *   …/item/<id>-<alias>, …/itemlist/category/<id>-<alias>, /component/k2/…, ?option=com_k2&view=item&id=…
 * Products go to the same instrument when it exists on the new site, otherwise to its collection
 * (filtered by manufacturer where the collection has the filter). Nothing is migrated: only the addresses.
 *
 * Runs only for requests WordPress cannot answer (404) or that carry Joomla's ?option=, so no page of the new
 * site is ever redirected.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/** K2 categories: id => [collection page, brand filter or '']. */
function nk_legacy_categories(): array {
	$new = 'new-pianos';
	return array(
		8  => array( $new, '' ),
		9  => array( $new, '' ),
		22 => array( $new, '' ),
		23 => array( $new, '' ),
		16 => array( $new, '' ),
		27 => array( $new, '' ),
		10 => array( $new, 'young-chang' ),
		24 => array( $new, 'young-chang' ),
		11 => array( $new, 'ronisch' ),
		26 => array( $new, 'ronisch' ),
		12 => array( $new, 'grotrian-steinweg' ),
		28 => array( $new, 'grotrian-steinweg' ),
		15 => array( $new, 'petrof' ),
		25 => array( $new, 'petrof' ),
		17 => array( $new, 'bluthner' ),
		29 => array( $new, 'bluthner' ),
		13 => array( 'electric-pianos', '' ),
		21 => array( 'electric-pianos', '' ),
		30 => array( 'electric-pianos', '' ),
		31 => array( 'electric-pianos', '' ),
		14 => array( 'used-pianos', '' ),
		32 => array( 'used-pianos', '' ),
		36 => array( 'used-pianos', '' ),
		18 => array( 'guitars', '' ),
		33 => array( 'guitars', '' ),
		19 => array( 'guitars', 'juan-hernandez' ),
		34 => array( 'guitars', 'juan-hernandez' ),
		20 => array( 'guitars', 'azahar' ),
		35 => array( 'guitars', 'azahar' ),
		37 => array( '', '' ),
		38 => array( '', '' ),
	);
}

/** K2 items that are on the new site: item id => instrument slug (Greek and English item ids). */
function nk_legacy_items(): array {
	$map = array(
		'young-chang-y-121'                              => array( 23, 134 ),
		'young-chang-y-131'                              => array( 24, 133 ),
		'young-chang-y-175'                              => array( 43, 132 ),
		'young-chang-y-185'                              => array( 44, 131 ),
		'young-chang-y-152'                              => array( 54, 121 ), // the old «Y 157» page: same instrument and text
		'young-chang-y-150'                              => array( 136 ),
		'ronisch-model-132'                              => array( 57, 118 ),
		'ronisch-model-123'                              => array( 58, 117 ),
		'ronisch-model-118'                              => array( 59, 116 ),
		'ronisch-model-115'                              => array( 60, 115 ),
		'grotrian-steinweg-concert-royal-277'            => array( 61, 114 ),
		'grotrian-steinweg-concert-225'                  => array( 62, 113 ),
		'grotrian-steinweg-charis-208'                   => array( 63, 112 ),
		'grotrian-steinweg-cabinet-192'                  => array( 64, 111 ),
		'grotrian-steinweg-chambre-165'                  => array( 65, 110 ),
		'grotrian-steinweg-concertino-132'               => array( 66, 109 ),
		'grotrian-steinweg-classic-124'                  => array( 67, 108 ),
		'grotrian-steinweg-friedrich-grotrian'           => array( 68, 107 ),
		'petrof-p-284-mistral-grand'                     => array( 46, 129 ),
		'petrof-p-210-pasat-grand'                       => array( 47, 128 ),
		'petrof-p-iv-grand'                              => array( 48, 127 ),
		'petrof-p-135-k1'                                => array( 49, 126 ),
		'petrof-p-131-e1'                                => array( 50, 125 ),
		'petrof-p-125'                                   => array( 51, 124 ),
		'petrof-p-118-p1'                                => array( 52, 123 ),
		'bluthner-model-a-professional-upright-124'      => array( 69, 106 ),
		'bluthner-model-b-professional-concert-upright-132' => array( 70, 105 ),
		'bluthner-model-6-salon-grand-191'               => array( 71, 104 ),
		'dynatone-slp-175'                               => array( 217, 219 ),
		'juan-hernandez-estudio-clasica'                 => array( 79, 96 ),
		'juan-hernandez-profesor'                        => array( 80, 95 ),
		'juan-hernandez-concierto'                       => array( 81, 94 ),
		'juan-hernandez-maestro'                         => array( 82, 93 ),
		'juan-hernandez-sonata'                          => array( 138 ),
		'azahar-model-102'                               => array( 85, 92 ),
		'azahar-model-105'                               => array( 86, 91 ),
		'azahar-model-140'                               => array( 87, 90 ),
		'azahar-model-142'                               => array( 88, 89 ),
	);
	$out = array();
	foreach ( $map as $slug => $ids ) {
		foreach ( $ids as $id ) {
			$out[ $id ] = $slug;
		}
	}
	return $out;
}

/** Joomla menu paths (without language prefix) => new page. */
function nk_legacy_menu(): array {
	return array(
		''                                      => '',
		'home'                                  => '',
		'home-2'                                => '',
		'home-3'                                => '',
		'2-latest'                              => '', // old "latest items" page, still in Google
		'nikotian-about-us'                     => 'about',
		'nikotian-about-us-en'                  => 'about',
		'nikotian-piano'                        => 'new-pianos',
		'nikotian-piano-en'                     => 'new-pianos',
		'nikotian-piano/classic-pianos-gr'      => 'new-pianos',
		'nikotian-piano/classic-pianos'         => 'new-pianos',
		'nikotian-piano-en/classic-pianos-en'   => 'new-pianos',
		'nikotian-piano/electric-pianos'        => 'electric-pianos',
		'nikotian-piano-en/electric-pianos-en'  => 'electric-pianos',
		'nikotian-piano/used-pianos'            => 'used-pianos',
		'nikotian-piano-en/used-pianos-en'      => 'used-pianos',
		'guitar'                                => 'guitars',
		'guitar-en'                             => 'guitars',
		'guitar/juan-hernandez'                 => 'guitars?brand=juan-hernandez',
		'guitar-en/juan-hernandez'              => 'guitars?brand=juan-hernandez',
		'guitar/azahar'                         => 'guitars?brand=azahar',
		'guitar-en/azahar'                      => 'guitars?brand=azahar',
		'services'                              => 'services',
		'services-en'                           => 'services',
		'offers-gr'                             => '',
		'offers-en'                             => '',
		'contact'                               => 'contact',
		'contact-en'                            => 'contact',
	);
}

/** Joomla articles: id => new page; null = spam (410). */
function nk_legacy_articles(): array {
	return array(
		152 => 'about',
		157 => 'about',
		153 => 'contact',
		156 => 'contact',
		154 => 'services',
		155 => 'services',
		158 => null,
		159 => null,
	);
}

/** Words of the casino spam that was injected into the old site. */
function nk_legacy_is_spam( string $s ): bool {
	return (bool) preg_match( '/(kaszino|casino|kasino|kazino|slot|poker|jackpot|roulette|bonus-?code|betting|sportsbook|2022-02-14-13-12-38)/i', $s );
}

/**
 * Target of an old URL: ['url' => …] for 301, ['gone' => true] for 410, or null (not an old URL).
 *
 * @param string $path  path without the leading slash, decoded
 * @param array  $query query arguments
 */
function nk_legacy_target( string $path, array $query ): ?array {
	if ( nk_legacy_is_spam( $path . ' ' . implode( ' ', array_map( 'strval', $query ) ) ) ) {
		return array( 'gone' => true );
	}

	$path = trim( preg_replace( '#^index\.php/?#', '', trim( $path, '/' ) ), '/' );
	$lang = 'el';
	if ( preg_match( '#^(gr|en)(/|$)#', $path, $m ) ) {
		$lang = 'en' === $m[1] ? 'en' : 'el';
		$path = (string) substr( $path, strlen( $m[0] ) );
	}
	if ( ( $query['lang'] ?? '' ) === 'en' ) {
		$lang = 'en';
	}
	$page  = null;
	$brand = '';

	// ?option=com_… (Joomla without SEF URLs)
	$option = (string) ( $query['option'] ?? '' );
	$id     = (int) ( $query['id'] ?? 0 );
	if ( 'com_content' === $option && $id ) {
		$articles = nk_legacy_articles();
		if ( array_key_exists( $id, $articles ) && null === $articles[ $id ] ) {
			return array( 'gone' => true );
		}
		$page = $articles[ $id ] ?? '';
	} elseif ( 'com_k2' === $option ) {
		$view = (string) ( $query['view'] ?? '' );
		if ( 'item' === $view && $id ) {
			$items = nk_legacy_items();
			if ( isset( $items[ $id ] ) ) {
				return array( 'url' => nk_legacy_item_url( $items[ $id ], $lang ) );
			}
		}
		$cat = nk_legacy_categories()[ (int) ( $query['id'] ?? $query['catid'] ?? 0 ) ] ?? array( 'new-pianos', '' );
		list( $page, $brand ) = $cat;
	} elseif ( '' !== $option ) {
		$page = '';
	}

	// SEF paths
	if ( null === $page ) {
		if ( preg_match( '#(?:^|/)item/(\d+)(?:-[^/]*)?#', $path, $m ) ) {
			$items = nk_legacy_items();
			if ( isset( $items[ (int) $m[1] ] ) ) {
				return array( 'url' => nk_legacy_item_url( $items[ (int) $m[1] ], $lang ) );
			}
		}
		if ( preg_match( '#component/content/article/(\d+)#', $path, $m ) ) {
			$articles = nk_legacy_articles();
			if ( array_key_exists( (int) $m[1], $articles ) && null === $articles[ (int) $m[1] ] ) {
				return array( 'gone' => true );
			}
			$page = $articles[ (int) $m[1] ] ?? '';
		}
		if ( null === $page && preg_match( '#itemlist/category/(\d+)#', $path, $m ) ) {
			$cat = nk_legacy_categories()[ (int) $m[1] ] ?? null;
			if ( $cat ) {
				list( $page, $brand ) = $cat;
			}
		}
		if ( null === $page ) {
			// Longest known menu path at the start of the URL.
			$menu = nk_legacy_menu();
			$best = null;
			foreach ( $menu as $p => $target ) {
				if ( '' !== $p && ( $path === $p || 0 === strpos( $path, $p . '/' ) ) && ( null === $best || strlen( $p ) > strlen( $best ) ) ) {
					$best = $p;
				}
			}
			if ( null !== $best ) {
				$page = $menu[ $best ];
				if ( preg_match( '/-en(\/|$)/', $best ) ) {
					$lang = 'en';
				}
			} elseif ( '' === $path || 0 === strpos( $path, 'component/' ) ) {
				$page = '';
			}
		}
	}
	if ( null === $page ) {
		return null;
	}
	if ( false !== strpos( $page, '?' ) ) {
		list( $page, $q ) = explode( '?', $page, 2 );
		parse_str( $q, $qa );
		$brand = (string) ( $qa['brand'] ?? $brand );
	}
	$url = nk_url( $page, $lang );
	if ( $brand ) {
		$url = add_query_arg( 'brand', $brand, $url ) . '#syllogi';
	}
	return array( 'url' => $url );
}

/** URL of a new instrument by slug, in a language (its collection if it is not there, or has no English). */
function nk_legacy_item_url( string $slug, string $lang ): string {
	$post = get_page_by_path( $slug, OBJECT, 'instrument' );
	if ( ! $post || 'publish' !== $post->post_status ) {
		return nk_url( '', $lang );
	}
	if ( 'en' === $lang && ! nk_instrument_has_en( $post->ID ) ) {
		$c = nk_instrument_collection( $post->ID );
		return nk_url( $c ? nk_collections()[ $c ]['page'] : '', 'en' );
	}
	return nk_instrument_url( $post, $lang );
}

add_action( 'template_redirect', static function (): void {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- reading the address only
	$has_option = isset( $_GET['option'] ) && 0 === strpos( sanitize_key( wp_unslash( $_GET['option'] ) ), 'com_' );
	// Also when WordPress found something for an old address (e.g. …/itemlist/category/… reads as a category).
	$looks_old = (bool) preg_match( '#^(index\.php|gr(/|$))|itemlist/|(^|/)item/\d|(^|/)component/#', nk_request_path() );
	if ( ! is_404() && ! $has_option && ! $looks_old ) {
		return;
	}
	$query = array();
	foreach ( array( 'option', 'view', 'id', 'catid', 'lang', 'task', 'layout' ) as $k ) {
		if ( isset( $_GET[ $k ] ) ) {
			$query[ $k ] = sanitize_text_field( wp_unslash( $_GET[ $k ] ) );
		}
	}
	// phpcs:enable
	$target = nk_legacy_target( nk_request_path(), $query );
	if ( ! $target ) {
		return;
	}
	if ( ! empty( $target['gone'] ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 410 );
		nocache_headers();
		return; // the 404 page of the theme, with status 410
	}
	wp_safe_redirect( $target['url'], 301, 'Nikotian' );
	exit;
}, 1 );
