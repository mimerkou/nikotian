<?php
/**
 * CSS and JavaScript, as in the demo: css/base.min.css on every page (fonts + tokens + shared styles),
 * one CSS / JS file per page where it needs one, js/main.js on every page. No jQuery.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for cache busting: the file's modification time.
 */
function nk_asset_version( string $relative ): string {
	$file = NK_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : NK_VERSION;
}

/**
 * Page-specific files: templates call nk_page_assets( 'about' ) before get_header() to load css/about.css
 * and, if present, js/about.js.
 */
function nk_page_assets( string $name, bool $with_js = false ): void {
	$GLOBALS['nk_page_assets'][] = array( $name, $with_js );
}

add_action( 'wp_enqueue_scripts', static function (): void {
	wp_enqueue_style( 'nk-base', NK_URI . '/css/base.min.css', array(), nk_asset_version( 'css/base.min.css' ) );
	wp_enqueue_script(
		'nk-main',
		NK_URI . '/js/main.js',
		array(),
		nk_asset_version( 'js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);

	foreach ( $GLOBALS['nk_page_assets'] ?? array() as list( $name, $with_js ) ) {
		$css = 'css/' . $name . '.css';
		if ( file_exists( NK_DIR . '/' . $css ) ) {
			wp_enqueue_style( 'nk-' . $name, NK_URI . '/' . $css, array( 'nk-base' ), nk_asset_version( $css ) );
		}
		$js = 'js/' . $name . '.js';
		if ( $with_js && file_exists( NK_DIR . '/' . $js ) ) {
			wp_enqueue_script(
				'nk-' . $name,
				NK_URI . '/' . $js,
				array( 'nk-main' ),
				nk_asset_version( $js ),
				array(
					'strategy'  => 'defer',
					'in_footer' => false,
				)
			);
		}
	}

	// Stage-1 placeholder pages (removed when every template exists).
	wp_enqueue_style( 'nk-wp', NK_URI . '/css/wp.css', array( 'nk-base' ), nk_asset_version( 'css/wp.css' ) );
} );

/* The demo's first line of JavaScript: html.no-js → html.js before anything paints. */
add_action( 'wp_head', static function (): void {
	echo "<script>document.documentElement.classList.replace('no-js', 'js');</script>\n";
}, 1 );

/* HTML5 markup for our stylesheets (no type="text/css"), as in the demo. */
add_filter( 'style_loader_tag', static function ( string $tag, string $handle ): string {
	return 0 === strpos( $handle, 'nk-' ) ? str_replace( " type='text/css'", '', $tag ) : $tag;
}, 10, 2 );
