<?php
/**
 * Instrument catalogue (stage 2): one post type for every instrument, as in data/PRODUCT-MODEL.md.
 *
 *  - CPT `instrument`; taxonomies `instrument_category` (new · used · electric · guitar) and
 *    `instrument_manufacturer`; the fields (Greek + English) are registered in inc/fields.php.
 *  - URLs as planned: /piano/<slug>/ and /guitar/<slug>/, in English under /en/.
 *  - The collection pages render the cards with the demo's js/new-pianos.js; the records are printed inline,
 *    already in the language of the page (nk_collection_script).
 *  - English: an instrument whose Greek texts have no English version is not shown on /en/.
 *  - Sold instruments leave the lists; their page stays.
 *
 * Front-end reads post meta directly (no dependency on the fields plugin for rendering).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/**
 * The four collections. key => settings (labels: [Greek, English]).
 *  card_fit / page_fit / gallery_fit: default photograph treatment, as in the demo data.
 */
function nk_collections(): array {
	return array(
		'new'      => array(
			'page'          => 'new-pianos',
			'family'        => 'piano',
			'global'        => 'NIKOTIAN_NEW_PIANOS',
			'term'          => 'Καινούργια πιάνα',
			'label'         => array( 'Καινούργια πιάνα', 'New pianos' ),
			'back'          => array( 'Πίσω στα Καινούργια Πιάνα', 'Back to New Pianos' ),
			'condition'     => array( 'Καινούργιο', 'New' ),
			'type_fallback' => null,
			'portrait'      => false,
			'card_fit'      => '',
			'page_fit'      => 'contain',
			'gallery_fit'   => 'cover',
		),
		'used'     => array(
			'page'          => 'used-pianos',
			'family'        => 'piano',
			'global'        => 'NIKOTIAN_USED_PIANOS',
			'term'          => 'Μεταχειρισμένα πιάνα',
			'label'         => array( 'Μεταχειρισμένα πιάνα', 'Pre-owned pianos' ),
			'back'          => array( 'Πίσω στα Μεταχειρισμένα Πιάνα', 'Back to Pre-owned Pianos' ),
			'condition'     => array( 'Μεταχειρισμένο', 'Pre-owned' ),
			'type_fallback' => null,
			'portrait'      => false,
			'card_fit'      => 'cover',
			'page_fit'      => 'photo',
			'gallery_fit'   => 'cover',
		),
		'electric' => array(
			'page'          => 'electric-pianos',
			'family'        => 'piano',
			'global'        => 'NIKOTIAN_ELECTRIC_PIANOS',
			'term'          => 'Ηλεκτρικά πιάνα',
			'label'         => array( 'Ηλεκτρικά πιάνα', 'Electric pianos' ),
			'back'          => array( 'Πίσω στα Ηλεκτρικά Πιάνα', 'Back to Electric Pianos' ),
			'condition'     => null,
			'type_fallback' => array( 'Ηλεκτρικό πιάνο', 'Electric piano' ),
			'portrait'      => false,
			'card_fit'      => '',
			'page_fit'      => 'contain',
			'gallery_fit'   => 'contain',
		),
		'guitar'   => array(
			'page'          => 'guitars',
			'family'        => 'guitar',
			'global'        => 'NIKOTIAN_GUITARS',
			'term'          => 'Κλασικές κιθάρες',
			'label'         => array( 'Κιθάρες', 'Guitars' ),
			'back'          => array( 'Πίσω στις Κιθάρες', 'Back to Guitars' ),
			'condition'     => null,
			'type_fallback' => array( 'Κλασική κιθάρα', 'Classical guitar' ),
			'portrait'      => true,
			'card_fit'      => 'contain',
			'page_fit'      => 'contain',
			'gallery_fit'   => 'contain',
		),
	);
}

