<?php
/**
 * Home page — the demo's index.html, section by section (sections/home.json). The header starts transparent over
 * the hero, as in the demo. Built with Elementor: Robert edits texts and photographs in Greek and English.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'nk_header_transparent', '__return_true' );
nk_section_page_head( 'home' );
get_header();
nk_section_page_content( 'home' );
get_footer();
