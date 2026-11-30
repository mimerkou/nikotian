<?php
/**
 * One-time import of the demo's 61 instruments (Εργαλεία → Εισαγωγή οργάνων demo).
 *
 * Reads import/instruments.json (built from the demo data and its English texts), downloads the photographs
 * and PDFs from the demo site into the media library, and creates or updates one instrument per record.
 * Runs in small batches from the browser (no time-outs). Safe to run again: records are matched by their
 * demo ID (_nk_legacy_id) and files by their source URL (_nk_source), so nothing is duplicated.
 * Removed from the theme after the launch.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

const NK_IMPORT_BATCH = 2;

function nk_import_data(): array {
	$file = NK_DIR . '/import/instruments.json';
	if ( ! file_exists( $file ) ) {
		return array();
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $data ) ? $data : array();
}

add_action( 'admin_menu', static function (): void {
	if ( ! file_exists( NK_DIR . '/import/instruments.json' ) ) {
		return;
	}
	add_management_page( 'Εισαγωγή οργάνων demo', 'Εισαγωγή οργάνων demo', 'manage_options', 'nk-import', 'nk_import_page' );
} );

function nk_import_page(): void {
	$data  = nk_import_data();
	$total = count( $data['instruments'] ?? array() );
	$done  = count(
		get_posts(
			array(
				'post_type'   => 'instrument',
				'post_status' => 'any',
				'numberposts' => -1,
				'fields'      => 'ids',
				'meta_key'    => '_nk_legacy_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		)
	);
	?>
	<div class="wrap">
		<h1>Εισαγωγή οργάνων demo</h1>
		<p>Μεταφέρει τα <strong><?php echo (int) $total; ?></strong> όργανα του demo, με τα ελληνικά και τα αγγλικά κείμενα, τις φωτογραφίες και τα PDF. Μπορεί να ξανατρέξει χωρίς διπλοεγγραφές: όργανα και αρχεία που υπάρχουν ήδη ενημερώνονται.</p>
		<p>Ήδη εισηγμένα: <strong id="nk-done"><?php echo (int) $done; ?></strong> / <?php echo (int) $total; ?></p>
		<p><button type="button" class="button button-primary" id="nk-run">Εισαγωγή</button> <span id="nk-status"></span></p>
		<progress id="nk-progress" max="<?php echo (int) $total; ?>" value="0" style="width:420px;max-width:100%"></progress>
		<pre id="nk-log" style="max-height:360px;overflow:auto;background:#fff;border:1px solid #c3c4c7;padding:8px 12px;white-space:pre-wrap"></pre>
	</div>
	<script>
	(() => {
		const btn = document.getElementById('nk-run');
		const log = document.getElementById('nk-log');
		const status = document.getElementById('nk-status');
		const bar = document.getElementById('nk-progress');
		const nonce = <?php echo wp_json_encode( wp_create_nonce( 'nk_import' ) ); ?>;
		const add = (t) => { log.textContent += t + '\n'; log.scrollTop = log.scrollHeight; };
		btn.addEventListener('click', async () => {
			btn.disabled = true;
			let offset = 0;
			let errors = 0;
			while (true) {
				status.textContent = 'Σε εξέλιξη…';
				const body = new FormData();
				body.append('action', 'nk_import_batch');
				body.append('nonce', nonce);
				body.append('offset', offset);
				let res;
				try {
					res = await fetch(ajaxurl, { method: 'POST', body, credentials: 'same-origin' }).then((r) => r.json());
				} catch (e) {
					errors += 1;
					add('Σφάλμα σύνδεσης, νέα προσπάθεια… (' + e.message + ')');
					if (errors > 3) { status.textContent = 'Διακόπηκε. Πατήστε ξανά «Εισαγωγή» για να συνεχίσει.'; btn.disabled = false; return; }
					continue;
				}
				if (!res.success) { add('Σφάλμα: ' + (res.data || '')); status.textContent = 'Διακόπηκε.'; btn.disabled = false; return; }
				res.data.log.forEach(add);
				offset = res.data.next;
				bar.value = offset;
				document.getElementById('nk-done').textContent = res.data.done;
				if (res.data.finished) break;
			}
			status.textContent = 'Ολοκληρώθηκε.';
			btn.disabled = false;
		});
	})();
	</script>
	<?php
}

add_action( 'wp_ajax_nk_import_batch', static function (): void {
	check_ajax_referer( 'nk_import', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Χωρίς δικαίωμα.' );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_raise_memory_limit( 'image' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$data   = nk_import_data();
	$items  = $data['instruments'] ?? array();
	$base   = (string) apply_filters( 'nk_import_base', (string) ( $data['base'] ?? '' ) );
	$offset = isset( $_POST['offset'] ) ? max( 0, (int) $_POST['offset'] ) : 0;
	$log    = array();
	nk_ensure_collection_terms();

	foreach ( array_slice( $items, $offset, NK_IMPORT_BATCH ) as $rec ) {
		$r     = nk_import_instrument( $rec, $base );
		$log[] = is_wp_error( $r ) ? '✗ ' . $rec['name'] . ': ' . $r->get_error_message() : '✓ ' . $rec['name'] . $r;
	}
	$next = min( count( $items ), $offset + NK_IMPORT_BATCH );
	wp_send_json_success(
		array(
			'log'      => $log,
			'next'     => $next,
			'finished' => $next >= count( $items ),
			'done'     => count(
				get_posts(
					array(
						'post_type'   => 'instrument',
						'post_status' => 'any',
						'numberposts' => -1,
						'fields'      => 'ids',
						'meta_key'    => '_nk_legacy_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					)
				)
			),
		)
	);
} );

/**
 * A file of the demo in the media library (downloaded once; matched by its source URL).
 *
 * @return int|WP_Error attachment ID
 */
