<?php
/**
 * Bootstrap for the wp-phpunit suite (composer test:wp, local only).
 *
 * Loads the domain plugin before WordPress runs and activates the theme,
 * so every test sees the site as the bench serves it.
 *
 * @package Daniel_Arella
 */

require dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require dirname( __DIR__ ) . '/Support/Repo.php';
require dirname( __DIR__ ) . '/Support/Plugin_Bench.php';

putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_putenv -- wp-phpunit reads its config path from the environment.

$da_tests_dir = (string) getenv( 'WP_PHPUNIT__DIR' );

require $da_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function (): void {
		require WP_CONTENT_DIR . '/plugins/daniel-arella-core/daniel-arella-core.php';
	}
);

tests_add_filter(
	'setup_theme',
	static function (): void {
		if ( 'daniel-arella' !== get_stylesheet() ) {
			switch_theme( 'daniel-arella' );
		}
	}
);

require $da_tests_dir . '/includes/bootstrap.php';
