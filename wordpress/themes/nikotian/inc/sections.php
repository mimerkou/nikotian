<?php
/**
 * Page sections of the demo (Αρχική, Ο Οίκος, Υπηρεσίες, Επικοινωνία, Πολιτική απορρήτου).
 *
 * sections/<page>.json is generated from the demo by tools/build_sections.py: for every <section>, the demo's
 * markup as a template and the fields Robert may change (texts in Greek and English, photographs).
 * The same renderer serves the Elementor widgets (inc/elementor.php) and the plain page templates, which show
 * the demo content when a page has not been built with Elementor.
 *
 * Text fields: *italic*, **bold**, a new line = line break. Everything else is escaped.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/** Section definitions of a page ('' / missing file → empty). */
function nk_page_sections( string $page ): array {
	static $cache = array();
	if ( ! isset( $cache[ $page ] ) ) {
		$file           = NK_DIR . '/sections/' . $page . '.json';
		$data           = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$cache[ $page ] = is_array( $data ) ? $data : array( 'sections' => array() );
	}
	return $cache[ $page ];
}

/** Pages with sections: page key => WordPress page slug. */
function nk_section_pages(): array {
	return array(
		'home'     => 'home',
		'about'    => 'about',
		'services' => 'services',
		'contact'  => 'contact',
		'privacy'  => 'privacy',
	);
}

/** One section definition by id (e.g. 'about-3'). */
function nk_section_def( string $id ): ?array {
	$page = preg_replace( '/-\d+$/', '', $id );
	foreach ( nk_page_sections( $page )['sections'] as $s ) {
		if ( $s['id'] === $id ) {
			return $s;
		}
	}
	return null;
}