function nk_import_file( string $url, int $parent, string $alt = '', string $alt_en = '' ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_nk_source', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	if ( $found ) {
		$id = (int) $found[0];
	} else {
		if ( '/' === $url[0] ) { // local copy of the demo (tests)
			$tmp = wp_tempnam( $url );
			copy( $url, $tmp );
		} else {
			$tmp = download_url( $url, 60 );
		}
		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}
		$file = array(
			'name'     => basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ),
			'tmp_name' => $tmp,
		);
		$id = media_handle_sideload( $file, $parent );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			return $id;
		}
		update_post_meta( $id, '_nk_source', $url );
	}
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	if ( '' !== $alt_en ) {
		update_post_meta( $id, 'nk_alt_en', $alt_en );
	}
	return $id;
}

/**
 * Create or update one instrument.
 *
 * @return string|WP_Error note for the log
 */
function nk_import_instrument( array $rec, string $base ) {
	$existing = get_posts(
		array(
			'post_type'   => 'instrument',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_nk_legacy_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $rec['legacy_id'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$post = array(
		'post_type'   => 'instrument',
		'post_status' => 'publish',
		'post_title'  => $rec['name'],
		'post_name'   => $rec['slug'],
		'menu_order'  => (int) $rec['order'],
	);
	if ( $existing ) {
		$post['ID'] = (int) $existing[0];
		$id         = wp_update_post( $post, true );
		$note       = ' (ενημέρωση)';
	} else {
		$id   = wp_insert_post( $post, true );
		$note = '';
	}
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	update_post_meta( $id, '_nk_legacy_id', $rec['legacy_id'] );

	// Collection and manufacturer.
	wp_set_object_terms( $id, $rec['collection'], 'instrument_category' );
	$man = term_exists( $rec['manufacturer_slug'], 'instrument_manufacturer' );
	if ( ! $man ) {
		$man = wp_insert_term( $rec['manufacturer'], 'instrument_manufacturer', array( 'slug' => $rec['manufacturer_slug'] ) );
		if ( is_wp_error( $man ) ) {
			return $man;
		}
	}
	wp_set_object_terms( $id, (int) $man['term_id'], 'instrument_manufacturer' );
	$cat = get_term_by( 'slug', $rec['collection'], 'instrument_category' );

	// Files.
	$file = static function ( ?array $p ) use ( $base, $id ) {
		if ( ! $p ) {
			return 0;
		}
		$r = nk_import_file( $base . $p['path'], $id, $p['alt'] ?? '', $p['alt_en'] ?? '' );
		return is_wp_error( $r ) ? $r : (int) $r;
	};
	$photo = $file( $rec['photo'] );
	if ( is_wp_error( $photo ) ) {
		return $photo;
	}
	$large = $file( $rec['photo_large'] );
	if ( is_wp_error( $large ) ) {
		return $large;
	}
	$gallery = array();
	foreach ( $rec['gallery'] as $g ) {
		$g = $file( $g );
		if ( is_wp_error( $g ) ) {
			return $g;
		}
		$gallery[] = $g;
	}
	$details = array();
	foreach ( $rec['details'] as $d ) {
		$d = $file( $d );
		if ( is_wp_error( $d ) ) {
			return $d;
		}
		$details[] = $d;
	}
	$pdf = 0;
	if ( $rec['pdf'] ) {
		$pdf = $file( array( 'path' => $rec['pdf']['path'] ) );
		if ( is_wp_error( $pdf ) ) {
			return $pdf;
		}
	}

	// Fields, stored the way Secure Custom Fields stores them (value under the name, field key under _name),
	// so the form shows them as if typed in. Collection and manufacturer are the terms set above.
	$fields = array(
		'model'           => $rec['model'],
		'type'            => $rec['type'],
		'availability'    => $rec['availability'],
		'sold'            => 0,
		'ref'             => $rec['ref'],
		'summary'         => $rec['summary'],
		'body'            => $rec['body'],
		'lead'            => $rec['lead'],
		'summary_en'      => $rec['summary_en'],
		'body_en'         => $rec['body_en'],
		'lead_en'         => $rec['lead_en'],
		'photo'           => $photo,
		'photo_large'     => $large ? $large : '',
		'gallery'         => array_map( 'strval', $gallery ),
		'details'         => array_map( 'strval', $details ),
		'card_fit'        => $rec['card_fit'],
		'page_fit'        => $rec['page_fit'],
		'gallery_fit'     => $rec['gallery_fit'],
		'position'        => $rec['position'],
		'backdrop'        => $rec['backdrop'],
		'pdf'             => $pdf ? $pdf : '',
		'pdf_label'       => $rec['pdf']['label'] ?? '',
		'pdf_label_en'    => $rec['pdf']['label_en'] ?? '',
		'pdf_language'    => $rec['pdf']['language'] ?? '',
		'pdf_language_en' => $rec['pdf']['language_en'] ?? '',
		'category'        => $cat ? (int) $cat->term_id : '',
		'manufacturer'    => (int) $man['term_id'],
	);
	foreach ( $fields as $name => $value ) {
		update_post_meta( $id, 'nk_' . $name, $value );
		update_post_meta( $id, '_nk_' . $name, 'field_nk_' . $name );
	}
	// Specifications (repeater): row count under nk_specs, rows under nk_specs_<i>_<sub>.
	$old = (int) get_post_meta( $id, 'nk_specs', true );
	for ( $i = 0; $i < $old; $i++ ) {
		foreach ( array( 'label', 'value', 'value_en', 'show' ) as $sub ) {
			delete_post_meta( $id, "nk_specs_{$i}_{$sub}" );
			delete_post_meta( $id, "_nk_specs_{$i}_{$sub}" );
		}
	}
	foreach ( array_values( $rec['specs'] ) as $i => $s ) {
		$row = array(
			'label'    => $s['label'],
			'value'    => $s['value'],
			'value_en' => $s['value_en'],
			'show'     => $s['show'] ? 1 : 0,
		);
		foreach ( $row as $sub => $value ) {
			update_post_meta( $id, "nk_specs_{$i}_{$sub}", $value );
			update_post_meta( $id, "_nk_specs_{$i}_{$sub}", 'field_nk_spec_' . $sub );
		}
	}
	update_post_meta( $id, 'nk_specs', count( $rec['specs'] ) );
	update_post_meta( $id, '_nk_specs', 'field_nk_specs' );

	// The title is the name from the demo (acf/save_post does not run here).
	return $note . ' · ' . ( 1 + (int) (bool) $large + count( $gallery ) + count( $details ) + (int) (bool) $pdf ) . ' αρχεία';
}
