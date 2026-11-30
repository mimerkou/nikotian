<?php
/**
 * Elementor (free) on top of this theme — the theme takes the place of Hello Elementor.
 *
 *  - One widget per section of the demo (sections/*.json), in the «Νικοτιάν» category. The design is locked:
 *    Robert changes texts and photographs, sees them live in the editor, and can reorder or hide sections.
 *  - Every text field has a Greek and an English version (tabs ΕΛ / EN). In the editor both languages are
 *    rendered and a ΕΛ | EN switch in the preview shows one or the other.
 *  - The five pages are prepared with their sections once (nk_elementor_build_pages); Robert's edits are never
 *    overwritten.
 *  - On the public site Elementor loads none of its CSS, JS or fonts: the sections use the demo's files only.
 *  - Elementor's own widgets are hidden from the panel (their styles are not loaded on the site).
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

/** Sections version: raise it when sections/*.json changes in a way that needs pages to be rebuilt. */
const NK_SECTIONS_VERSION = '1';

/** True inside the Elementor editor or its preview (both languages are rendered there). */
function nk_elementor_editing(): bool {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$p = \Elementor\Plugin::$instance;
	return ( isset( $p->preview ) && $p->preview->is_preview_mode() ) || ( isset( $p->editor ) && $p->editor->is_edit_mode() );
}

add_action( 'elementor/elements/categories_registered', static function ( $manager ): void {
	$manager->add_category(
		'nikotian',
		array(
			'title' => 'Νικοτιάν',
			'icon'  => 'eicon-folder',
		)
	);
} );

add_action( 'elementor/widgets/register', static function ( $manager ): void {
	require_once NK_DIR . '/inc/elementor-widget.php';
	foreach ( array_keys( nk_section_pages() ) as $page ) {
		foreach ( nk_page_sections( $page )['sections'] as $def ) {
			$manager->register( new NK_Section_Widget( array(), array( 'nk_section' => $def['id'] ) ) );
		}
	}
} );

/* ---------- Pages prepared with their sections ---------- */

function nk_elementor_build_pages(): array {
	$built = array();
	if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
		return $built;
	}
	foreach ( nk_section_pages() as $page => $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $post || get_post_meta( $post->ID, '_elementor_data', true ) ) {
			continue;
		}
		$widgets = array();
		foreach ( nk_page_sections( $page )['sections'] as $def ) {
			$widgets[] = array(
				'id'         => substr( md5( 'w' . $def['id'] ), 0, 7 ),
				'elType'     => 'widget',
				'widgetType' => 'nk-' . $def['id'],
				'settings'   => new stdClass(),
				'elements'   => array(),
			);
		}
		$data = array(
			array(
				'id'       => substr( md5( 'c' . $page ), 0, 7 ),
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(
					'content_width' => 'full',
					'flex_gap'      => array(
						'column'   => '0',
						'row'      => '0',
						'isLinked' => true,
						'unit'     => 'px',
						'size'     => 0,
					),
					'padding'       => array(
						'unit'     => 'px',
						'top'      => '0',
						'right'    => '0',
						'bottom'   => '0',
						'left'     => '0',
						'isLinked' => true,
					),
				),
				'elements' => $widgets,
			),
		);
		update_post_meta( $post->ID, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post->ID, '_elementor_template_type', 'wp-page' );
		update_post_meta( $post->ID, '_elementor_version', ELEMENTOR_VERSION );
		update_post_meta( $post->ID, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		$built[] = $slug;
	}
	if ( $built && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $built;
}

