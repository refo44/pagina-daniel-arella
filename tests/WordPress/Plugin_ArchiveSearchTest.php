<?php
/**
 * Archivo search: a GET to /archivo/?q= queries the database (ADR 0022).
 *
 * @package Daniel_Arella
 */

/**
 * The plugin search and the Archivo listing that prints it.
 */
final class Plugin_ArchiveSearchTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * Published poem with a topic and a period.
	 *
	 * @var int
	 */
	private int $poem;

	/**
	 * Published essay without terms.
	 *
	 * @var int
	 */
	private int $essay;

	/**
	 * Published book whose title and topic would match.
	 *
	 * @var int
	 */
	private int $book;

	/**
	 * Unpublished poem whose title and topic would match.
	 *
	 * @var int
	 */
	private int $draft;

	/**
	 * A poem with a topic and a period, a book, an unpublished poem, and the
	 * other types that must stay out.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->da_pretty_routes();

		$topic  = self::factory()->term->create(
			array(
				'taxonomy' => 'topic',
				'name'     => 'Ciencia ficción',
				'slug'     => 'ciencia-ficcion',
			)
		);
		$period = self::factory()->term->create(
			array(
				'taxonomy' => 'period',
				'name'     => '2019-2024',
				'slug'     => '2019-2024',
			)
		);

		$this->poem  = self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_title'  => 'Rostro de nadie',
				'post_status' => 'publish',
			)
		);
		$this->essay = self::factory()->post->create(
			array(
				'post_type'   => 'essay',
				'post_title'  => 'El grano de trigo infinito',
				'post_status' => 'publish',
			)
		);
		$this->book  = self::factory()->post->create(
			array(
				'post_type'   => 'book',
				'post_title'  => 'Rostro de nadie: libro de ciencia ficción',
				'post_status' => 'publish',
			)
		);
		$this->draft = self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_title'  => 'Rostro borrador',
				'post_status' => 'draft',
			)
		);
		foreach ( array( $this->poem, $this->book, $this->draft ) as $id ) {
			wp_set_object_terms( $id, array( $topic ), 'topic' );
		}
		wp_set_object_terms( $this->poem, array( $period ), 'period' );

		foreach ( array( 'workshop', 'event', 'page' ) as $type ) {
			self::factory()->post->create(
				array(
					'post_type'   => $type,
					'post_title'  => 'Rostro de nadie en ' . $type,
					'post_status' => 'publish',
				)
			);
		}
	}

	/**
	 * IDs a search returns.
	 *
	 * @param string $q Query.
	 * @return int[]
	 */
	private function ids( string $q ): array {
		$ids = wp_list_pluck( da_core_archive_search( $q )->posts, 'ID' );
		sort( $ids );
		return array_map( 'intval', $ids );
	}

	/**
	 * Case 1: a query matches the title or a topic or period name, without
	 * accents or case, and only in the published corpus.
	 */
	public function test_query_matches_title_or_terms(): void {
		$this->assertSame( array( $this->poem ), $this->ids( 'rostro' ) );
		$this->assertSame( array( $this->poem ), $this->ids( 'ciencia ficcion' ) );
		$this->assertSame( array( $this->poem ), $this->ids( 'CIENCIA FICCIÓN' ) );
		$this->assertSame( array( $this->poem ), $this->ids( '2019-2024' ) );
		$this->assertSame( array( $this->poem ), $this->ids( 'nadie ciencia' ) );
		$this->assertSame( array( $this->essay ), $this->ids( 'Grano de TRIGO' ) );
	}

	/**
	 * Case 2: an empty query lists the published corpus and nothing else.
	 */
	public function test_empty_query_lists_the_corpus(): void {
		$post = self::factory()->post->create(
			array(
				'post_title'  => 'Una nota del blog',
				'post_status' => 'publish',
			)
		);
		$want = array( $this->poem, $this->essay, $post );
		sort( $want );
		$this->assertSame( $want, $this->ids( '' ) );
		$this->assertSame( $want, $this->ids( '   ' ) );
	}

	/**
	 * Case 3: no match returns nothing.
	 */
	public function test_no_match_is_empty(): void {
		$this->assertSame( array(), $this->ids( 'zzzz' ) );
	}

	/**
	 * /archivo/?q= renders the plugin's results through the listing block,
	 * and the docs/10 empty copy when nothing matches. No /?s= form.
	 */
	public function test_archivo_page_renders_the_search(): void {
		self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'archivo',
				'post_title'  => 'Archivo',
				'post_status' => 'publish',
			)
		);

		$this->go_to( home_url( '/archivo/?q=rostro' ) );
		$this->assertTrue( is_page( 'archivo' ) );
		$this->assertSame( 'rostro', get_query_var( 'q' ) );
		$html = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<div class="o-container archive-list">', $html );
		$this->assertStringContainsString( '<h2 class="archive-row__title">Rostro de nadie</h2>', $html );
		$this->assertStringContainsString( 'href="' . get_permalink( $this->poem ) . '"', $html );
		$this->assertStringNotContainsString( 'Rostro borrador', $html );
		$this->assertStringNotContainsString( 'libro de ciencia', $html );
		$this->assertStringNotContainsString( 'name="s"', $html );
		$this->assertStringNotContainsString( 'No hay textos que coincidan con la búsqueda.', $html );

		$this->go_to( home_url( '/archivo/?q=zzzz' ) );
		$html = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( 'No hay textos que coincidan con la búsqueda.', $html );
		$this->assertStringContainsString( '<a class="button" href="' . home_url( '/archivo/' ) . '">Explorar archivo</a>', $html );
		$this->assertStringNotContainsString( 'archive-row', $html );

		$this->go_to( home_url( '/archivo/' ) );
		$html = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( 'Rostro de nadie', $html );
		$this->assertStringContainsString( 'El grano de trigo infinito', $html );
		$this->assertStringNotContainsString( 'libro de ciencia', $html );
	}
}
