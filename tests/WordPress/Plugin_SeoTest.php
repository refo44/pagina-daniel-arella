<?php
/**
 * First-party SEO: the plugin builds the document, the theme prints it.
 *
 * @package Daniel_Arella
 */

/**
 * SEO document and head output.
 */
final class Plugin_SeoTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * The bench permalink structure.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->da_pretty_routes();
		update_option( 'blog_public', '1' );
	}

	/**
	 * Book single: mock title pattern, default description, canonical, article.
	 */
	public function test_book_document(): void {
		$book = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Al fondo de la transparencia',
				'post_name'   => 'al-fondo-de-la-transparencia',
				'post_status' => 'publish',
			)
		);
		$this->go_to( get_permalink( $book ) );
		$doc = da_core_seo_document();
		$this->assertSame( 'Al fondo de la transparencia | Daniel Arella', $doc['title'] );
		$this->assertSame( 'Ficha editorial del libro Al fondo de la transparencia, de Daniel Arella.', $doc['description'] );
		$this->assertSame( home_url( '/book/al-fondo-de-la-transparencia/' ), $doc['canonical'] );
		$this->assertSame( 'index, follow, max-image-preview:large', $doc['robots'] );
		$this->assertSame( 'article', $doc['og']['og:type'] );
		$this->assertSame( 'es_VE', $doc['og']['og:locale'] );
	}

	/**
	 * Archive and front documents use the mock's copy.
	 */
	public function test_archive_and_front_documents(): void {
		$this->go_to( home_url( '/poem/' ) );
		$doc = da_core_seo_document();
		$this->assertSame( 'Poemas | Daniel Arella', $doc['title'] );
		$this->assertSame( 'Archivo de poemas de Daniel Arella.', $doc['description'] );
		$this->assertSame( home_url( '/poem/' ), $doc['canonical'] );

		$this->go_to( home_url( '/blog/' ) );
		$doc = da_core_seo_document();
		$this->assertSame( 'Blog | Daniel Arella', $doc['title'] );
		$this->assertSame( home_url( '/blog/' ), $doc['canonical'] );

		$this->go_to( home_url( '/' ) );
		$doc = da_core_seo_document();
		$this->assertSame( 'Daniel Arella', $doc['title'] );
		$this->assertSame( 'Biblioteca viva de la obra de Daniel Arella: poemas, ensayos, libros, relatos y talleres.', $doc['description'] );
		$this->assertSame( home_url( '/' ), $doc['canonical'] );
	}

	/**
	 * A 404 is not indexed and has no canonical.
	 */
	public function test_not_found_document(): void {
		$this->go_to( home_url( '/no-existe/' ) );
		$doc = da_core_seo_document();
		$this->assertSame( '404 | Daniel Arella', $doc['title'] );
		$this->assertSame( 'noindex, follow', $doc['robots'] );
		$this->assertSame( '', $doc['canonical'] );
	}

	/**
	 * A site that discourages search engines prints noindex everywhere.
	 */
	public function test_private_site_is_noindex(): void {
		update_option( 'blog_public', '0' );
		$this->go_to( home_url( '/poem/' ) );
		$this->assertSame( 'noindex, nofollow', da_core_seo_document()['robots'] );
	}

	/**
	 * The theme prints one title, one canonical, one robots and one description.
	 */
	public function test_head_prints_the_document_once(): void {
		$book = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Libro con cabecera',
				'post_status' => 'publish',
			)
		);
		$this->go_to( get_permalink( $book ) );
		// What locate_block_template() adds for a block theme at template load.
		add_action( 'wp_head', '_block_template_render_title_tag', 1 );
		$head = get_echo( 'wp_head' );
		$this->assertSame( 1, substr_count( $head, '<title>' ), $head );
		$this->assertStringContainsString( '<title>Libro con cabecera | Daniel Arella</title>', $head );
		$this->assertSame( 1, substr_count( $head, 'rel="canonical"' ) );
		$this->assertSame( 1, substr_count( $head, 'name="robots"' ) );
		$this->assertSame( 1, substr_count( $head, 'name="description"' ) );
		$this->assertStringContainsString( '<meta property="og:title" content="Libro con cabecera | Daniel Arella">', $head );
		$this->assertStringContainsString( '<meta name="twitter:card"', $head );
	}
}
