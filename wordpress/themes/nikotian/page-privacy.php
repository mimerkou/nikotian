<?php
/**
 * privacy — the demo page, section by section (sections/privacy.json). Built with Elementor: Robert edits the
 * texts and photographs of each section in Greek and English; otherwise the demo content is shown.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'legal', true );
nk_section_page_head( 'privacy' );
get_header();
nk_section_page_content( 'privacy' );
get_footer();
