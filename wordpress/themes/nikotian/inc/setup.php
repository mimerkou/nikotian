<?php
/**
 * Theme supports and a clean front end: the demo's <head>, nothing WordPress adds by default that the site
 * does not use (emoji, embeds, block styles, comments, XML-RPC, generator tags).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', static function (): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	remove_theme_support( 'core-block-patterns' );
} );

/* ---------- <head> clean-up ---------- */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );
add_filter( 'the_generator', '__return_empty_string' );

/* Block editor styles are not used on the front end (pages are theme templates). */
add_action( 'wp_enqueue_scripts', static function (): void {
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports' ) as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
	wp_dequeue_script( 'wp-embed' );
}, 100 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

/* ---------- No comments, no XML-RPC ---------- */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action( 'init', static function (): void {
	foreach ( array( 'post', 'page' ) as $type ) {
		remove_post_type_support( $type, 'comments' );
		remove_post_type_support( $type, 'trackbacks' );
	}
} );
add_action( 'admin_menu', static function (): void {
	remove_menu_page( 'edit-comments.php' );
} );
add_action( 'wp_before_admin_bar_render', static function (): void {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu( 'comments' );
} );

/* ---------- Front end shows exactly the design ---------- */

/* The admin bar would push the fixed header down; the site is previewed as visitors see it. */
add_filter( 'show_admin_bar', static fn( $show ) => is_admin() ? $show : false );

/* Theme-color, favicon (until a Site Icon is set in WordPress). */
add_action( 'wp_head', static function (): void {
	echo '<meta name="theme-color" content="' . esc_attr( (string) apply_filters( 'nk_theme_color', '#F7F4EE' ) ) . '">' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( NK_URI . '/assets/logo/nikotian-C-favicon.svg' ) );
	}
}, 2 );

/* «Hello world» style archives are not part of the site: posts, categories, authors and dates go to the home page. */
add_action( 'template_redirect', static function (): void {
	if ( is_author() || is_date() || is_category() || is_tag() || ( is_home() && ! is_front_page() ) || is_singular( 'post' ) || is_attachment() ) {
		wp_safe_redirect( nk_url( '' ), 301 );
		exit;
	}
} );
