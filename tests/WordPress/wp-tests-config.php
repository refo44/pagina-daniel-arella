<?php
/**
 * wp-phpunit configuration for the ephemeral harness (tools/run-phpunit-wp.sh).
 *
 * Runs inside the wpcli container of the da-wp-phpunit compose project:
 * core lives at /var/www/html, the repo at /repo. Database credentials come
 * from the container environment (tools/wp-tests.env). Tables use the
 * wptests_ prefix and are dropped and reinstalled on every run.
 *
 * @package Daniel_Arella
 */

define( 'ABSPATH', '/var/www/html/' );

define( 'DB_NAME', (string) getenv( 'WORDPRESS_DB_NAME' ) );
define( 'DB_USER', (string) getenv( 'WORDPRESS_DB_USER' ) );
define( 'DB_PASSWORD', (string) getenv( 'WORDPRESS_DB_PASSWORD' ) );
define( 'DB_HOST', (string) getenv( 'WORDPRESS_DB_HOST' ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'WP_TESTS_DOMAIN', '127.0.0.1:8093' );
define( 'WP_TESTS_EMAIL', 'admin@localhost.test' );
define( 'WP_TESTS_TITLE', 'Daniel Arella' );
define( 'WP_PHP_BINARY', 'php' );
define( 'WP_DEFAULT_THEME', 'daniel-arella' );
define( 'WPLANG', '' );
define( 'WP_DEBUG', true );

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', dirname( __DIR__, 2 ) . '/vendor/yoast/phpunit-polyfills' );

$table_prefix = 'wptests_'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
