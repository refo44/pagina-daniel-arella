<?php
/**
 * Session 4 gate: block templates render the mock's markup.
 *
 * Singles of poems, essays, stories and articles switch wptexturize off for
 * the rest of the request, so they render in Theme_SingleRenderTest, one
 * process per test.
 *
 * @package Daniel_Arella
 */

/**
 * Archives, listings and theme blocks inside WordPress.
 */
final class Theme_RenderTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * The bench permalink structure.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->da_pretty_routes();
	}

	/**
	 * Every docs/16 template resolves from the theme.
	 */
	public function test_every_template_resolves_from_the_theme(): void {
		foreach ( glob( get_template_directory() . '/templates/*.html' ) as $file ) {
			$slug     = basename( $file, '.html' );
			$template = get_block_template( 'daniel-arella//' . $slug );
			$this->assertNotNull( $template, $slug );
			$this->assertSame( 'theme', $template->source, $slug );
		}
	}

	/**
	 * Poem archive: the class names of static/poem/index.html.
	 */
	public function test_poem_archive_matches_the_mock(): void {
		foreach ( array( 'Rostro de nadie', 'Carta abierta de despedida a la poesía' ) as $title ) {
			self::factory()->post->create(
				array(
					'post_type'    => 'poem',
					'post_title'   => $title,
					'post_excerpt' => 'Un poema del archivo.',
					'post_status'  => 'publish',
				)
			);
		}
		$this->go_to( home_url( '/poem/' ) );
		$this->assertTrue( is_post_type_archive( 'poem' ) );
		$page = $this->da_render_template();
		$main = $this->da_main( $page );

		$this->assertStringContainsString( 'class="site-header"', $page );
		$this->assertStringContainsString( 'class="site-footer"', $page );
		$this->assertSame( 1, substr_count( $page, '<main ' ) );
		$this->assertStringContainsString( 'id="main"', $main );

		$missing = array_diff( $this->da_classes( $this->da_static_main( 'poem/index.html' ) ), $this->da_classes( $main ) );
		$this->assertSame( array(), array_values( $missing ), 'classes of static/poem/index.html missing from /poem/' );

		$this->assertStringContainsString( '<p class="content-kicker">Archivo de poemas</p>', $main );
		$this->assertStringContainsString( '<h1>Poemas</h1>', $main );
		$this->assertStringContainsString( '<h2 class="card__title">Rostro de nadie</h2>', $main );
		$this->assertStringContainsString( '>Leer el poema</a>', $main );
	}

	/**
	 * A type archive with nothing published shows the docs/10 empty state.
	 */
	public function test_empty_archive_uses_docs_10_copy(): void {
		$this->go_to( home_url( '/story/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<h1>Relatos</h1>', $main );
		$this->assertStringContainsString( 'class="state-panel o-flow"', $main );
		$this->assertStringContainsString( 'Aún no hay textos en esta sección.', $main );
	}

	/**
	 * Events: upcoming first, then past, each in its own section; the
	 * archive is the listing block, not a Page.
	 */
	public function test_event_archive_lists_upcoming_then_past(): void {
		$next = self::factory()->post->create(
			array(
				'post_type'   => 'event',
				'post_title'  => 'Lectura futura',
				'post_status' => 'publish',
			)
		);
		$past = self::factory()->post->create(
			array(
				'post_type'   => 'event',
				'post_title'  => 'Lectura pasada',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $next, 'event_start_date', gmdate( 'Y-m-d', strtotime( '+30 days' ) ) );
		update_post_meta( $past, 'event_start_date', '2020-04-24' );

		$this->go_to( home_url( '/eventos/' ) );
		$this->assertTrue( is_post_type_archive( 'event' ) );
		$main = $this->da_main( $this->da_render_template() );

		$this->assertStringContainsString( '<h2 id="proximos-eventos">Próximos eventos</h2>', $main );
		$this->assertStringContainsString( '<h2 id="eventos-realizados">Eventos realizados</h2>', $main );
		$this->assertLessThan( strpos( $main, 'Eventos realizados' ), strpos( $main, 'Lectura futura' ) );
		$this->assertGreaterThan( strpos( $main, 'Eventos realizados' ), strpos( $main, 'Lectura pasada' ) );
		$this->assertStringContainsString( '<time datetime="2020-04-24">', $main );
		$this->assertStringContainsString( '>Abrir evento</a>', $main );

		wp_trash_post( $next );
		$this->go_to( home_url( '/eventos/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( 'No hay próximos eventos programados por ahora.', $main );
	}

	/**
	 * Workshops: an upcoming one offers the sign-up request; none upcoming
	 * shows the docs/10 copy.
	 */
	public function test_workshop_archive(): void {
		$done = self::factory()->post->create(
			array(
				'post_type'   => 'workshop',
				'post_title'  => 'Taller pasado',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $done, 'workshop_start_date', '2020-04-28' );
		$this->go_to( home_url( '/talleres/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( 'No hay talleres programados por ahora.', $main );
		$this->assertStringContainsString( '<h2 id="talleres-realizados">Talleres realizados</h2>', $main );
		$this->assertStringNotContainsString( 'Solicitar inscripción', $main );

		$next = self::factory()->post->create(
			array(
				'post_type'   => 'workshop',
				'post_title'  => 'Heteronimia salvaje',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $next, 'workshop_start_date', gmdate( 'Y-m-d', strtotime( '+30 days' ) ) );
		$this->go_to( home_url( '/talleres/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<h2 id="proximos-talleres">Próximos talleres</h2>', $main );
		$this->assertStringContainsString( 'href="' . home_url( '/contacto/?subject=Inscripci%C3%B3n%20a%20Heteronimia%20salvaje' ) . '"', $main );
	}

	/**
	 * /blog/ is the article listing with linked cards.
	 */
	public function test_blog_listing(): void {
		$post = self::factory()->post->create(
			array(
				'post_title'  => 'Desde el inframundo del lenguaje',
				'post_status' => 'publish',
			)
		);
		$this->da_static_front_page();
		$this->go_to( home_url( '/blog/' ) );
		$this->assertTrue( is_home() );
		$this->assertFalse( is_front_page() );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<ul class="card-grid card-grid--archive" role="list">', $main );
		$this->assertStringContainsString( '<a class="card__link" href="' . get_permalink( $post ) . '">', $main );
		$this->assertStringContainsString( '<h1>Blog</h1>', $main );
	}

	/**
	 * A topic lists every type in rows; a category lists articles.
	 */
	public function test_term_listings(): void {
		$topic = self::factory()->term->create(
			array(
				'taxonomy' => 'topic',
				'name'     => 'Ajedrez',
				'slug'     => 'ajedrez',
			)
		);
		$essay = self::factory()->post->create(
			array(
				'post_type'   => 'essay',
				'post_title'  => 'El grano de trigo infinito',
				'post_status' => 'publish',
			)
		);
		wp_set_object_terms( $essay, array( $topic ), 'topic' );

		$this->go_to( home_url( '/tema/ajedrez/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<p class="section-heading__eyebrow">Tema</p>', $main );
		$this->assertStringContainsString( '<h1>Ajedrez</h1>', $main );
		$this->assertStringContainsString( '<h2 class="archive-row__title">El grano de trigo infinito</h2>', $main );
		$this->assertStringContainsString( '>Leer el ensayo</a>', $main );
		$missing = array_diff( $this->da_classes( $this->da_static_main( 'tema/ajedrez/index.html' ) ), $this->da_classes( $main ) );
		$this->assertSame( array(), array_values( $missing ) );

		$category = self::factory()->category->create(
			array(
				'name' => 'Crónicas',
				'slug' => 'cronicas',
			)
		);
		self::factory()->post->create(
			array(
				'post_title'    => 'Una crónica',
				'post_status'   => 'publish',
				'post_category' => array( $category ),
			)
		);
		$this->go_to( home_url( '/category/cronicas/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<h1>Crónicas</h1>', $main );
		$this->assertStringContainsString( 'Una crónica', $main );
		$this->assertStringNotContainsString( 'El grano de trigo', $main );
	}

	/**
	 * 404 uses the docs/10 copy; search is the native fallback.
	 */
	public function test_not_found_and_search(): void {
		$this->go_to( home_url( '/no-existe/' ) );
		$this->assertTrue( is_404() );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<h1>Este texto no existe o fue retirado.</h1>', $main );
		$this->assertStringContainsString( 'href="' . home_url( '/archivo/' ) . '"', $main );

		self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_title'  => 'Rostro de nadie',
				'post_status' => 'publish',
			)
		);
		$this->go_to( home_url( '/?s=rostro' ) );
		$this->assertTrue( is_search() );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( 'Rostro de nadie', $main );
	}

	/**
	 * Render one block.
	 *
	 * @param string               $name  Block name.
	 * @param array<string, mixed> $attrs Attributes.
	 * @param string               $inner Inner blocks markup.
	 * @return string
	 */
	private function block( string $name, array $attrs = array(), string $inner = '' ): string {
		$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';
		if ( '' === $inner ) {
			return do_blocks( '<!-- wp:' . $name . $json . ' /-->' );
		}
		return do_blocks( '<!-- wp:' . $name . $json . ' -->' . $inner . '<!-- /wp:' . $name . ' -->' );
	}

	/**
	 * Chess notation and diagram (docs/04 section 7).
	 */
	public function test_chess_notation_and_diagram(): void {
		$this->assertSame( '<p class="chess-notation">1. e4 e5 2. Nf3 Nc6</p>', trim( $this->block( 'danielarella/chess-notation', array( 'notation' => '1. e4 e5 2. Nf3 Nc6' ) ) ) );
		$this->assertSame( '', trim( $this->block( 'danielarella/chess-notation' ) ) );

		$image = 'https://example.org/diagrama.png';
		$this->assertSame( '', trim( $this->block( 'danielarella/chess-diagram', array( 'image' => $image ) ) ), 'no alt, no diagram' );
		$this->assertSame(
			'',
			trim(
				$this->block(
					'danielarella/chess-diagram',
					array(
						'image' => $image,
						'alt'   => '   ',
					)
				)
			)
		);
		$this->assertSame( '', trim( $this->block( 'danielarella/chess-diagram', array( 'alt' => 'Posición' ) ) ), 'no image, no diagram' );

		$html = $this->block(
			'danielarella/chess-diagram',
			array(
				'image'   => $image,
				'alt'     => 'Rey negro en h8.',
				'caption' => 'Blancas juegan y ganan.',
			)
		);
		$this->assertStringContainsString( '<figure class="chess-diagram">', $html );
		$this->assertStringContainsString( '<img src="' . $image . '" alt="Rey negro en h8." width="480" height="480" loading="lazy">', $html );
		$this->assertStringContainsString( '<figcaption>Blancas juegan y ganan.</figcaption>', $html );
	}

	/**
	 * Chess exercise: level, prompt, nested diagram, native details.
	 */
	public function test_chess_exercise(): void {
		$diagram = '<!-- wp:danielarella/chess-diagram {"image":"https://example.org/d.png","alt":"Rey negro en h8."} /-->';
		$html    = $this->block(
			'danielarella/chess-exercise',
			array(
				'level'            => 'Intermedio',
				'prompt'           => 'Las blancas juegan y dan mate en dos.',
				'solutionNotation' => '1. Dd8+ Txd8 2. Te8#',
				'solutionText'     => 'La torre queda protegida.',
			),
			$diagram
		);
		$this->assertStringContainsString( '<div class="chess-exercise">', $html );
		$this->assertStringContainsString( '<p class="chess-exercise__level">Nivel: Intermedio</p>', $html );
		$this->assertStringContainsString( '<p class="chess-exercise__prompt">Las blancas juegan y dan mate en dos.</p>', $html );
		$this->assertStringContainsString( 'alt="Rey negro en h8."', $html );
		$this->assertStringContainsString( '<details class="chess-exercise__solution"><summary>Ver solución</summary><p class="chess-notation">1. Dd8+ Txd8 2. Te8#</p><p>La torre queda protegida.</p></details>', $html );
		$this->assertLessThan( strpos( $html, '<details' ), strpos( $html, 'chess-diagram' ) );
		$this->assertSame( '', trim( $this->block( 'danielarella/chess-exercise' ) ) );
	}

	/**
	 * Chess blocks are offered only inside essays and articles.
	 */
	public function test_chess_blocks_only_in_essay_and_post(): void {
		$chess = array( 'danielarella/chess-notation', 'danielarella/chess-diagram', 'danielarella/chess-exercise' );
		foreach ( array( 'essay', 'post' ) as $type ) {
			$context = new WP_Block_Editor_Context( array( 'post' => self::factory()->post->create_and_get( array( 'post_type' => $type ) ) ) );
			$allowed = get_allowed_block_types( $context );
			$this->assertTrue( true === $allowed || ! array_diff( $chess, (array) $allowed ), $type );
		}
		foreach ( array( 'poem', 'book', 'page' ) as $type ) {
			$context = new WP_Block_Editor_Context( array( 'post' => self::factory()->post->create_and_get( array( 'post_type' => $type ) ) ) );
			$allowed = get_allowed_block_types( $context );
			$this->assertIsArray( $allowed, $type );
			$this->assertSame( array(), array_values( array_intersect( $chess, $allowed ) ), $type );
			$this->assertContains( 'core/paragraph', $allowed, $type );
		}
	}

	/**
	 * Contact: the mock's visible form, or a mailto form once an address is
	 * set. Never a shortcode.
	 */
	public function test_contact_block(): void {
		$fallback = $this->block( 'danielarella/contact-form' );
		$this->assertStringContainsString( '<form class="form-grid" data-static-form data-success-message="Mensaje enviado.">', $fallback );
		foreach ( array( 'contact-name', 'contact-email', 'contact-subject', 'contact-message' ) as $id ) {
			$this->assertStringContainsString( 'id="' . $id . '"', $fallback );
		}
		$this->assertStringContainsString( '<button class="button" type="submit">Enviar</button>', $fallback );
		$this->assertStringNotContainsString( 'mailto:', $fallback );

		$mailto = $this->block( 'danielarella/contact-form', array( 'email' => 'contacto@example.org' ) );
		$this->assertStringContainsString( '<form class="form-grid" action="mailto:contacto@example.org" method="post" enctype="text/plain">', $mailto );
		$this->assertStringNotContainsString( 'data-static-form', $mailto );
		$this->assertStringContainsString( 'href="mailto:contacto@example.org"', $mailto );

		$this->assertStringNotContainsString( 'mailto:', $this->block( 'danielarella/contact-form', array( 'email' => 'no es correo' ) ) );
	}

	/**
	 * Blocks with no data print nothing.
	 */
	public function test_blocks_without_data_print_nothing(): void {
		$event = self::factory()->post->create_and_get(
			array(
				'post_type'   => 'event',
				'post_status' => 'publish',
			)
		);
		$book  = self::factory()->post->create_and_get(
			array(
				'post_type'   => 'book',
				'post_status' => 'publish',
			)
		);
		$this->go_to( get_permalink( $event ) );
		$this->assertSame( '', trim( $this->block( 'danielarella/event-meta' ) ) );
		$this->assertSame( '', trim( $this->block( 'danielarella/share' ) ), 'no share on a past or undated event' );
		$this->go_to( get_permalink( $book ) );
		$this->assertSame( '', trim( $this->block( 'danielarella/editions' ) ) );
		$this->go_to( home_url( '/poem/' ) );
		foreach ( array( 'entry-header', 'entry-nav', 'share', 'editions', 'event-meta', 'workshop-meta' ) as $slug ) {
			$this->assertSame( '', trim( $this->block( 'danielarella/' . $slug ) ), $slug . ' outside its single' );
		}
	}

	/**
	 * Book single: cover, editions aside, share, comments.
	 */
	public function test_book_single(): void {
		$book = self::factory()->post->create(
			array(
				'post_type'    => 'book',
				'post_title'   => 'Al fondo de la transparencia',
				'post_content' => '<!-- wp:paragraph --><p>Primer libro de poemas.</p><!-- /wp:paragraph -->',
				'post_status'  => 'publish',
			)
		);
		update_post_meta(
			$book,
			'book_editions',
			array(
				array(
					'edition_label'     => 'Primera edición',
					'edition_year'      => '2009',
					'edition_publisher' => 'Fundación Editorial El perro y la rana',
					'edition_isbn'      => '978-980-14-0000-0',
					'edition_buy_links' => array(
						array(
							'link_label'  => 'Biblioteca Nacional',
							'link_url'    => 'https://example.org/libro',
							'link_source' => 'Catálogo',
						),
					),
				),
			)
		);
		$this->go_to( get_permalink( $book ) );
		$main = $this->da_main( $this->da_render_template() );

		$this->assertStringContainsString( '<div class="wp-block-group o-container o-sidebar', $main );
		$this->assertStringContainsString( '<p class="content-kicker">Libro</p>', $main );
		$this->assertStringContainsString( '<h1>Al fondo de la transparencia</h1>', $main );
		$this->assertStringContainsString( '<aside class="content-panel o-stack">', $main );
		$this->assertStringContainsString( '<h2>Ficha bibliográfica</h2>', $main );
		$this->assertStringContainsString( 'Fundación Editorial El perro y la rana', $main );
		// The book model has no author field (docs/04): the record names
		// none, so a compilation of another author is never misattributed.
		$this->assertStringNotContainsString( 'Autor:', $main );
		$this->assertStringContainsString( 'href="https://example.org/libro"', $main );
		$this->assertStringContainsString( 'data-share', $main );
		$this->assertStringContainsString( '>Explorar libros</a>', $main );
		$this->assertStringContainsString( 'Deja un comentario', $main );
		$this->assertStringContainsString( 'Tu correo no se publicará.', $main );
		$this->assertStringContainsString( 'Publicar comentario', $main );
	}

	/**
	 * Event single: the data aside; share only while upcoming.
	 */
	public function test_event_single(): void {
		$event = self::factory()->post->create(
			array(
				'post_type'   => 'event',
				'post_title'  => 'Presentación en la FILBo',
				'post_status' => 'publish',
			)
		);
		update_post_meta( $event, 'event_start_date', '2020-04-24' );
		update_post_meta( $event, 'event_place', 'Corferias, Bogotá' );
		$this->go_to( get_permalink( $event ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<p class="content-kicker">Evento</p>', $main );
		$this->assertStringContainsString( '<h2>Datos del evento</h2>', $main );
		$this->assertStringContainsString( 'Corferias, Bogotá', $main );
		$this->assertStringContainsString( '>Volver a eventos</a>', $main );
		$this->assertStringNotContainsString( 'data-share', $main );
		$this->assertStringNotContainsString( 'comment', $main );

		update_post_meta( $event, 'event_start_date', gmdate( 'Y-m-d', strtotime( '+10 days' ) ) );
		$this->go_to( get_permalink( $event ) );
		$this->assertStringContainsString( 'data-share', $this->da_main( $this->da_render_template() ) );
	}

	/**
	 * Workshop single: finished kicker, data aside, programme PDF.
	 */
	public function test_workshop_single(): void {
		$workshop = self::factory()->post->create(
			array(
				'post_type'   => 'workshop',
				'post_title'  => 'Microficción distópica',
				'post_status' => 'publish',
			)
		);
		$pdf      = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'application/pdf',
				'file'           => 'programa.pdf',
				'post_parent'    => $workshop,
			)
		);
		update_post_meta( $workshop, 'workshop_start_date', '2025-07-07' );
		update_post_meta( $workshop, 'workshop_place', 'FILVEN, Caracas' );
		update_post_meta( $workshop, 'workshop_program_pdf', $pdf );
		$this->go_to( get_permalink( $workshop ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<p class="content-kicker">Taller finalizado</p>', $main );
		$this->assertStringContainsString( '<h2>Datos del taller</h2>', $main );
		$this->assertStringContainsString( 'FILVEN, Caracas', $main );
		$this->assertStringContainsString( '>Descargar programa (PDF)</a>', $main );
		$this->assertStringContainsString( '>Volver a talleres</a>', $main );
		$this->assertStringNotContainsString( 'data-share', $main );
	}

	/**
	 * Contacto prints the page content, then the contact block.
	 */
	public function test_contact_page_places_the_block_after_the_content(): void {
		self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_name'    => 'contacto',
				'post_title'   => 'Contacto',
				'post_content' => '<!-- wp:paragraph --><p>Para prensa, edición o lecturas.</p><!-- /wp:paragraph -->',
				'post_status'  => 'publish',
			)
		);
		$this->go_to( home_url( '/contacto/' ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertLessThan( strpos( $main, '<form class="form-grid"' ), strpos( $main, 'Para prensa, edición o lecturas.' ) );
		$this->assertStringNotContainsString( '[contact-form', $main );
	}
}
