<?php
/**
 * Header and footer are template parts that call the theme blocks.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

/**
 * Parts, blocks and the fixed footer copy (ADR 0028).
 */
final class Theme_PartsTest extends TestCase {

	public const LEGAL_LINE = '© 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor.';

	/**
	 * The header part is the site-header block, never core/navigation.
	 */
	public function test_header_part_calls_site_header_block(): void {
		$html = Repo::read( Repo::theme() . '/parts/header.html' );
		$this->assertStringContainsString( '<!-- wp:danielarella/site-header /-->', $html );
		$this->assertStringNotContainsString( 'wp:navigation', $html );
	}

	/**
	 * The footer part is the site-footer block.
	 */
	public function test_footer_part_calls_site_footer_block(): void {
		$html = Repo::read( Repo::theme() . '/parts/footer.html' );
		$this->assertStringContainsString( '<!-- wp:danielarella/site-footer /-->', $html );
	}

	/**
	 * Both blocks are declared with block.json in the theme namespace.
	 */
	public function test_blocks_have_metadata(): void {
		foreach ( array( 'site-header', 'site-footer' ) as $slug ) {
			$file = Repo::theme() . "/blocks/{$slug}/block.json";
			$this->assertFileExists( $file );
			$meta = json_decode( Repo::read( $file ), true, 512, JSON_THROW_ON_ERROR );
			$this->assertSame( "danielarella/{$slug}", $meta['name'] );
			$this->assertSame( 'daniel-arella', $meta['textdomain'] );
		}
	}

	/**
	 * The footer template prints the legal line verbatim.
	 */
	public function test_footer_template_has_the_legal_line(): void {
		$php = Repo::read( Repo::theme() . '/template-parts/footer.php' );
		$this->assertStringContainsString( self::LEGAL_LINE, $php );
	}
}
