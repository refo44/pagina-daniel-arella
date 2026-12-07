<?php
/**
 * Session 2 gate: the block theme renders the mock's header and footer and
 * keeps Global Styles, without core's navigation, block library or skip link.
 *
 * @package Daniel_Arella
 */

/**
 * Front-end behaviour of the theme inside WordPress.
 */
final class Theme_FrontTest extends WP_UnitTestCase {

	private const LEGAL_LINE = '© 2026 Daniel Arella. Derechos reservados. El contenido de este sitio (textos e imágenes) es propiedad del autor. Se permite citar fragmentos con atribución al autor.';

	public function test_active_theme_is_a_block_theme(): void {
		$this->assertSame( 'daniel-arella', get_stylesheet() );
		$this->assertTrue( wp_is_block_theme() );
	}

	public function test_global_styles_enqueued_and_block_library_not(): void {
		$this->go_to( home_url( '/' ) );
		do_action( 'wp_enqueue_scripts' );

		$this->assertTrue( wp_style_is( 'global-styles', 'enqueued' ), 'global-styles must stay' );
		$this->assertTrue( wp_style_is( 'daniel-arella', 'enqueued' ), 'theme main.css must load' );
		$this->assertFalse( wp_style_is( 'wp-block-library', 'enqueued' ), 'wp-block-library must be dequeued on the front' );
		$this->assertContains( 'global-styles', wp_styles()->registered['daniel-arella']->deps );
	}

	public function test_header_part_prints_mock_header_without_core_navigation(): void {
		$html = do_blocks( '<!-- wp:template-part {"slug":"header","tagName":"div"} /-->' );

		foreach ( array( 'site-header__brand', 'site-header__toggle', 'site-header__nav', 'site-header__list', 'site-header__list--sub' ) as $class ) {
			$this->assertStringContainsString( $class, $html, $class );
		}
		$this->assertStringContainsString( 'data-menu-toggle', $html );
		$this->assertStringContainsString( 'aria-controls="site-navigation"', $html );
		$this->assertStringNotContainsString( 'wp-block-navigation', $html );
		$this->assertSame( 2, substr_count( $html, '<ul class="site-header__list' ) );
		$this->assertStringContainsString( 'href="' . home_url( '/archivo/' ) . '"', $html );
	}

	public function test_footer_part_prints_legal_line_and_site_map(): void {
		$html = do_blocks( '<!-- wp:template-part {"slug":"footer","tagName":"div"} /-->' );

		$this->assertStringContainsString( 'class="site-footer"', $html );
		$this->assertStringContainsString( '<p>' . self::LEGAL_LINE . '</p>', $html );
		$this->assertStringContainsString( 'href="' . home_url( '/sitemap/' ) . '"', $html );
		$this->assertStringContainsString( 'Mapa del sitio', $html );
	}

	public function test_head_prints_copyright_meta(): void {
		$this->go_to( home_url( '/' ) );
		$head = get_echo( 'wp_head' );

		$this->assertStringContainsString( '<meta name="copyright" content="© 2026 Daniel Arella. Derechos reservados.">', $head );
	}

	public function test_core_skip_link_is_replaced_by_the_mock_one(): void {
		$this->assertFalse( has_action( 'wp_footer', 'the_block_template_skip_link' ) );
		$this->assertFalse( has_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' ) );

		$body = get_echo( 'wp_body_open' );
		$this->assertSame( 1, substr_count( $body, 'Saltar al contenido' ) );
		$this->assertStringContainsString( 'href="#main"', $body );
	}

	public function test_index_template_resolves_from_the_theme(): void {
		$template = get_block_template( 'daniel-arella//index' );

		$this->assertNotNull( $template );
		$this->assertStringContainsString( '"anchor":"main"', $template->content );
	}
}
