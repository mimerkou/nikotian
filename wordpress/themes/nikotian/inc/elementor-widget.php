<?php
/**
 * The Elementor widget of a demo section. One class for all sections: the section id comes with the widget's
 * default args (registration) and travels to every instance Elementor creates from it.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class NK_Section_Widget extends Widget_Base {

	/** Section id, e.g. 'about-3'. */
	private string $nk_id = '';

	public function __construct( $data = array(), $args = null ) {
		// Set before the parent constructor, which already asks for the name.
		$this->nk_id = (string) ( $args['nk_section'] ?? '' );
		if ( '' === $this->nk_id && ! empty( $data['widgetType'] ) ) {
			$this->nk_id = substr( (string) $data['widgetType'], 3 );
		}
		parent::__construct( $data, $args );
	}

	private function def(): array {
		return nk_section_def( $this->nk_id ) ?? array(
			'id'       => $this->nk_id,
			'title'    => $this->nk_id,
			'template' => '',
			'fields'   => array(),
			'fixed'    => array(),
		);
	}

	public function get_name() {
		return 'nk-' . $this->nk_id;
	}

	public function get_title() {
		return $this->def()['title'];
	}

	public function get_icon() {
		return 'eicon-section';
	}

	public function get_categories() {
		return array( 'nikotian' );
	}

	public function get_keywords() {
		return array( 'nikotian', 'νικοτιάν', preg_replace( '/-\d+$/', '', $this->nk_id ) );
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	public function show_in_panel() {
		return true;
	}

	protected function register_controls() {
		$def    = $this->def();
		$texts  = array_values( array_filter( $def['fields'], static fn( $f ) => 'image' !== $f['type'] ) );
		$images = array_values( array_filter( $def['fields'], static fn( $f ) => 'image' === $f['type'] ) );

		if ( $texts ) {
			$this->start_controls_section(
				'nk_texts',
				array(
					'label' => 'Κείμενα',
					'tab'   => Controls_Manager::TAB_CONTENT,
				)
			);
			$this->add_control(
				'nk_help',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => 'Ελληνικά στην καρτέλα <b>ΕΛ</b>, αγγλικά στην καρτέλα <b>EN</b>. Στην προεπισκόπηση, ο διακόπτης <b>ΕΛ | EN</b> κάτω αριστερά δείχνει την κάθε γλώσσα.<br><br>Γράψτε <b>*λέξεις*</b> για πλάγια (όπως στους τίτλους), <b>**λέξεις**</b> για έντονα. Νέα γραμμή = αλλαγή γραμμής. Αν σβήσετε ένα κείμενο εντελώς, επανέρχεται το αρχικό.',
					'content_classes' => 'nk-help',
					'classes'         => 'nk-help',
				)
			);
			foreach ( $texts as $f ) {
				if ( ! empty( $f['shared'] ) ) {
					$this->add_control( $f['k'], $this->text_control( $f, $f['label'] . ' (ίδιο στα ΕΛ και EN)', $f['value'] ) );
				}
			}
			$this->start_controls_tabs( 'nk_lang_tabs' );
			foreach ( array( 'el' => 'ΕΛ', 'en' => 'EN' ) as $lang => $tab ) {
				$this->start_controls_tab( 'nk_tab_' . $lang, array( 'label' => $tab ) );
				foreach ( $texts as $f ) {
					if ( empty( $f['shared'] ) ) {
						$this->add_control( $f['k'] . '_' . $lang, $this->text_control( $f, $f['label'], $f[ $lang ] ) );
					}
				}
				$this->end_controls_tab();
			}
			$this->end_controls_tabs();
			$this->end_controls_section();
		}

		if ( $images ) {
			$this->start_controls_section(
				'nk_photos',
				array(
					'label' => 'Φωτογραφίες',
					'tab'   => Controls_Manager::TAB_CONTENT,
				)
			);
			foreach ( $images as $n => $f ) {
				if ( $n ) {
					$this->add_control( $f['k'] . '_hr', array( 'type' => Controls_Manager::DIVIDER ) );
				}
				$this->add_control(
					$f['k'],
					array(
						'label'       => $f['label'],
						'type'        => Controls_Manager::MEDIA,
						'media_types' => array( 'image' ),
						'default'     => array(
							'url' => NK_URI . '/assets/' . $f['src'],
							'id'  => '',
						),
						'description' => 'JPEG. Οι εκδόσεις WebP φτιάχνονται αυτόματα.',
					)
				);
				$this->add_control(
					$f['k'] . '_alt_el',
					array(
						'label'       => 'Εναλλακτικό κείμενο (ΕΛ)',
						'type'        => Controls_Manager::TEXT,
						'label_block' => true,
						'ai'          => array( 'active' => false ),
						'default'     => $f['alt_el'],
					)
				);
				$this->add_control(
					$f['k'] . '_alt_en',
					array(
						'label'       => 'Εναλλακτικό κείμενο (EN)',
						'type'        => Controls_Manager::TEXT,
						'label_block' => true,
						'ai'          => array( 'active' => false ),
						'default'     => $f['alt_en'],
					)
				);
			}
			$this->end_controls_section();
		}
	}

	private function text_control( array $f, string $label, string $default ): array {
		return array(
			'label'       => $label,
			'type'        => 'textarea' === $f['type'] ? Controls_Manager::TEXTAREA : Controls_Manager::TEXT,
			'rows'        => max( 3, min( 10, (int) ceil( mb_strlen( $default ) / 45 ) ) ),
			'label_block' => true,
			'default'     => $default,
			'dynamic'     => array( 'active' => false ),
			'ai'          => array( 'active' => false ),
		);
	}

	protected function render() {
		$def      = $this->def();
		$settings = (array) $this->get_settings_for_display();
		if ( nk_elementor_editing() ) {
			// Both languages, the preview's ΕΛ | EN switch shows one.
			echo '<div class="nk-ed nk-ed--el">' . nk_section_render( $def, $settings, 'el' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<div class="nk-ed nk-ed--en" lang="en">' . nk_section_render( $def, $settings, 'en' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}
		echo nk_section_render( $def, $settings, nk_lang() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- demo template, fields escaped in nk_inline()
	}
}