/** Field value → HTML: escaped, *italic*, **bold**, new line → <br>. */
function nk_inline( string $s ): string {
	$s = esc_html( $s );
	$s = preg_replace( '/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $s );
	$s = preg_replace( '/\*(.+?)\*/su', '<em>$1</em>', $s );
	return str_replace( array( "\r\n", "\n" ), '<br>', $s );
}

/** Value of a text field in a language (setting, else the demo's text). */
function nk_section_text( array $f, array $settings, string $lang ): string {
	if ( ! empty( $f['shared'] ) ) {
		$v = $settings[ $f['k'] ] ?? null;
		return is_string( $v ) && '' !== trim( $v ) ? $v : $f['value'];
	}
	$v = $settings[ $f['k'] . '_' . $lang ] ?? null;
	return is_string( $v ) && '' !== trim( $v ) ? $v : $f[ $lang ];
}

/** Photograph of a field: the demo's file, or the image Robert chose (with its WebP versions). */
function nk_section_image( array $f, array $settings, string $lang ): string {
	$alt = $settings[ $f['k'] . '_alt_' . $lang ] ?? '';
	$alt = is_string( $alt ) && '' !== trim( $alt ) ? $alt : $f[ 'alt_' . $lang ];
	$att = (int) ( $settings[ $f['k'] ]['id'] ?? 0 );
	if ( $att ) {
		$im = nk_photo( $att, $lang, $alt );
		if ( $im ) {
			$tag = str_replace( '{{alt}}', esc_attr( $alt ), $f['img'] );
			$tag = preg_replace( '/\s(?:data-full|srcset)="[^"]*"/', '', $tag );
			$tag = preg_replace( '/\ssrc="[^"]*"/', ' src="' . esc_url( $im['src'] ) . '"', $tag );
			$tag = preg_replace( '/\swidth="[^"]*"/', ' width="' . (int) $im['width'] . '"', $tag );
			$tag = preg_replace( '/\sheight="[^"]*"/', ' height="' . (int) $im['height'] . '"', $tag );
			return nk_picture( $im, $f['sizes'] ? $f['sizes'] : '100vw', $tag );
		}
	}
	return str_replace(
		array( '{{A}}', '{{alt}}' ),
		array( esc_url( NK_URI . '/assets/' ), esc_attr( $alt ) ),
		$f['markup']
	);
}

/** True when a photograph field still shows the demo's file (for the hero preload). */
function nk_section_image_is_default( array $settings, string $key ): bool {
	return empty( $settings[ $key ]['id'] );
}

/**
 * Render a section in a language.
 */
function nk_section_render( array $def, array $settings, string $lang ): string {
	$fields = array();
	foreach ( $def['fields'] as $f ) {
		$fields[ $f['k'] ] = $f;
	}
	$fixed = $def['fixed'];
	$i     = 'en' === $lang ? 1 : 0;
	return preg_replace_callback(
		'/\{\{(form|img|f|x|u):?([^}]*)\}\}|\{\{A\}\}/',
		static function ( array $m ) use ( $fields, $fixed, $settings, $lang, $i ): string {
			if ( '{{A}}' === $m[0] ) {
				return esc_url( NK_URI . '/assets/' );
			}
			switch ( $m[1] ) {
				case 'f':
					return isset( $fields[ $m[2] ] ) ? nk_inline( nk_section_text( $fields[ $m[2] ], $settings, $lang ) ) : '';
				case 'img':
					return isset( $fields[ $m[2] ] ) ? nk_section_image( $fields[ $m[2] ], $settings, $lang ) : '';
				case 'x':
					return $fixed[ (int) $m[2] ][ $i ] ?? '';
				case 'u':
					return esc_url( nk_url( $m[2], $lang ) );
				case 'form':
					return (string) apply_filters( 'nk_form_token', '', $m[2], $lang );
			}
			return '';
		},
		$def['template']
	);
}

/** The demo content of a page (used when the page is not built with Elementor). */
function nk_render_page_sections( string $page ): void {
	foreach ( nk_page_sections( $page )['sections'] as $def ) {
		echo nk_section_render( $def, array(), nk_lang() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- template from the demo, fields escaped in nk_inline()
	}
}

/**
 * Settings of the sections of a page as saved by Elementor: section id => settings.
 * Used before the content is rendered (hero preload).
 */
function nk_page_section_settings( int $post_id ): array {
	$raw = get_post_meta( $post_id, '_elementor_data', true );
	$out = array();
	if ( ! $raw ) {
		return $out;
	}
	$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
	$walk = static function ( $els ) use ( &$walk, &$out ): void {
		foreach ( (array) $els as $el ) {
			if ( isset( $el['widgetType'] ) && 0 === strpos( $el['widgetType'], 'nk-' ) ) {
				$out[ substr( $el['widgetType'], 3 ) ] = (array) ( $el['settings'] ?? array() );
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
	};
	$walk( $data );
	return $out;
}

/**
 * Page template helper: page CSS/JS, the hero preload of the demo (only while the hero photograph is the
 * demo's), and the content — Elementor's when the page is built with it, otherwise the demo's sections.
 */
function nk_section_page_head( string $page ): void {
	$pre = nk_page_sections( $page )['preload'] ?? null;
	if ( ! $pre ) {
		return;
	}
	add_action( 'wp_head', static function () use ( $pre ): void {
		if ( $pre['section'] && $pre['field'] ) {
			$settings = nk_page_section_settings( (int) get_queried_object_id() );
			if ( ! nk_section_image_is_default( $settings[ $pre['section'] ] ?? array(), $pre['field'] ) ) {
				return;
			}
		}
		echo str_replace( '{{A}}', esc_url( NK_URI . '/assets/' ), $pre['html'] ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}, 6 );
}

/** True when the current page is built with Elementor (and Elementor is active). */
function nk_is_elementor_page( int $post_id = 0 ): bool {
	$post_id = $post_id ? $post_id : (int) get_queried_object_id();
	return did_action( 'elementor/loaded' ) && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

function nk_section_page_content( string $page ): void {
	echo '<main id="main">';
	if ( nk_is_elementor_page() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		nk_render_page_sections( $page );
	}
	echo '</main>';
}
