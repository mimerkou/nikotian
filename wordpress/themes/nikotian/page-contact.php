<?php
/**
 * contact — the demo page, section by section (sections/contact.json). Built with Elementor: Robert edits the
 * texts and photographs of each section in Greek and English; otherwise the demo content is shown.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

nk_page_assets( 'contact', true );
nk_section_page_head( 'contact' );
get_header();
nk_section_page_content( 'contact' );
get_footer();
