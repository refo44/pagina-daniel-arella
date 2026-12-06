<?php
/**
 * Session 4 gate: every template of docs/16, each with header, #main and
 * footer, the blocks docs/16 section 6 asks for, and no classic PHP view.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

/**
 * Block templates and dynamic blocks of the theme (docs/16, ADR 0005, ADR 0022).
 */
final class Theme_TemplatesTest extends TestCase {

	/**
	 * Every template docs/16 section 7 lists.
	 *
	 * @return string[]
	 */
	private static function template_names(): array {
		return array(
			'index',
			'front-page',
			'page',
			'page-archivo',
			'page-sobre-el-autor',
			'page-correspondencia',
			'page-contacto',
			'page-servicios-editoriales',
			'page-prensa',
			'page-derechos',
			'page-multimedia',
			'page-galeria',
			'page-sitemap',
			'single-poem',
			'single-book',
			'single-essay',
			'single-story',
			'single-workshop',
			'single-event',
			'single',
			'archive-poem',
			'archive-book',
			'archive-essay',
			'archive-story',
			'archive-workshop',
			'archive-event',
			'home',
			'taxonomy-topic',
			'taxonomy-period',
			'taxonomy-form',
			'category',
			'tag',
			'search',
			'404',
		);
	}

	/**
	 * Template file names.
	 *
	 * @return array<string, array{string}>
	 */
	public function templates(): array {
		$out = array();
		foreach ( self::template_names() as $name ) {
			$out[ $name ] = array( $name );
		}
		return $out;
	}

	/**
	 * Read a template.
	 *
	 * @param string $name Template name without extension.
	 * @return string
	 */
	private static function template( string $name ): string {
		return Repo::read( Repo::theme() . '/templates/' . $name . '.html' );
	}

	/**
	 * The templates/ folder holds exactly the docs/16 list.
	 */
	public function test_templates_folder_matches_docs_16(): void {
		$found = array_map(
			static fn ( string $file ): string => basename( $file, '.html' ),
			glob( Repo::theme() . '/templates/*' )
		);
		$want  = self::template_names();
		sort( $found );
		sort( $want );
		$this->assertSame( $want, $found );
	}

	/**
	 * Header part, one main#main, footer part, in that order.
	 *
	 * @dataProvider templates
	 * @param string $name Template name.
	 */
	public function test_template_frame( string $name ): void {
		$html   = self::template( $name );
		$header = strpos( $html, '<!-- wp:template-part {"slug":"header","tagName":"div"} /-->' );
		$main   = strpos( $html, '<main class="' );
		$footer = strpos( $html, '<!-- wp:template-part {"slug":"footer","tagName":"div"} /-->' );

		$this->assertIsInt( $header, 'header part' );
		$this->assertIsInt( $main, 'main element' );
		$this->assertIsInt( $footer, 'footer part' );
		$this->assertTrue( $header < $main && $main < $footer, 'header, main, footer order' );
		$this->assertSame( 1, substr_count( $html, '<main ' ), 'one main' );
		$this->assertMatchesRegularExpression( '/<!-- wp:group \{"tagName":"main","anchor":"main",/', $html );
		$this->assertMatchesRegularExpression( '/<main class="[^"]*" id="main">/', $html );
		$this->assertStringNotContainsString( 'wp:navigation', $html );
		$this->assertStringNotContainsString( '[contact-form', $html, 'no stored shortcode' );
	}

	/**
	 * Page templates print the page content.
	 */
	public function test_page_templates_contain_post_content(): void {
		foreach ( self::template_names() as $name ) {
			if ( 'front-page' === $name || 'page' === $name || str_starts_with( $name, 'page-' ) ) {
				$this->assertStringContainsString( '<!-- wp:post-content ', self::template( $name ), $name );
			}
		}
	}

	/**
	 * Singles print their content; books carry editions and comments,
	 * articles carry comments.
	 */
	public function test_single_templates(): void {
		foreach ( array( 'single-poem', 'single-book', 'single-essay', 'single-story', 'single-workshop', 'single-event', 'single' ) as $name ) {
			$this->assertStringContainsString( '<!-- wp:post-content ', self::template( $name ), $name );
			$this->assertStringContainsString( '<!-- wp:danielarella/entry-header', self::template( $name ), $name );
		}
		$this->assertStringContainsString( '<!-- wp:danielarella/editions', self::template( 'single-book' ) );
		$this->assertStringContainsString( '<!-- wp:danielarella/event-meta', self::template( 'single-event' ) );
		$this->assertStringContainsString( '<!-- wp:danielarella/workshop-meta', self::template( 'single-workshop' ) );
		foreach ( array( 'single-book', 'single' ) as $name ) {
			$this->assertStringContainsString( '<!-- wp:comments {"legacy":true} /-->', self::template( $name ), $name );
			$this->assertStringContainsString( '<!-- wp:danielarella/share', self::template( $name ), $name );
		}
		foreach ( array( 'single-poem', 'single-essay', 'single-story', 'single-workshop', 'single-event' ) as $name ) {
			$this->assertStringNotContainsString( 'wp:comments', self::template( $name ), $name );
		}
		foreach ( array( 'single-poem', 'single-essay', 'single-story' ) as $name ) {
			$this->assertStringContainsString( '<!-- wp:danielarella/entry-nav', self::template( $name ), $name );
		}
	}

