<?php
/**
 * about — the demo page, section by section (sections/about.json). Built with Elementor: Robert edits the
 * texts and photographs of each section in Greek and English; otherwise the demo content is shown.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'about', true );
nk_section_page_head( 'about' );
get_header();
nk_section_page_content( 'about' );
get_footer();
