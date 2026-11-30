<?php
/**
 * Fields of an instrument (Secure Custom Fields), defined in code so they travel with the theme.
 * Robert fills one form per instrument: collection, manufacturer, model, photographs, Greek texts,
 * English texts, specifications. The page and the cards are built from it; no layout to touch.
 *
 * Meta keys (read by inc/catalog.php): nk_model, nk_type, nk_availability, nk_sold, nk_ref,
 * nk_summary(_en), nk_lead(_en), nk_body(_en), nk_photo, nk_photo_large, nk_gallery, nk_details,
 * nk_card_fit, nk_page_fit, nk_gallery_fit, nk_position, nk_backdrop, nk_specs (label, value, value_en, show),
 * nk_pdf, nk_pdf_label(_en), nk_pdf_language(_en).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', static function (): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$labels = array();
	foreach ( nk_spec_labels() as $el => $en ) {
		$labels[ $el ] = $el . '  ·  ' . $en;
	}
	$types = array( '' => '—' );
	foreach ( nk_piano_types() as $k => $v ) {
		$types[ $k ] = $v[0];
	}
	$avail = array( '' => '—' );
	foreach ( nk_availabilities() as $k => $v ) {
		$avail[ $k ] = $v[0];
	}
	$no_en = 'Αν συμπληρωθεί το ελληνικό πεδίο αλλά όχι το αγγλικό, το όργανο δεν εμφανίζεται στις αγγλικές σελίδες.';

	acf_add_local_field_group(
		array(
			'key'                   => 'group_nk_instrument',
			'title'                 => 'Όργανο',
			'location'              => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'instrument' ) ) ),
			'position'              => 'acf_after_title',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'slug', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
			'fields'                => array(
				/* ---------- Βασικά ---------- */
				array( 'key' => 'field_nk_tab_main', 'label' => 'Βασικά', 'name' => '', 'type' => 'tab', 'placement' => 'top' ),
				array(
					'key'           => 'field_nk_category',
					'label'         => 'Συλλογή',
					'name'          => 'nk_category',
					'type'          => 'taxonomy',
					'taxonomy'      => 'instrument_category',
					'field_type'    => 'radio',
					'add_term'      => 0,
					'save_terms'    => 1,
					'load_terms'    => 1,
					'return_format' => 'id',
					'required'      => 1,
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_nk_manufacturer',
					'label'         => 'Κατασκευαστής',
					'name'          => 'nk_manufacturer',
					'type'          => 'taxonomy',
					'taxonomy'      => 'instrument_manufacturer',
					'field_type'    => 'select',
					'allow_null'    => 0,
					'add_term'      => 1,
					'save_terms'    => 1,
					'load_terms'    => 1,
					'return_format' => 'id',
					'required'      => 1,
					'instructions'  => 'Νέος κατασκευαστής: με το κουμπί «+».',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_nk_model',
					'label'        => 'Μοντέλο',
					'name'         => 'nk_model',
					'type'         => 'text',
					'instructions' => 'Χωρίς τον κατασκευαστή, π.χ. «P 125». Κενό, αν δεν υπάρχει ονομασία μοντέλου: εμφανίζεται μόνο ο κατασκευαστής.',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_nk_type',
					'label'        => 'Τύπος πιάνου',
					'name'         => 'nk_type',
					'type'         => 'select',
					'choices'      => $types,
					'default_value' => '',
					'instructions' => 'Μόνο για ακουστικά πιάνα.',
					'wrapper'      => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_nk_availability',
					'label'        => 'Διαθεσιμότητα',
					'name'         => 'nk_availability',
					'type'         => 'select',
					'choices'      => $avail,
					'default_value' => '',
					'instructions' => 'Για τα καινούργια πιάνα (φίλτρο της συλλογής).',
					'wrapper'      => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_nk_sold',
					'label'        => 'Πωλήθηκε',
					'name'         => 'nk_sold',
					'type'         => 'true_false',
					'ui'           => 1,
					'instructions' => 'Φεύγει από τη συλλογή. Η σελίδα του μένει.',
					'wrapper'      => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_nk_ref',
					'label'        => 'Εσωτερικός αριθμός',
					'name'         => 'nk_ref',
					'type'         => 'text',
					'instructions' => 'Δεν εμφανίζεται στο site.',
					'wrapper'      => array( 'width' => '25' ),
				),

				/* ---------- Ελληνικά ---------- */
				array( 'key' => 'field_nk_tab_el', 'label' => 'Ελληνικά', 'name' => '', 'type' => 'tab' ),
				array(
					'key'          => 'field_nk_summary',
					'label'        => 'Σύντομη παρουσίαση',
					'name'         => 'nk_summary',
					'type'         => 'textarea',
					'rows'         => 4,
					'new_lines'    => '',
					'instructions' => 'Δίπλα στη φωτογραφία, στη σελίδα του μοντέλου. Κάθε παράγραφος σε νέα γραμμή.',
				),
				array(
					'key'          => 'field_nk_body',
					'label'        => 'Περιγραφή',
					'name'         => 'nk_body',
					'type'         => 'textarea',
					'rows'         => 6,
					'new_lines'    => '',
					'instructions' => 'Προαιρετικό: αναλυτικό κείμενο, στην ενότητα «Περιγραφή» κάτω από τη φωτογραφία.',
				),
				array(
					'key'          => 'field_nk_lead',
					'label'        => 'Κείμενο μόνο για τη σελίδα του μοντέλου',
					'name'         => 'nk_lead',
					'type'         => 'textarea',
					'rows'         => 3,
					'new_lines'    => '',
					'instructions' => 'Σπάνια χρειάζεται: όταν η σελίδα πρέπει να δείχνει άλλο κείμενο από τη «Σύντομη παρουσίαση».',
				),

				/* ---------- English ---------- */
				array( 'key' => 'field_nk_tab_en', 'label' => 'English', 'name' => '', 'type' => 'tab' ),
				array(
					'key'     => 'field_nk_en_note',
					'label'   => '',
					'name'    => '',
					'type'    => 'message',
					'message' => $no_en,
				),
				array( 'key' => 'field_nk_summary_en', 'label' => 'Σύντομη παρουσίαση (English)', 'name' => 'nk_summary_en', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '' ),
				array( 'key' => 'field_nk_body_en', 'label' => 'Περιγραφή (English)', 'name' => 'nk_body_en', 'type' => 'textarea', 'rows' => 6, 'new_lines' => '' ),
				array( 'key' => 'field_nk_lead_en', 'label' => 'Κείμενο μόνο για τη σελίδα του μοντέλου (English)', 'name' => 'nk_lead_en', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),

				/* ---------- Φωτογραφίες ---------- */
				array( 'key' => 'field_nk_tab_photos', 'label' => 'Φωτογραφίες', 'name' => '', 'type' => 'tab' ),
				array(
					'key'           => 'field_nk_photo',
					'label'         => 'Κύρια φωτογραφία',
					'name'          => 'nk_photo',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'mime_types'    => 'jpg,jpeg,png',
					'required'      => 1,
					'instructions'  => 'JPEG. Στην κάρτα της συλλογής και στη σελίδα του μοντέλου. Στη βιβλιοθήκη πολυμέσων συμπληρώστε το «Εναλλακτικό κείμενο» στα ελληνικά και στα αγγλικά.',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_nk_photo_large',
					'label'         => 'Μεγαλύτερη φωτογραφία για τη σελίδα (προαιρετικό)',
					'name'          => 'nk_photo_large',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'mime_types'    => 'jpg,jpeg,png',
					'instructions'  => 'Αν υπάρχει, εμφανίζεται στη σελίδα του μοντέλου στη θέση της κύριας.',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_nk_gallery',
					'label'         => 'Πρόσθετες φωτογραφίες',
					'name'          => 'nk_gallery',
					'type'          => 'gallery',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'insert'        => 'append',
					'mime_types'    => 'jpg,jpeg,png',
					'instructions'  => 'Στη σελίδα του μοντέλου, μετά την κύρια, με αυτή τη σειρά (σύρετε για αλλαγή).',
				),
				array(
					'key'           => 'field_nk_details',
					'label'         => 'Λεπτομέρειες (έως 3)',
					'name'          => 'nk_details',
					'type'          => 'gallery',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
					'max'           => 3,
					'mime_types'    => 'jpg,jpeg,png',
					'instructions'  => 'Μόνο όταν η συλλογή έχει ένα όργανο (μεγάλη παρουσίαση, όπως στα Ηλεκτρικά).',
				),
				array(
					'key'          => 'field_nk_photo_advanced',
					'label'        => 'Εμφάνιση φωτογραφιών (προαιρετικό)',
					'name'         => '',
					'type'         => 'accordion',
					'open'         => 0,
					'multi_expand' => 1,
				),
				array(
					'key'          => 'field_nk_card_fit',
					'label'        => 'Στην κάρτα',
					'name'         => 'nk_card_fit',
					'type'         => 'select',
					'choices'      => array(
						''        => 'Αυτόματα (ανά συλλογή)',
						'contain' => 'Ολόκληρο το όργανο, σε ουδέτερο φόντο',
						'cover'   => 'Η φωτογραφία γεμίζει το πλαίσιο',
					),
					'default_value' => '',
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_nk_page_fit',
					'label'        => 'Στη σελίδα του μοντέλου',
					'name'         => 'nk_page_fit',
					'type'         => 'select',
					'choices'      => array(
						''        => 'Αυτόματα (ανά συλλογή)',
						'contain' => 'Ολόκληρο το όργανο, σε ουδέτερο φόντο',
						'photo'   => 'Φωτογραφία έκθεσης, ολόκληρη',
						'cover'   => 'Η φωτογραφία γεμίζει το πλαίσιο',
					),
					'default_value' => '',
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_nk_gallery_fit',
					'label'        => 'Πρόσθετες φωτογραφίες',
					'name'         => 'nk_gallery_fit',
					'type'         => 'select',
					'choices'      => array(
						''        => 'Αυτόματα (ανά συλλογή)',
						'contain' => 'Ολόκληρες, σε ουδέτερο φόντο',
						'cover'   => 'Γεμίζουν το πλαίσιο',
					),
					'default_value' => '',
					'wrapper'      => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_nk_position',
					'label'        => 'Κέντρο κάδρου',
					'name'         => 'nk_position',
					'type'         => 'text',
					'placeholder'  => '50% 50%',
					'instructions' => 'Οριζόντια και κάθετα, όταν η φωτογραφία κόβεται στην κάρτα.',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_nk_backdrop',
					'label'        => 'Χρώμα φόντου (κιθάρες)',
					'name'         => 'nk_backdrop',
					'type'         => 'color_picker',
					'instructions' => 'Το χρώμα του φόντου της φωτογραφίας, για το πλαίσιο της κιθάρας.',
					'wrapper'      => array( 'width' => '50' ),
				),
				array( 'key' => 'field_nk_photo_advanced_end', 'label' => '', 'name' => '', 'type' => 'accordion', 'endpoint' => 1 ),

				/* ---------- Χαρακτηριστικά ---------- */
				array( 'key' => 'field_nk_tab_specs', 'label' => 'Χαρακτηριστικά', 'name' => '', 'type' => 'tab' ),
				array(
					'key'          => 'field_nk_specs',
					'label'        => 'Τεχνικά χαρακτηριστικά',
					'name'         => 'nk_specs',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Νέα γραμμή',
					'instructions' => 'Η ετικέτα έχει έτοιμη την αγγλική μετάφραση. Η αγγλική τιμή χρειάζεται μόνο όταν η τιμή έχει ελληνικά (π.χ. «Ιαπωνία» → «Japan»). Χωρίς αυτήν, η γραμμή δεν εμφανίζεται στα αγγλικά.',
					'sub_fields'   => array(
						array(
							'key'      => 'field_nk_spec_label',
							'label'    => 'Ετικέτα',
							'name'     => 'label',
							'type'     => 'select',
							'choices'  => $labels,
							'required' => 1,
							'ui'       => 1,
							'wrapper'  => array( 'width' => '28' ),
						),
						array( 'key' => 'field_nk_spec_value', 'label' => 'Τιμή', 'name' => 'value', 'type' => 'text', 'required' => 1, 'wrapper' => array( 'width' => '30' ) ),
						array( 'key' => 'field_nk_spec_value_en', 'label' => 'Τιμή (English)', 'name' => 'value_en', 'type' => 'text', 'wrapper' => array( 'width' => '30' ) ),
						array(
							'key'          => 'field_nk_spec_show',
							'label'        => 'Στην παρουσίαση',
							'name'         => 'show',
							'type'         => 'true_false',
							'ui'           => 1,
							'instructions' => '',
							'wrapper'      => array( 'width' => '12' ),
						),
					),
				),
				array(
					'key'           => 'field_nk_pdf',
					'label'         => 'Τεχνικό φυλλάδιο (PDF)',
					'name'          => 'nk_pdf',
					'type'          => 'file',
					'return_format' => 'id',
					'mime_types'    => 'pdf',
					'wrapper'       => array( 'width' => '34' ),
				),
				array( 'key' => 'field_nk_pdf_label', 'label' => 'Τίτλος φυλλαδίου', 'name' => 'nk_pdf_label', 'type' => 'text', 'placeholder' => 'Φυλλάδιο κατασκευαστή', 'wrapper' => array( 'width' => '33' ) ),
				array( 'key' => 'field_nk_pdf_label_en', 'label' => 'Τίτλος φυλλαδίου (English)', 'name' => 'nk_pdf_label_en', 'type' => 'text', 'placeholder' => 'Manufacturer’s brochure', 'wrapper' => array( 'width' => '33' ) ),
				array( 'key' => 'field_nk_pdf_language', 'label' => 'Γλώσσα φυλλαδίου', 'name' => 'nk_pdf_language', 'type' => 'text', 'placeholder' => 'π.χ. Γερμανικά, αγγλικά', 'wrapper' => array( 'width' => '50' ) ),
				array( 'key' => 'field_nk_pdf_language_en', 'label' => 'Γλώσσα φυλλαδίου (English)', 'name' => 'nk_pdf_language_en', 'type' => 'text', 'placeholder' => 'e.g. German, English', 'wrapper' => array( 'width' => '50' ) ),
			),
		)
	);
} );

// The name is set from manufacturer + model (inc/catalog.php): no title box.
add_action( 'admin_head-post.php', 'nk_instrument_admin_css' );
add_action( 'admin_head-post-new.php', 'nk_instrument_admin_css' );
function nk_instrument_admin_css(): void {
	if ( 'instrument' !== get_current_screen()->post_type ) {
		return;
	}
	echo '<style>#post-body-content .acf-fields > .acf-tab-wrap{margin-top:8px}#pageparentdiv .inside p.post-attributes-help-text{display:none}</style>';
}

add_filter( 'gettext', static function ( string $translation, string $text ): string {
	// «Σειρά» box of the instrument: say what the number does.
	if ( 'Order' === $text && is_admin() && function_exists( 'get_current_screen' ) && get_current_screen() && 'instrument' === get_current_screen()->post_type ) {
		return 'Σειρά στη συλλογή (μικρότερος αριθμός = πρώτο)';
	}
	return $translation;
}, 10, 2 );