/** Piano body types: value => [Greek, English]. */
function nk_piano_types(): array {
	return array(
		'upright' => array( 'Όρθιο πιάνο', 'Upright piano' ),
		'grand'   => array( 'Πιάνο με ουρά', 'Grand piano' ),
	);
}

/** Availability (new pianos): value => [Greek, English]. */
function nk_availabilities(): array {
	return array(
		'stock' => array( 'Στην έκθεση', 'In the showroom' ),
		'order' => array( 'Κατόπιν παραγγελίας', 'To order' ),
	);
}

/**
 * Specification labels Robert picks from: Greek => English. To add a label, add it here.
 */
function nk_spec_labels(): array {
	return array(
		'Τύπος'                    => 'Type',
		'Μέγεθος'                  => 'Size',
		'Διαστάσεις'               => 'Dimensions',
		'Διαστάσεις (Π × Β × Υ)'   => 'Dimensions (W × D × H)',
		'Διαστάσεις (Π × Μ)'       => 'Dimensions (W × L)',
		'Μήκος'                    => 'Length',
		'Πλάτος'                   => 'Width',
		'Βάθος'                    => 'Depth',
		'Ύψος'                     => 'Height',
		'Βάρος'                    => 'Weight',
		'Χώρα κατασκευής'          => 'Country of manufacture',
		'Τελείωμα'                 => 'Finish',
		'Φινιρίσματα κατασκευαστή' => 'Manufacturer’s finishes',
		'Στυλ'                     => 'Style',
		'Τάση χορδών'              => 'String tension',
		'Ήχοι'                     => 'Voices',
		'Πληκτρολόγιο'             => 'Keyboard',
		'Λειτουργίες'              => 'Functions',
		'Άλλες λειτουργίες'        => 'Other functions',
		'Πεντάλ'                   => 'Pedals',
		'Ηχεία'                    => 'Speakers',
		'Καπάκι'                   => 'Top',
		'Πλάτη και πλευρές'        => 'Back and sides',
		'Ταστιέρα'                 => 'Fingerboard',
	);
}

/* ---------- Post type and taxonomies ---------- */

