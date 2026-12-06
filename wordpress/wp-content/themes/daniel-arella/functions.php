<?php
/**
 * Daniel Arella block theme.
 *
 * Presentation only. Content types, fields, import, SEO data and llms.txt
 * live in the daniel-arella-core plugin.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

define( 'DANIEL_ARELLA_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'DANIEL_ARELLA_DIR', __DIR__ );

require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/navigation.php';
require_once __DIR__ . '/inc/content.php';
require_once __DIR__ . '/inc/texturize.php';
require_once __DIR__ . '/inc/render-listing.php';
require_once __DIR__ . '/inc/render-entry.php';
require_once __DIR__ . '/inc/render-chess.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/head.php';
