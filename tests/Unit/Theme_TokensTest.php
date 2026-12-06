<?php
/**
 * Brand tokens live in theme.json only, so Styles can replace them.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

/**
 * Palette, typography and layout contract of theme.json (ADR 0015).
 */
final class Theme_TokensTest extends TestCase {

	private const PALETTE = array(
		'tinta'     => '#0d1303',
		'pergamino' => '#f3e0cc',
		'terracota' => '#974319',
		'siena'     => '#802e0e',
		'castano'   => '#472015',
		'blanco'    => '#ffffff',
	);

	/**
	 * Decoded theme.json.
	 *
	 * @return array<string, mixed>
	 */
	private function theme_json(): array {
		return json_decode( Repo::read( Repo::theme() . '/theme.json' ), true, 512, JSON_THROW_ON_ERROR );
	}

	/**
	 * Every CSS file of the theme.
	 *
	 * @return array<string, string> Path => contents.
	 */
	private function theme_css(): array {
		$files    = array();
		$iterator = new \RecursiveIteratorIterator( new \RecursiveDirectoryIterator( Repo::theme(), \FilesystemIterator::SKIP_DOTS ) );
		foreach ( $iterator as $file ) {
			if ( 'css' === $file->getExtension() ) {
				$files[ $file->getPathname() ] = Repo::read( $file->getPathname() );
			}
		}
		$this->assertNotEmpty( $files );
		return $files;
	}

	/**
	 * The six palette slots, in order, with the brand values.
	 */
	public function test_palette_is_the_six_brand_slots(): void {
		$json    = $this->theme_json();
		$palette = array();
		foreach ( $json['settings']['color']['palette'] as $entry ) {
			$palette[ $entry['slug'] ] = strtolower( $entry['color'] );
		}
		$this->assertSame( self::PALETTE, $palette );
	}

	/**
	 * Custom colour and the default palette are off.
	 */
	public function test_colour_controls_are_closed(): void {
		$color = $this->theme_json()['settings']['color'];
		$this->assertFalse( $color['custom'] );
		$this->assertFalse( $color['defaultPalette'] );
	}

	/**
	 * Typography: two families with local font faces, no custom font size,
	 * Font Library left enabled.
	 */
	public function test_typography_settings(): void {
		$json       = $this->theme_json();
		$typography = $json['settings']['typography'];
		$this->assertFalse( $typography['customFontSize'] );
		$this->assertNotFalse( $typography['fontLibraryEnabled'] ?? true, 'Font Library must stay enabled.' );

		$slugs = array_column( $typography['fontFamilies'], 'slug' );
		$this->assertSame( array( 'fraunces', 'source-sans-3' ), $slugs );

		foreach ( $typography['fontFamilies'] as $family ) {
			$this->assertNotEmpty( $family['fontFace'] );
			foreach ( $family['fontFace'] as $face ) {
				foreach ( $face['src'] as $src ) {
					$this->assertStringStartsWith( 'file:./assets/fonts/', $src );
					$this->assertFileExists( Repo::theme() . '/' . substr( $src, strlen( 'file:./' ) ) );
				}
			}
		}
	}

	/**
	 * Body text, headings and links take their family from Styles.
	 */
	public function test_styles_set_families_for_text_and_headings(): void {
		$styles = $this->theme_json()['styles'];
		$this->assertSame( 'var:preset|font-family|fraunces', $styles['typography']['fontFamily'] );
		$this->assertSame( 'var:preset|font-family|fraunces', $styles['elements']['heading']['typography']['fontFamily'] );
		$this->assertSame( 'var:preset|color|pergamino', $styles['color']['background'] );
		$this->assertSame( 'var:preset|color|tinta', $styles['color']['text'] );
	}

	/**
	 * Layout and template part areas.
	 */
	public function test_layout_and_parts(): void {
		$json = $this->theme_json();
		$this->assertSame( '65ch', $json['settings']['layout']['contentSize'] );
		$this->assertSame( array( 'header', 'footer' ), array_column( $json['templateParts'], 'name' ) );
		$this->assertArrayNotHasKey( 'customTemplates', $json );
	}

	/**
	 * Theme CSS never hardcodes a brand colour or the Fraunces family.
	 */
	public function test_theme_css_has_no_brand_literals(): void {
		foreach ( $this->theme_css() as $path => $css ) {
			foreach ( self::PALETTE as $hex ) {
				$this->assertStringNotContainsStringIgnoringCase( $hex, $css, $path );
			}
			$this->assertDoesNotMatchRegularExpression( '/font-family\s*:\s*["\']?Fraunces/i', $css, $path );
			$this->assertDoesNotMatchRegularExpression( '/["\']Fraunces["\']/i', $css, $path );
			$this->assertDoesNotMatchRegularExpression( '/@font-face/i', $css, $path );
		}
	}

	/**
	 * The ITCSS brand slots read the palette presets.
	 */
	public function test_settings_map_brand_slots_to_presets(): void {
		$css   = Repo::read( Repo::theme() . '/assets/css/settings.css' );
		$index = 1;
		foreach ( array_keys( self::PALETTE ) as $slug ) {
			$this->assertStringContainsString( "--brand-{$index}: var(--wp--preset--color--{$slug});", $css );
			++$index;
		}
	}

	/**
	 * Main stylesheet imports the ITCSS layers in order.
	 */
	public function test_main_css_imports_itcss_layers_in_order(): void {
		$css = Repo::read( Repo::theme() . '/assets/css/main.css' );
		preg_match_all( '/@import url\("\.\/([a-z]+)\.css"\);/', $css, $matches );
		$this->assertSame( array( 'settings', 'generic', 'elements', 'objects', 'components', 'utilities' ), $matches[1] );
	}
}
