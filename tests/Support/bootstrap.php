<?php
/**
 * Unit suite bootstrap: dummy ABSPATH, no WordPress boot.
 *
 * Lives in Support/ so PHPUnit does not collect it as a test.
 *
 * @package Daniel_Arella
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', sys_get_temp_dir() . '/' );
}

require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require_once __DIR__ . '/Repo.php';
