<?php
/**
 * Images as in the demo: every JPEG / PNG gets WebP versions next to it, named <file>-<width>.webp, at the
 * widths the demo's NIKOTIAN_PICTURE (js/main.js) asks for: 480, 800, 1200, 1600, 2000 below the original
 * width, plus the original width (at most 2400). Robert uploads JPEGs; the WebP files are made on upload.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/** Widths of the WebP versions of an image (same rule as NIKOTIAN_PICTURE). */
function nk_webp_widths( int $width ): array {
	if ( $width <= 0 ) {
		return array();
	}
	$list   = array_values( array_filter( array( 480, 800, 1200, 1600, 2000 ), static fn( $x ) => $x < $width ) );
	$list[] = min( $width, 2400 );
	return array_values( array_unique( $list ) );
}

/** Path of a WebP version: photo.jpg → photo-800.webp */
function nk_webp_path( string $file, int $w ): string {
	return preg_replace( '/\.(jpe?g|png)$/i', '-' . $w . '.webp', $file );
}

/**
 * Make the WebP versions of an attachment. Returns the widths made (empty when the server cannot).
 */
function nk_make_webp( int $att_id, array $meta ): array {
	$file = get_attached_file( $att_id );
	if ( ! $file || ! preg_match( '/\.(jpe?g|png)$/i', $file ) || ! file_exists( $file ) ) {
		return array();
	}
	if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return array();
	}
	$width = (int) ( $meta['width'] ?? 0 );
	$made  = array();
	foreach ( nk_webp_widths( $width ) as $w ) {
		$editor = wp_get_image_editor( $file );
		if ( is_wp_error( $editor ) ) {
			return array();
		}
		$editor->set_quality( 80 );
		if ( $w < $width ) {
			$r = $editor->resize( $w, null, false );
			if ( is_wp_error( $r ) ) {
				continue;
			}
		}
		$saved = $editor->save( nk_webp_path( $file, $w ), 'image/webp' );
		if ( ! is_wp_error( $saved ) ) {
			$made[] = $w;
		}
	}
	// All or nothing: a partial set would leave holes in the srcset.
	if ( count( $made ) !== count( nk_webp_widths( $width ) ) ) {
		foreach ( $made as $w ) {
			wp_delete_file( nk_webp_path( $file, $w ) );
		}
		return array();
	}
	return $made;
}

add_filter( 'wp_generate_attachment_metadata', static function ( $meta, $att_id ) {
	if ( is_array( $meta ) && ! empty( $meta['width'] ) ) {
		$made = nk_make_webp( (int) $att_id, $meta );
		if ( $made ) {
			$meta['nk_webp'] = $made;
		} else {
			unset( $meta['nk_webp'] );
		}
	}
	return $meta;
}, 20, 2 );

add_action( 'delete_attachment', static function ( int $att_id ): void {
	$meta = wp_get_attachment_metadata( $att_id );
	$file = get_attached_file( $att_id );
	if ( ! $file || empty( $meta['nk_webp'] ) ) {
		return;
	}
	foreach ( (array) $meta['nk_webp'] as $w ) {
		wp_delete_file( nk_webp_path( $file, (int) $w ) );
	}
} );

/**
 * <picture> with the WebP versions, as NIKOTIAN_PICTURE builds it in the browser.
 */
function nk_picture( array $im, string $sizes, string $img_html ): string {
	if ( empty( $im['webp'] ) || empty( $im['width'] ) || ! preg_match( '/\.(jpe?g|png)$/i', $im['src'] ) ) {
		return $img_html;
	}
	$set = array();
	foreach ( nk_webp_widths( (int) $im['width'] ) as $w ) {
		$set[] = esc_url( nk_webp_path( $im['src'], $w ) ) . ' ' . $w . 'w';
	}
	return '<picture><source type="image/webp" srcset="' . implode( ', ', $set ) . '" sizes="' . esc_attr( $sizes ) . '">' . $img_html . '</picture>';
}

/* English alternative text for images (the Greek one is WordPress' own «Εναλλακτικό κείμενο»). */
add_filter( 'attachment_fields_to_edit', static function ( array $fields, WP_Post $post ): array {
	if ( ! wp_attachment_is_image( $post ) ) {
		return $fields;
	}
	$fields['nk_alt_en'] = array(
		'label' => 'Εναλλακτικό κείμενο (English)',
		'input' => 'text',
		'value' => (string) get_post_meta( $post->ID, 'nk_alt_en', true ),
		'helps' => 'Η περιγραφή της φωτογραφίας στα αγγλικά. Αν μείνει κενό, στις αγγλικές σελίδες χρησιμοποιείται το όνομα του οργάνου.',
	);
	return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', static function ( array $post, array $attachment ): array {
	if ( isset( $attachment['nk_alt_en'] ) ) {
		update_post_meta( (int) $post['ID'], 'nk_alt_en', sanitize_text_field( $attachment['nk_alt_en'] ) );
	}
	return $post;
}, 10, 2 );