	/**
	 * Listings: archives, blog, taxonomies, category and tag use the listing
	 * block; the event archive is the listing, not a Page.
	 */
	public function test_listing_templates(): void {
		$layouts = array(
			'archive-poem'     => 'cards',
			'archive-book'     => 'cards',
			'archive-essay'    => 'cards',
			'archive-story'    => 'cards',
			'archive-workshop' => 'dated',
			'archive-event'    => 'dated',
			'home'             => 'blog',
			'taxonomy-topic'   => 'rows',
			'taxonomy-period'  => 'rows',
			'taxonomy-form'    => 'rows',
			'category'         => 'rows',
			'tag'              => 'rows',
			'search'           => 'rows',
			'index'            => 'rows',
		);
		foreach ( $layouts as $name => $layout ) {
			$html = self::template( $name );
			$this->assertStringContainsString( '<!-- wp:danielarella/listing {"layout":"' . $layout . '"', $html, $name );
			$this->assertStringNotContainsString( 'wp:post-content', $html, $name );
		}
	}

	/**
	 * Archivo lists through the plugin search; contact follows the content.
	 */
	public function test_archivo_and_contacto(): void {
		$archivo = self::template( 'page-archivo' );
		$this->assertStringContainsString( '<!-- wp:danielarella/listing {"layout":"archivo"} /-->', $archivo );
		$this->assertStringNotContainsString( 'wp:search', $archivo );

		$contacto = self::template( 'page-contacto' );
		$content  = strpos( $contacto, '<!-- wp:post-content ' );
		$form     = strpos( $contacto, '<!-- wp:danielarella/contact-form' );
		$this->assertIsInt( $content );
		$this->assertIsInt( $form );
		$this->assertGreaterThan( $content, $form );
	}

	/**
	 * 404 and search are not editorial routes: no Page content.
	 */
	public function test_not_found_and_search(): void {
		$this->assertStringNotContainsString( 'wp:post-content', self::template( '404' ) );
		$this->assertStringContainsString( 'Este texto no existe o fue retirado.', self::template( '404' ) );
	}

	/**
	 * Dynamic blocks are declared with block.json under the theme namespace.
	 *
	 * @return array<string, array{string}>
	 */
	public function blocks(): array {
		$out = array();
		foreach ( array( 'site-header', 'site-footer', 'archive-intro', 'listing', 'entry-header', 'entry-nav', 'share', 'editions', 'event-meta', 'workshop-meta', 'contact-form', 'chess-notation', 'chess-diagram', 'chess-exercise' ) as $slug ) {
			$out[ $slug ] = array( $slug );
		}
		return $out;
	}

	/**
	 * Block metadata.
	 *
	 * @dataProvider blocks
	 * @param string $slug Block directory.
	 */
	public function test_block_json( string $slug ): void {
		$json = json_decode( Repo::read( Repo::theme() . '/blocks/' . $slug . '/block.json' ), true );
		$this->assertIsArray( $json );
		$this->assertSame( 'danielarella/' . $slug, $json['name'] );
		$this->assertSame( 3, $json['apiVersion'] );
		$this->assertSame( 'daniel-arella', $json['textdomain'] );
		$this->assertArrayNotHasKey( 'render', $json, 'rendered by a render_callback' );
		$this->assertStringContainsString(
			"'" . $slug . "'",
			Repo::read( Repo::theme() . '/inc/blocks.php' ),
			'callback registered in inc/blocks.php'
		);
	}

	/**
	 * Chess blocks follow docs/04 section 7.
	 */
	public function test_chess_block_attributes(): void {
		$read = static fn ( string $slug ): array => json_decode( Repo::read( Repo::theme() . '/blocks/' . $slug . '/block.json' ), true );

		$this->assertSame( array( 'notation' ), array_keys( $read( 'chess-notation' )['attributes'] ) );

		$diagram = $read( 'chess-diagram' )['attributes'];
		$this->assertEqualsCanonicalizing( array( 'image', 'alt', 'caption' ), array_keys( $diagram ) );
		$this->assertArrayNotHasKey( 'default', $diagram['alt'], 'alt has no default' );

		$exercise = $read( 'chess-exercise' );
		$this->assertEqualsCanonicalizing( array( 'level', 'prompt', 'solutionNotation', 'solutionText' ), array_keys( $exercise['attributes'] ) );
		$this->assertSame( array( 'Principiante', 'Intermedio', 'Avanzado' ), $exercise['attributes']['level']['enum'] );
	}

	/**
	 * No classic PHP view anywhere a block theme would pick one up, and no
	 * PHP inside templates/ or parts/.
	 */
	public function test_no_forbidden_php_view(): void {
		$forbidden = '/^(front-page|index|home|header|footer|page|page-.+|single|single-.+|archive|archive-.+|search|404|taxonomy-.+|category|tag|author|date|attachment)\.php$/';
		$found     = array();
		foreach ( glob( Repo::theme() . '/*.php' ) as $file ) {
			if ( preg_match( $forbidden, basename( $file ) ) ) {
				$found[] = basename( $file );
			}
		}
		$this->assertSame( array(), $found );
		$this->assertSame( array(), glob( Repo::theme() . '/templates/*.php' ) );
		$this->assertSame( array(), glob( Repo::theme() . '/parts/*.php' ) );
	}

	/**
	 * No Customizer: the theme registers no customize_register callback.
	 */
	public function test_no_customizer(): void {
		foreach ( glob( Repo::theme() . '/{functions.php,inc/*.php}', GLOB_BRACE ) as $file ) {
			$this->assertStringNotContainsString( 'customize_register', Repo::read( $file ), basename( $file ) );
		}
	}
}
