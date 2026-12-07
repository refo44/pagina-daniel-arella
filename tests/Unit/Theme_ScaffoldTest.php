<?php
/**
 * The theme is a block theme with no classic PHP view files.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

/**
 * Scaffold contract of the block theme (docs/16, ADR 0005).
 */
final class Theme_ScaffoldTest extends TestCase {

	/**
	 * Files a block theme needs to be recognised and to open in the Site Editor.
	 *
	 * @return array<string, array{string}>
	 */
	public function required_files(): array {
		return array(
			'style.css'            => array( 'style.css' ),
			'theme.json'           => array( 'theme.json' ),
			'functions.php'        => array( 'functions.php' ),
			'templates/index.html' => array( 'templates/index.html' ),
			'parts/header.html'    => array( 'parts/header.html' ),
			'parts/footer.html'    => array( 'parts/footer.html' ),
		);
	}

	/**
	 * Required file exists.
	 *
	 * @dataProvider required_files
	 * @param string $relative Path inside the theme.
	 */
	public function test_required_file_exists( string $relative ): void {
		$this->assertFileExists( Repo::theme() . '/' . $relative );
	}

	/**
	 * The style.css header names the theme and its text domain.
	 */
	public function test_style_header(): void {
		$css = Repo::read( Repo::theme() . '/style.css' );
		$this->assertMatchesRegularExpression( '/^\s*Theme Name:\s*Daniel Arella\s*$/m', $css );
		$this->assertMatchesRegularExpression( '/^\s*Text Domain:\s*daniel-arella\s*$/m', $css );
		$this->assertMatchesRegularExpression( '/^\s*Requires at least:\s*7\.1\s*$/m', $css );
	}

	/**
	 * No classic PHP view file may exist anywhere in the theme. Only
	 * comments.php is allowed (books and articles).
	 */
	public function test_no_classic_view_files(): void {
		$forbidden = '/^(front-page|index|home|header|footer|page|page-.+|single|single-.+|archive|archive-.+|search|404|taxonomy-.+|category|tag|author|date|attachment)\.php$/';
		$found     = array();
		foreach ( glob( Repo::theme() . '/*.php' ) as $file ) {
			if ( preg_match( $forbidden, basename( $file ) ) ) {
				$found[] = basename( $file );
			}
		}
		$this->assertSame( array(), $found, 'Classic view files found in the theme root.' );
	}

	/**
	 * Template parts are only header and footer.
	 */
	public function test_parts_are_header_and_footer_only(): void {
		$parts = array_map( 'basename', glob( Repo::theme() . '/parts/*.html' ) );
		sort( $parts );
		$this->assertSame( array( 'footer.html', 'header.html' ), $parts );
	}
}
