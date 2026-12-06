<?php
/**
 * Repository paths shared by the test suites.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Support;

/**
 * Absolute paths into the repository.
 */
final class Repo {

	/**
	 * Repository root.
	 *
	 * @return string
	 */
	public static function root(): string {
		return dirname( __DIR__, 2 );
	}

	/**
	 * Theme directory.
	 *
	 * @return string
	 */
	public static function theme(): string {
		return self::root() . '/wordpress/wp-content/themes/daniel-arella';
	}

	/**
	 * Plugin directory.
	 *
	 * @return string
	 */
	public static function plugin(): string {
		return self::root() . '/wordpress/wp-content/plugins/daniel-arella-core';
	}

	/**
	 * Static mock directory.
	 *
	 * @return string
	 */
	public static function static_mock(): string {
		return self::root() . '/static';
	}

	/**
	 * Read a file or fail loudly.
	 *
	 * @param string $path Absolute path.
	 * @return string
	 */
	public static function read( string $path ): string {
		$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local test fixture.
		if ( false === $contents ) {
			throw new \RuntimeException( 'Cannot read ' . $path );
		}
		return $contents;
	}
}
