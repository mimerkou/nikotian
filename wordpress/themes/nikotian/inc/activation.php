<?php
/**
 * One-time site setup when the theme is activated (safe to run again):
 *  - the pages of the demo, with the demo's English slugs and the English title in nk_title_en;
 *  - «Αρχική» as the static front page;
 *  - permalinks /%postname%/ and fresh rewrite rules (for /en/);
 *  - WordPress' sample content (Hello world, Sample page) moved to the trash.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages of the site: slug => [Greek title, English title].
 */
function nk_site_pages(): array {
	return array(
		'home'            => array( 'Αρχική', 'Home' ),
		'about'           => array( 'Ο Οίκος', 'The House' ),
		'services'        => array( 'Υπηρεσίες', 'Services' ),
		'new-pianos'      => array( 'Καινούργια πιάνα', 'New pianos' ),
		'used-pianos'     => array( 'Μεταχειρισμένα πιάνα', 'Pre-owned pianos' ),
		'electric-pianos' => array( 'Ηλεκτρικά πιάνα', 'Electric pianos' ),
		'guitars'         => array( 'Κλασικές κιθάρες', 'Classical guitars' ),
		'contact'         => array( 'Επικοινωνία', 'Contact' ),
		'privacy'         => array( 'Πολιτική απορρήτου', 'Privacy policy' ),
	);
}

function nk_activate(): void {
	$order = 0;
	$ids   = array();
	foreach ( nk_site_pages() as $slug => list( $el, $en ) ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $el,
					'post_name'    => $slug,
					'post_content' => '',
					'menu_order'   => $order,
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
		}
		if ( '' === (string) get_post_meta( $id, 'nk_title_en', true ) ) {
			update_post_meta( $id, 'nk_title_en', $en );
		}
		$ids[ $slug ] = (int) $id;
		++$order;
	}

	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	if ( ! empty( $ids['privacy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
	}

	// WordPress' sample content, only if it is still the untouched default.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
	foreach ( array( 'sample-page', 'deigma-selidas', rawurlencode( 'δείγμα-σελίδας' ) ) as $sample_slug ) {
		$sample = get_page_by_path( $sample_slug, OBJECT, 'page' );
		if ( $sample && ! isset( $ids[ $sample_slug ] ) ) {
			wp_trash_post( $sample->ID );
		}
	}
	// Default privacy-policy draft created by WordPress («Πολιτική απορρήτου» draft with another slug).
	$drafts = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'draft',
			'numberposts' => 5,
			'exclude'     => array_values( $ids ),
		)
	);
	foreach ( $drafts as $draft ) {
		if ( false !== stripos( $draft->post_name, 'privacy' ) || false !== mb_stripos( $draft->post_title, 'απορρήτου' ) ) {
			wp_trash_post( $draft->ID );
		}
	}

	nk_ensure_collection_terms();

	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	nk_add_rewrite_rules();
	flush_rewrite_rules();
	update_option( 'nk_theme_version', NK_VERSION, true );
}
add_action( 'after_switch_theme', 'nk_activate' );

add_action( 'switch_theme', static function (): void {
	flush_rewrite_rules();
} );

/**
 * Theme updates (a new zip uploaded over the old one does not fire after_switch_theme):
 * once per version, create what the new version needs and refresh the URL rules.
 */
add_action( 'init', static function (): void {
	if ( get_option( 'nk_theme_version' ) === NK_VERSION ) {
		return;
	}
	nk_ensure_collection_terms();
	flush_rewrite_rules( false );
	update_option( 'nk_theme_version', NK_VERSION, true );
}, 99 );
