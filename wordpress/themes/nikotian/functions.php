<?php
/**
 * Nikotian theme bootstrap.
 *
 * Stage 1 (skeleton): languages (/en/), business details, assets, header/footer, clean <head>,
 * and the one-time site setup on activation (pages, front page, permalinks).
 * Stage 2 (catalogue): instruments (CPT + fields), collection pages, instrument pages, WebP, demo import.
 * Stage 3 (pages): the demo's sections as Elementor widgets (Greek + English), page templates, contact form.
 * Stage 4–5: 301 map from Joomla, 404/410, SEO tags, JSON-LD, sitemap, business details page.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

define( 'NK_VERSION', '0.4.1' );
define( 'NK_DIR', get_template_directory() );
define( 'NK_URI', get_template_directory_uri() );

require NK_DIR . '/inc/i18n.php';
require NK_DIR . '/inc/business.php';
require NK_DIR . '/inc/business-settings.php';
require NK_DIR . '/inc/setup.php';
require NK_DIR . '/inc/assets.php';
require NK_DIR . '/inc/template-tags.php';
require NK_DIR . '/inc/images.php';
require NK_DIR . '/inc/catalog.php';
require NK_DIR . '/inc/fields.php';
require NK_DIR . '/inc/import.php';
require NK_DIR . '/inc/sections.php';
require NK_DIR . '/inc/contact.php';
require NK_DIR . '/inc/elementor.php';
require NK_DIR . '/inc/legacy.php';
require NK_DIR . '/inc/seo.php';
require NK_DIR . '/inc/activation.php';
