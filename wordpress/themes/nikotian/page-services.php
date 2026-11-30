<?php
/**
 * services — the demo page, section by section (sections/services.json). Built with Elementor: Robert edits the
 * texts and photographs of each section in Greek and English; otherwise the demo content is shown.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'services', false );
nk_section_page_head( 'services' );
get_header();
nk_section_page_content( 'services' );
get_footer();
