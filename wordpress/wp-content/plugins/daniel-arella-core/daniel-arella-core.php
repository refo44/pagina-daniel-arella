<?php
/**
 * Plugin Name:       Daniel Arella Core
 * Description:       Domain of the Daniel Arella site: content types, taxonomies, meta, routes, SEO data and llms.txt. Presentation lives in the daniel-arella theme.
 * Version:           0.1.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Daniel Arella
 * License:           MIT
 * Text Domain:       daniel-arella
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'DA_CORE_VERSION', '0.1.0' );
define( 'DA_CORE_FILE', __FILE__ );
define( 'DA_CORE_DIR', __DIR__ );

/*
 * Site sentence used by llms.txt and the front SEO description when the
 * tagline is empty (ADR 0024, mock index.html).
 */
define( 'DA_CORE_SITE_DESCRIPTION', 'Biblioteca viva de la obra de Daniel Arella: poemas, ensayos, libros, relatos y talleres.' );

require_once __DIR__ . '/includes/content-types.php';
require_once __DIR__ . '/includes/meta.php';
require_once __DIR__ . '/includes/comments.php';
require_once __DIR__ . '/includes/routes.php';
require_once __DIR__ . '/includes/events.php';
require_once __DIR__ . '/includes/llms.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/search.php';
require_once __DIR__ . '/includes/editor.php';
require_once __DIR__ . '/includes/install.php';
require_once __DIR__ . '/includes/migrate.php';

register_activation_hook( __FILE__, 'da_core_activate' );
register_deactivation_hook( __FILE__, 'da_core_deactivate' );