add_action( 'admin_init', static function (): void {
	if ( ! defined( 'ELEMENTOR_VERSION' ) || get_option( 'nk_elementor_pages' ) === NK_SECTIONS_VERSION || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	nk_elementor_build_pages();
	update_option( 'nk_elementor_pages', NK_SECTIONS_VERSION, false );
} );

// Elementor setup defaults that suit this theme (no Google Fonts, no font icons, no default colours/fonts).
add_action( 'admin_init', static function (): void {
	if ( ! defined( 'ELEMENTOR_VERSION' ) || '2' === get_option( 'nk_elementor_setup' ) ) {
		return;
	}
	update_option( 'elementor_google_font', '0' );
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_font_display', 'swap' );
	update_option( 'elementor_onboarded', true );
	update_option( 'elementor_meta_generator_tag', '1' );          // no «generator» meta tag
	update_option( 'elementor_lazy_load_background_images', '0' ); // no inline CSS for container backgrounds
	update_option( 'nk_elementor_setup', '2', false );
} );

/* ---------- Public site: none of Elementor's assets ---------- */

function nk_strip_elementor_assets(): void {
	if ( nk_elementor_editing() ) {
		return;
	}
	$match = static fn( string $h ): bool => (bool) preg_match( '/^(elementor|e-|eicons|swiper|font-awesome|google-fonts|e_|elementor-gf|base-(desktop|mobile|tablet|laptop|widescreen|mobile_extra|tablet_extra)$)/', $h );
	foreach ( wp_styles()->queue as $h ) {
		if ( $match( $h ) ) {
			wp_dequeue_style( $h );
		}
	}
	foreach ( wp_scripts()->queue as $h ) {
		if ( $match( $h ) || 'jquery' === $h ) {
			wp_dequeue_script( $h );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'nk_strip_elementor_assets', 9999 );
add_action( 'wp_print_styles', 'nk_strip_elementor_assets', 1 );
add_action( 'wp_print_footer_scripts', 'nk_strip_elementor_assets', 1 );
add_action( 'wp_footer', 'nk_strip_elementor_assets', 1 );
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );


// Elementor's wrappers around the sections take no space: the sections sit in <main> as in the demo.
add_action( 'wp_head', static function (): void {
	if ( ! nk_is_elementor_page() || nk_elementor_editing() ) {
		return;
	}
	echo '<style>#main>.elementor,#main .e-con,#main .e-con-inner,#main .elementor-element{display:contents}</style>' . "\n";
}, 7 );

/* ---------- Editor ---------- */

// Preview: both languages rendered; the ΕΛ | EN switch; everything visible without waiting for scroll reveals.
add_action( 'wp_enqueue_scripts', static function (): void {
	if ( ! nk_elementor_editing() ) {
		return;
	}
	wp_register_style( 'nk-editor-preview', false, array(), NK_VERSION );
	wp_enqueue_style( 'nk-editor-preview' );
	wp_add_inline_style(
		'nk-editor-preview',
		'.nk-ed{display:contents}body:not(.nk-preview-en) .nk-ed--en,body.nk-preview-en .nk-ed--el{display:none}'
		. '[data-reveal]{opacity:1!important;transform:none!important;transition:none!important}[data-route]{--progress:1}'
		. '#main .e-con{padding:0!important;gap:0!important;max-width:none!important;--padding-top:0;--padding-bottom:0;--padding-left:0;--padding-right:0}'
		. '#main .elementor-widget{width:100%}'
		. '.nk-lang-switch{position:fixed;left:16px;bottom:16px;z-index:99999;display:flex;border:1px solid #1f1d1b;background:#fff;font:600 13px/1 system-ui,sans-serif;box-shadow:0 2px 10px rgba(0,0,0,.18)}'
		. '.nk-lang-switch button{all:unset;cursor:pointer;padding:9px 14px;color:#1f1d1b}.nk-lang-switch button[aria-pressed="true"]{background:#1f1d1b;color:#fff}'
	);
	wp_register_script( 'nk-editor-preview', false, array(), NK_VERSION, true );
	wp_enqueue_script( 'nk-editor-preview' );
	wp_add_inline_script(
		'nk-editor-preview',
		"(()=>{const k='nkPreviewLang';let l='el';try{l=localStorage.getItem(k)||'el'}catch(e){}"
		. "const b=document.createElement('div');b.className='nk-lang-switch';b.setAttribute('role','group');b.setAttribute('aria-label','Γλώσσα προεπισκόπησης');"
		. "b.innerHTML='<button type=\"button\" data-l=\"el\">ΕΛ</button><button type=\"button\" data-l=\"en\">EN</button>';"
		. "const set=(v)=>{l=v;document.body.classList.toggle('nk-preview-en',v==='en');b.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',String(x.dataset.l===v)));try{localStorage.setItem(k,v)}catch(e){}};"
		. "b.addEventListener('click',e=>{const x=e.target.closest('button');if(x)set(x.dataset.l)});document.body.appendChild(b);set(l);})();"
	);
}, 30 );

// Panel: only the Νικοτιάν widgets (Elementor's own widgets have no styles on this site).
add_action( 'elementor/editor/after_enqueue_styles', static function (): void {
	wp_register_style( 'nk-editor-panel', false, array(), NK_VERSION );
	wp_enqueue_style( 'nk-editor-panel' );
	wp_add_inline_style(
		'nk-editor-panel',
		'#elementor-panel-categories>.elementor-panel-category:not(#elementor-panel-category-nikotian){display:none}'
		. '#elementor-panel-category-nikotian{order:-1}'
		. '.elementor-control.nk-help .elementor-control-raw-html{font-size:12px;line-height:1.5;color:#555}'
	);
} );