add_action( 'init', static function (): void {
	register_post_type(
		'instrument',
		array(
			'labels'              => array(
				'name'               => 'Όργανα',
				'singular_name'      => 'Όργανο',
				'menu_name'          => 'Όργανα',
				'all_items'          => 'Όλα τα όργανα',
				'add_new'            => 'Νέο όργανο',
				'add_new_item'       => 'Νέο όργανο',
				'edit_item'          => 'Επεξεργασία οργάνου',
				'new_item'           => 'Νέο όργανο',
				'view_item'          => 'Προβολή οργάνου',
				'search_items'       => 'Αναζήτηση οργάνων',
				'not_found'          => 'Δεν βρέθηκαν όργανα',
				'not_found_in_trash' => 'Δεν υπάρχουν όργανα στον κάδο',
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => 'instrument',
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-playlist-audio',
			'supports'            => array( 'page-attributes' ),
		)
	);

	register_taxonomy(
		'instrument_category',
		'instrument',
		array(
			'labels'            => array(
				'name'          => 'Συλλογές',
				'singular_name' => 'Συλλογή',
				'menu_name'     => 'Συλλογές',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_menu'      => false,
			'show_admin_column' => true,
			'meta_box_cb'       => false,
			'hierarchical'      => true,
			'rewrite'           => false,
			'capabilities'      => array(
				'manage_terms' => 'manage_options',
				'edit_terms'   => 'manage_options',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'edit_posts',
			),
		)
	);

	register_taxonomy(
		'instrument_manufacturer',
		'instrument',
		array(
			'labels'            => array(
				'name'          => 'Κατασκευαστές',
				'singular_name' => 'Κατασκευαστής',
				'menu_name'     => 'Κατασκευαστές',
				'add_new_item'  => 'Νέος κατασκευαστής',
				'edit_item'     => 'Επεξεργασία κατασκευαστή',
				'search_items'  => 'Αναζήτηση κατασκευαστών',
				'not_found'     => 'Δεν βρέθηκαν κατασκευαστές',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'meta_box_cb'       => false,
			'hierarchical'      => false,
			'rewrite'           => false,
		)
	);
}, 5 );

/** The four collection terms (created on activation / theme update). */
function nk_ensure_collection_terms(): void {
	foreach ( nk_collections() as $key => $c ) {
		if ( ! term_exists( $key, 'instrument_category' ) ) {
			wp_insert_term( $c['term'], 'instrument_category', array( 'slug' => $key ) );
		}
	}
}

/* ---------- URLs: /piano/<slug>/, /guitar/<slug>/ and the same under /en/ ---------- */

add_filter( 'query_vars', static function ( array $vars ): array {
	$vars[] = 'nk_family';
	return $vars;
} );

// Before the generic /en/<page>/ rule (inc/i18n.php, priority 10).
add_action( 'init', static function (): void {
	foreach ( array( 'piano', 'guitar' ) as $family ) {
		add_rewrite_rule( '^' . $family . '/([^/]+)/?$', 'index.php?post_type=instrument&instrument=$matches[1]&nk_family=' . $family, 'top' );
		add_rewrite_rule( '^en/' . $family . '/([^/]+)/?$', 'index.php?post_type=instrument&instrument=$matches[1]&nk_family=' . $family . '&nk_lang=en', 'top' );
	}
}, 9 );

/** Collection key of an instrument ('' if none). */
function nk_instrument_collection( int $id ): string {
	$terms = get_the_terms( $id, 'instrument_category' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	foreach ( $terms as $t ) {
		if ( isset( nk_collections()[ $t->slug ] ) ) {
			return $t->slug;
		}
	}
	return '';
}

/** URL of an instrument page in a language. */
function nk_instrument_url( $post, ?string $lang = null ): string {
	$post   = get_post( $post );
	$c      = nk_instrument_collection( $post->ID );
	$family = $c ? nk_collections()[ $c ]['family'] : 'piano';
	return nk_url( $family . '/' . $post->post_name, $lang );
}

add_filter( 'post_type_link', static function ( string $link, WP_Post $post ): string {
	if ( 'instrument' !== $post->post_type || '' === $post->post_name || in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft', 'future' ), true ) ) {
		return $link;
	}
	return nk_instrument_url( $post );
}, 10, 2 );

/**
 * An instrument page exists only under its own family (/piano/ or /guitar/) and, in English, only when its
 * English texts are filled in. Anything else is a 404 (no duplicate URLs).
 */
add_action( 'template_redirect', static function (): void {
	if ( ! is_singular( 'instrument' ) || is_preview() ) {
		return;
	}
	$id     = get_queried_object_id();
	$c      = nk_instrument_collection( $id );
	$family = (string) get_query_var( 'nk_family' );
	$ok     = $c && nk_collections()[ $c ]['family'] === $family && ( ! nk_is_en() || nk_instrument_has_en( $id ) );
	if ( ! $ok ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 0 );

/* ---------- Reading an instrument (post meta written by the fields in inc/fields.php) ---------- */

function nk_meta( int $id, string $key ): string {
	return trim( (string) get_post_meta( $id, $key, true ) );
}

/** A textarea → paragraphs (one per line; empty lines ignored). */
function nk_paragraphs( string $text ): array {
	$out = array();
	foreach ( preg_split( '/\R+/u', trim( $text ) ) as $p ) {
		$p = trim( $p );
		if ( '' !== $p ) {
			$out[] = $p;
		}
	}
	return $out;
}

/** Text field in a language: nk_<name> (Greek) / nk_<name>_en (English). */
function nk_text( int $id, string $name, string $lang ): array {
	return nk_paragraphs( nk_meta( $id, 'en' === $lang ? 'nk_' . $name . '_en' : 'nk_' . $name ) );
}

/** True when every Greek text of the instrument has its English version. */
function nk_instrument_has_en( int $id ): bool {
	foreach ( array( 'summary', 'lead', 'body' ) as $f ) {
		if ( '' !== nk_meta( $id, 'nk_' . $f ) && '' === nk_meta( $id, 'nk_' . $f . '_en' ) ) {
			return false;
		}
	}
	return true;
}

/** True for text that contains Greek letters. */
function nk_has_greek( string $s ): bool {
	return (bool) preg_match( '/[\x{0370}-\x{03FF}\x{1F00}-\x{1FFF}]/u', $s );
}

/** Specification rows in a language. English: the English value, or the value itself when it has no Greek. */
function nk_instrument_specs( int $id, string $lang ): array {
	$labels = nk_spec_labels();
	$n      = (int) get_post_meta( $id, 'nk_specs', true );
	$rows   = array();
	for ( $i = 0; $i < $n; $i++ ) {
		$label = nk_meta( $id, "nk_specs_{$i}_label" );
		$value = nk_meta( $id, "nk_specs_{$i}_value" );
		if ( '' === $label || '' === $value ) {
			continue;
		}
		if ( 'en' === $lang ) {
			$en = nk_meta( $id, "nk_specs_{$i}_value_en" );
			if ( '' !== $en ) {
				$value = $en;
			} elseif ( nk_has_greek( $value ) ) {
				continue;
			}
			if ( ! isset( $labels[ $label ] ) ) {
				continue;
			}
			$label = $labels[ $label ];
		}
		$rows[] = array(
			'label' => $label,
			'value' => $value,
			'show'  => (bool) get_post_meta( $id, "nk_specs_{$i}_show", true ),
		);
	}
	return $rows;
}

/** Photograph record (demo shape) from an attachment. */
function nk_photo( int $att, string $lang, string $fallback_alt = '' ): ?array {
	$src = wp_get_attachment_url( $att );
	if ( ! $src ) {
		return null;
	}
	$meta = wp_get_attachment_metadata( $att );
	$alt  = 'en' === $lang ? (string) get_post_meta( $att, 'nk_alt_en', true ) : (string) get_post_meta( $att, '_wp_attachment_image_alt', true );
	return array(
		'id'     => $att,
		'src'    => $src,
		'width'  => (int) ( $meta['width'] ?? 0 ),
		'height' => (int) ( $meta['height'] ?? 0 ),
		'alt'    => '' !== trim( $alt ) ? trim( $alt ) : $fallback_alt,
		'webp'   => ! empty( $meta['nk_webp'] ),
	);
}

/** Attachment IDs of a gallery field. */
function nk_gallery_ids( int $id, string $key ): array {
	$v = get_post_meta( $id, $key, true );
	return is_array( $v ) ? array_values( array_filter( array_map( 'intval', $v ) ) ) : array();
}

/**
 * One instrument as the demo's data record (data/PRODUCT-MODEL.md), in a language.
 * $full = the page of the model (texts, gallery, PDF); otherwise the card / featured fields only.
 */
function nk_instrument_record( WP_Post $post, string $lang, bool $full = false ): ?array {
	$id  = $post->ID;
	$key = nk_instrument_collection( $id );
	if ( ! $key ) {
		return null;
	}
	$c    = nk_collections()[ $key ];
	$i    = 'en' === $lang ? 1 : 0;
	$man  = get_the_terms( $id, 'instrument_manufacturer' );
	$man  = ( $man && ! is_wp_error( $man ) ) ? $man[0] : null;
	$man_name = $man ? html_entity_decode( $man->name, ENT_QUOTES, 'UTF-8' ) : ''; // WordPress stores «&» as «&amp;»
	$model = nk_meta( $id, 'nk_model' );
	$name = trim( $man_name . ' ' . $model );
	if ( '' === $name ) {
		$name = get_the_title( $post );
	}
	$type  = nk_meta( $id, 'nk_type' );
	$types = nk_piano_types();
	$avail = nk_meta( $id, 'nk_availability' );

	$photo = nk_photo( (int) get_post_meta( $id, 'nk_photo', true ), $lang, $name );
	if ( ! $photo ) {
		return null;
	}
	$card_fit = nk_meta( $id, 'nk_card_fit' ) ?: $c['card_fit'];
	$position = nk_meta( $id, 'nk_position' );
	$backdrop = nk_meta( $id, 'nk_backdrop' );
	$first    = $photo;
	if ( $card_fit ) {
		$first['fit'] = $card_fit;
	}
	if ( $position ) {
		$first['position'] = $position;
	}
	if ( $backdrop ) {
		$first['backdrop'] = $backdrop;
	}
	$images = array( $first );
	foreach ( nk_gallery_ids( $id, 'nk_details' ) as $att ) {
		$d = nk_photo( $att, $lang, $name );
		if ( $d ) {
			$d['role'] = 'detail';
			$images[]  = $d;
		}
	}

	$summary = nk_text( $id, 'summary', $lang );
	$rec     = array(
		'id'               => $post->post_name,
		'slug'             => $post->post_name,
		'detailPage'       => nk_instrument_url( $post, $lang ),
		'manufacturer'     => $man_name,
		'manufacturerSlug' => $man ? $man->slug : '',
		'model'            => '' !== $model ? $model : null,
		'name'             => $name,
		'type'             => isset( $types[ $type ] ) ? $type : null,
		'typeLabel'        => isset( $types[ $type ] ) ? $types[ $type ][ $i ] : null,
		'order'            => (int) $post->menu_order,
		'images'           => $images,
		'summary'          => $summary,
		'specs'            => nk_instrument_specs( $id, $lang ),
	);
	if ( isset( nk_availabilities()[ $avail ] ) ) {
		$rec['availability'] = $avail;
	}
	if ( ! $full ) {
		return $rec;
	}

	// Page of the model.
	$rec['collection'] = $key;
	$rec['lead']       = nk_text( $id, 'lead', $lang );
	$rec['body']       = nk_text( $id, 'body', $lang );
	$page_fit          = nk_meta( $id, 'nk_page_fit' ) ?: $c['page_fit'];
	$large             = nk_photo( (int) get_post_meta( $id, 'nk_photo_large', true ), $lang, $name );
	$primary           = $large ? $large : $photo;
	$primary['fit']    = $page_fit;
	if ( $position && ! $large ) {
		$primary['position'] = $position;
	}
	if ( $backdrop ) {
		$primary['backdrop'] = $backdrop;
	}
	$gallery     = array( $primary );
	$gallery_fit = nk_meta( $id, 'nk_gallery_fit' ) ?: $c['gallery_fit'];
	foreach ( nk_gallery_ids( $id, 'nk_gallery' ) as $att ) {
		$g = nk_photo( $att, $lang, $name );
		if ( $g ) {
			$g['fit'] = $gallery_fit;
			if ( $backdrop ) {
				$g['backdrop'] = $backdrop;
			}
			$gallery[] = $g;
		}
	}
	$rec['gallery'] = $gallery;

	$pdf_id = (int) get_post_meta( $id, 'nk_pdf', true );
	$pdf    = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
	if ( $pdf ) {
		$file   = get_attached_file( $pdf_id );
		$label  = nk_meta( $id, 'en' === $lang ? 'nk_pdf_label_en' : 'nk_pdf_label' );
		$langs  = nk_meta( $id, 'en' === $lang ? 'nk_pdf_language_en' : 'nk_pdf_language' );
		$rec['pdf'] = array(
			'src'      => $pdf,
			'label'    => '' !== $label ? $label : nk_t( 'Φυλλάδιο κατασκευαστή', 'Manufacturer’s brochure' ),
			'language' => $langs,
			'bytes'    => ( $file && file_exists( $file ) ) ? (int) filesize( $file ) : 0,
		);
	}
	return $rec;
}

/**
 * The instruments of a collection shown in a language: published, not sold, ordered, and on /en/ only
 * those with their English texts. Instruments with the same name are numbered (sameNameIndex).
 */
function nk_collection_records( string $key, string $lang ): array {
	$posts = get_posts(
		array(
			'post_type'        => 'instrument',
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'instrument_category',
					'field'    => 'slug',
					'terms'    => $key,
				),
			),
			'suppress_filters' => false,
		)
	);
	$out = array();
	foreach ( $posts as $p ) {
		if ( get_post_meta( $p->ID, 'nk_sold', true ) ) {
			continue;
		}
		if ( 'en' === $lang && ! nk_instrument_has_en( $p->ID ) ) {
			continue;
		}
		$r = nk_instrument_record( $p, $lang );
		if ( $r ) {
			$out[] = $r;
		}
	}
	$count = array_count_values( array_column( $out, 'name' ) );
	$seen  = array();
	foreach ( $out as &$r ) {
		if ( $count[ $r['name'] ] > 1 ) {
			$seen[ $r['name'] ] = ( $seen[ $r['name'] ] ?? 0 ) + 1;
			$r['sameNameIndex'] = array( $seen[ $r['name'] ], $count[ $r['name'] ] );
		}
	}
	unset( $r );
	return $out;
}

/**
 * JSON for the browser: images without WebP variants get a «#nw» fragment so that the demo's
 * NIKOTIAN_PICTURE (main.js) does not point to WebP files that do not exist.
 */
function nk_records_for_js( array $records ): array {
	foreach ( $records as &$r ) {
		foreach ( $r['images'] as &$im ) {
			if ( empty( $im['webp'] ) ) {
				$im['src'] .= '#nw';
			}
			unset( $im['webp'], $im['id'] );
		}
		unset( $im );
	}
	unset( $r );
	return $records;
}

/**
 * Collection page: the records inline, before js/new-pianos.js (which reads window[data-source]).
 * On English pages also the few interface strings the script translates with NIKOTIAN_T.
 */
function nk_collection_script( string $key ): void {
	add_action( 'wp_enqueue_scripts', static function () use ( $key ): void {
		$c    = nk_collections()[ $key ];
		$data = nk_records_for_js( nk_collection_records( $key, nk_lang() ) );
		$js   = 'window.' . $c['global'] . ' = ' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . ';';
		if ( nk_is_en() ) {
			$t   = array(
				'Ανακαλύψτε το μοντέλο' => 'Discover the model',
				'πιάνο|πιάνα'           => 'piano|pianos',
			);
			$js .= "\nwindow.NIKOTIAN_T = (s) => (" . wp_json_encode( $t, JSON_UNESCAPED_UNICODE ) . ')[s] || s;';
		}
		wp_add_inline_script( 'nk-new-pianos', $js, 'before' );
	}, 20 );
}

/* ---------- Instrument pages: section, title, language switch ---------- */

// The navigation marks the instrument's collection.
add_filter( 'nk_current_section', static function ( string $section ): string {
	if ( in_array( $section, array( 'piano', 'guitar' ), true ) && is_singular( 'instrument' ) ) {
		$c = nk_instrument_collection( get_queried_object_id() );
		return $c ? nk_collections()[ $c ]['page'] : $section;
	}
	return $section;
} );

add_filter( 'document_title_parts', static function ( array $parts ): array {
	if ( is_singular( 'instrument' ) && ! is_404() ) {
		$post = get_queried_object();
		$rec  = nk_instrument_record( $post, nk_lang() );
		$c    = nk_instrument_collection( $post->ID );
		if ( $rec && $c ) {
			$parts['title'] = $rec['name'] . ' — ' . nk_collections()[ $c ]['label'][ nk_is_en() ? 1 : 0 ];
		}
	}
	return $parts;
}, 20 );

// Greek page of an instrument without English texts: the switch leads to the English collection, no hreflang.
add_filter( 'nk_alternate_url', static function ( string $url, string $lang ): string {
	if ( 'en' === $lang && is_singular( 'instrument' ) && ! is_404() ) {
		$id = get_queried_object_id();
		if ( ! nk_instrument_has_en( $id ) ) {
			$c = nk_instrument_collection( $id );
			return nk_url( $c ? nk_collections()[ $c ]['page'] : '', 'en' );
		}
	}
	return $url;
}, 10, 2 );

add_filter( 'nk_hreflang', static function ( bool $show ): bool {
	if ( is_singular( 'instrument' ) && ! nk_instrument_has_en( get_queried_object_id() ) ) {
		return false;
	}
	return $show;
} );

/* ---------- Admin: list of instruments ---------- */

// Name (manufacturer + model) is the title: set automatically, so it is never typed twice.
add_action( 'acf/save_post', static function ( $post_id ): void {
	if ( ! is_numeric( $post_id ) || 'instrument' !== get_post_type( (int) $post_id ) ) {
		return;
	}
	$post = get_post( (int) $post_id );
	$man  = get_the_terms( $post->ID, 'instrument_manufacturer' );
	$name = trim( ( ( $man && ! is_wp_error( $man ) ) ? html_entity_decode( $man[0]->name, ENT_QUOTES, 'UTF-8' ) : '' ) . ' ' . nk_meta( $post->ID, 'nk_model' ) );
	if ( '' === $name || $name === $post->post_title ) {
		return;
	}
	$update = array(
		'ID'         => $post->ID,
		'post_title' => $name,
	);
	// The slug follows the name until the instrument is published (then its URL stays).
	if ( '' === $post->post_name || (string) $post->ID === $post->post_name || 'publish' !== $post->post_status ) {
		$update['post_name'] = wp_unique_post_slug( sanitize_title( $name ), $post->ID, 'publish', 'instrument', 0 );
	}
	wp_update_post( $update );
}, 20 );

add_filter( 'manage_instrument_posts_columns', static function ( array $cols ): array {
	$out = array();
	foreach ( $cols as $k => $v ) {
		if ( 'title' === $k ) {
			$out['nk_photo'] = '';
		}
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['nk_en'] = 'English';
		}
	}
	unset( $out['date'] );
	return $out;
} );

add_action( 'manage_instrument_posts_custom_column', static function ( string $col, int $id ): void {
	if ( 'nk_photo' === $col ) {
		$att = (int) get_post_meta( $id, 'nk_photo', true );
		if ( $att ) {
			echo wp_get_attachment_image( $att, array( 60, 60 ), false, array( 'style' => 'width:60px;height:auto;display:block' ) );
		}
	} elseif ( 'nk_en' === $col ) {
		$sold = get_post_meta( $id, 'nk_sold', true ) ? ' · <strong>Πωλήθηκε</strong>' : '';
		echo nk_instrument_has_en( $id )
			? '<span style="color:#2e7d32">✓ Ναι</span>' . $sold // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			: '<span style="color:#b32d2e">Λείπουν αγγλικά</span>' . $sold; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 10, 2 );

add_action( 'pre_get_posts', static function ( WP_Query $q ): void {
	if ( is_admin() && $q->is_main_query() && 'instrument' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
	}
} );

// Filter the list by collection.
add_action( 'restrict_manage_posts', static function ( string $post_type ): void {
	if ( 'instrument' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['instrument_category'] ) ? sanitize_key( wp_unslash( $_GET['instrument_category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<select name="instrument_category"><option value="">Όλες οι συλλογές</option>';
	foreach ( nk_collections() as $key => $c ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $c['term'] ) );
	}
	echo '</select>';
} );
