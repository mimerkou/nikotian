<?php
/**
 * Nikotian theme bootstrap.
 *
 * Stage 1 (skeleton): languages (/en/), business details, assets, header/footer, clean <head>,
 * and the one-time site setup on activation (pages, front page, permalinks).
 * Stage 2 (catalogue): instruments (CPT + fields), collection pages, instrument pages, WebP, demo import.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

define( 'NK_VERSION', '0.2.0' );
define( 'NK_DIR', get_template_directory() );
define( 'NK_URI', get_template_directory_uri() );

require NK_DIR . '/inc/i18n.php';
require NK_DIR . '/inc/business.php';
require NK_DIR . '/inc/setup.php';
require NK_DIR . '/inc/assets.php';
require NK_DIR . '/inc/template-tags.php';
require NK_DIR . '/inc/images.php';
require NK_DIR . '/inc/catalog.php';
require NK_DIR . '/inc/fields.php';
require NK_DIR . '/inc/import.php';
require NK_DIR . '/inc/activation.php';
