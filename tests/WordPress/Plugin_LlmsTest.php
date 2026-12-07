<?php
/**
 * /llms.txt served by the plugin (ADR 0024).
 *
 * @package Daniel_Arella
 */

/**
 * Curated map for agents.
 */
final class Plugin_LlmsTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * The bench permalink structure.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->da_pretty_routes();
		delete_option( 'da_core_llms_enabled' );
	}

	/**
	 * Published book named, draft book omitted, text/plain, llmstxt.org shape.
	 */
	public function test_llms_lists_published_and_omits_drafts(): void {
		self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Libro publicado',
				'post_name'   => 'libro-publicado',
				'post_status' => 'publish',
				'meta_input'  => array( '_da_seo_description' => 'Una ficha editorial.' ),
			)
		);
		self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Libro en borrador',
				'post_name'   => 'libro-en-borrador',
				'post_status' => 'draft',
			)
		);
		self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_title'  => 'Poema publicado',
				'post_name'   => 'poema-publicado',
				'post_status' => 'publish',
			)
		);
		self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Contacto',
				'post_name'   => 'contacto',
				'post_status' => 'publish',
			)
		);
		self::factory()->term->create(
			array(
				'taxonomy' => 'topic',
				'slug'     => 'ajedrez',
			)
		);

		$this->go_to( home_url( '/llms.txt' ) );
		$this->assertFalse( is_404() );
		$this->assertSame( '1', (string) get_query_var( 'da_llms' ) );

		$headers = apply_filters( 'wp_headers', array(), $GLOBALS['wp'] );
		$this->assertSame( 'text/plain; charset=utf-8', $headers['Content-Type'] );

		$body = da_core_llms_body();
		$this->assertStringStartsWith( "# Daniel Arella\n\n> Biblioteca viva de la obra de Daniel Arella: poemas, ensayos, libros, relatos y talleres.\n", $body );
		$this->assertStringContainsString( "\n## Libros\n", $body );
		$this->assertStringContainsString( '- [Libro publicado](' . home_url( '/book/libro-publicado/' ) . '): Una ficha editorial.', $body );
		$this->assertStringContainsString( '- [Poema publicado](' . home_url( '/poem/poema-publicado/' ) . ')', $body );
		$this->assertStringContainsString( '- [Contacto](' . home_url( '/contacto/' ) . ')', $body );
		$this->assertStringContainsString( "\n## Optional\n", $body );
		$this->assertStringContainsString( '(' . home_url( '/poem/' ) . ')', $body );
		$this->assertStringNotContainsString( 'Libro en borrador', $body );
		$this->assertStringNotContainsString( '/es/', $body );
		$this->assertStringNotContainsString( '/en/', $body );
		$this->assertStringNotContainsString( '/tema/', $body );
		$this->assertStringNotContainsString( 'feed', $body );

		preg_match_all( '/\]\(([^)]+)\)/', $body, $links );
		$this->assertNotEmpty( $links[1] );
		foreach ( $links[1] as $url ) {
			$this->assertStringStartsWith( home_url( '/' ), $url );
			$this->assertStringEndsWith( '/', $url, $url );
		}
	}

	/**
	 * Turned off by an administrator, the route answers 404.
	 */
	public function test_llms_off_answers_404(): void {
		update_option( 'da_core_llms_enabled', '0' );
		$this->go_to( home_url( '/llms.txt' ) );
		$this->assertTrue( is_404() );
		$this->assertSame( '', (string) get_query_var( 'da_llms' ) );
		$headers = apply_filters( 'wp_headers', array(), $GLOBALS['wp'] );
		$this->assertArrayNotHasKey( 'Content-Type', $headers );
	}

	/**
	 * The option defaults to on when absent.
	 */
	public function test_llms_on_when_option_absent(): void {
		$this->assertFalse( get_option( 'da_core_llms_enabled' ) );
		$this->assertTrue( da_core_llms_enabled() );
	}
}
