<?php
/**
 * The payload extractor reads only the main element of static/.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__, 2 ) . '/tools/extract-payload.php';

/**
 * Session 5 gate: one poem, one book, one event and the home page.
 */
final class Tools_ExtractPayloadTest extends TestCase {

	/**
	 * Extract one static file.
	 *
	 * @param string $relative Path under static/.
	 * @return array<string, mixed>
	 */
	private function item( string $relative ): array {
		$item = \extract_payload_item( Repo::static_mock(), $relative );
		$this->assertIsArray( $item, $relative );
		return $item;
	}

	/**
	 * Markup the templates own never reaches the payload.
	 *
	 * @param string $html Extracted HTML.
	 */
	private function assert_no_chrome( string $html ): void {
		foreach ( array( '<main', '<header', '<footer', '<nav', '<script', '<template', 'data-route', 'site-header', 'site-footer' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
		$this->assertDoesNotMatchRegularExpression( '/href="(?!https?:|mailto:|tel:|#)[^"\/][^"]*"/', $html, 'Every internal link is root-relative.' );
		$this->assertDoesNotMatchRegularExpression( '/href="\/[^"]*\.html"/', $html, 'No .html route survives.' );
	}

	/**
	 * Source keys, types and routes.
	 */
	public function test_keys(): void {
		$cases = array(
			'index.html'                               => array( 'page:inicio', 'page', 'inicio', '/' ),
			'poem/la-puerta-oculta-del-sol.html'       => array( 'poem:la-puerta-oculta-del-sol', 'poem', 'la-puerta-oculta-del-sol', '/poem/la-puerta-oculta-del-sol/' ),
			'book/al-fondo-de-la-transparencia.html'   => array( 'book:al-fondo-de-la-transparencia', 'book', 'al-fondo-de-la-transparencia', '/book/al-fondo-de-la-transparencia/' ),
			'essay/la-leyenda-del-grano-de-trigo.html' => array( 'essay:la-leyenda-del-grano-de-trigo', 'essay', 'la-leyenda-del-grano-de-trigo', '/essay/la-leyenda-del-grano-de-trigo/' ),
			'eventos/poesia-sci-fi.html'               => array( 'event:poesia-sci-fi', 'event', 'poesia-sci-fi', '/eventos/poesia-sci-fi/' ),
			'talleres/heteronimia-salvaje.html'        => array( 'workshop:heteronimia-salvaje', 'workshop', 'heteronimia-salvaje', '/talleres/heteronimia-salvaje/' ),
			'blog/la-clavada-en-ajedrez/index.html'    => array( 'post:la-clavada-en-ajedrez', 'post', 'la-clavada-en-ajedrez', '/blog/la-clavada-en-ajedrez/' ),
			'contacto/index.html'                      => array( 'page:contacto', 'page', 'contacto', '/contacto/' ),
			'sobre-el-autor/index.html'                => array( 'page:sobre-el-autor', 'page', 'sobre-el-autor', '/sobre-el-autor/' ),
		);
		foreach ( $cases as $relative => list( $key, $type, $slug, $route ) ) {
			$this->assertSame(
				array(
					'key'   => $key,
					'type'  => $type,
					'slug'  => $slug,
					'route' => $route,
				),
				\extract_payload_key( $relative ),
				$relative
			);
		}

		// Archives, terms, parts and the 404 are rendered by templates.
		foreach ( array( 'poem/index.html', 'blog/index.html', 'eventos/index.html', 'tema/ajedrez/index.html', 'periodo/2020/index.html', 'parts/header.html', '404.html' ) as $relative ) {
			$this->assertNull( \extract_payload_key( $relative ), $relative );
		}
	}

	/**
	 * A poem: the reading body and its panels, never the header or the
	 * entry navigation.
	 */
	public function test_poem(): void {
		$relative = 'poem/la-puerta-oculta-del-sol.html';
		$item     = $this->item( $relative );

		$this->assertSame( 'poem:la-puerta-oculta-del-sol', $item['key'] );
		$this->assertSame( $relative, $item['source'] );
		$this->assertSame( hash_file( 'sha256', Repo::static_mock() . '/' . $relative ), $item['source_hash'] );
		$this->assertSame( 'La Puerta Oculta del Sol', $item['title'] );
		$this->assertSame( '2016-08-29', $item['date'] );
		$this->assertSame( 'Poema sobre el lenguaje, la memoria y una presencia que emerge desde el fondo de las máscaras.', $item['excerpt'] );

		$html = $item['html'];
		$this->assert_no_chrome( $html );
		$this->assertStringStartsWith( '<div class="content-body content-body--reading content-body--poem o-flow">', $html );
		$this->assertStringContainsString( 'Me buscarás siempre en cada línea que desnuda la calle.', $html );
		$this->assertStringContainsString( '<section class="content-panel o-stack" aria-labelledby="poem-video-heading">', $html );
		$this->assertStringContainsString( 'src="https://www.youtube-nocookie.com/embed/sv6NjG2DJJY"', $html );
		$this->assertStringContainsString( '<aside class="content-panel">', $html );
		foreach ( array( '<h1', 'content-kicker', 'Poema anterior', 'Volver al archivo' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
	}

	/**
	 * A book: the cover becomes the featured image, the record becomes
	 * an edition, the sidebar and the share row stay with the template.
	 */
	public function test_book(): void {
		$item = $this->item( 'book/al-fondo-de-la-transparencia.html' );

		$this->assertSame( 'book:al-fondo-de-la-transparencia', $item['key'] );
		$this->assertSame( 'Al fondo de la transparencia', $item['title'] );
		$this->assertSame( 'Primer libro de poesía de Daniel Arella, publicado en 2009.', $item['excerpt'] );
		$this->assertSame( 'assets/images/portada-al-fondo-de-la-transparencia.png', $item['featured_image']['src'] );
		$this->assertStringStartsWith( 'Portada del libro Al fondo de la transparencia', $item['featured_image']['alt'] );
		$this->assertContains( 'assets/images/portada-al-fondo-de-la-transparencia.png', $item['media'] );
		$this->assertSame(
			array(
				array(
					'edition_publisher' => 'Fundación Editorial El perro y la rana / Ediciones Caminos de Altair',
					'edition_year'      => '2009',
				),
			),
			$item['meta']['book_editions']
		);

		$html = $item['html'];
		$this->assert_no_chrome( $html );
		$this->assertStringStartsWith( '<p><em>Al fondo de la transparencia</em> es el primer libro de poesía de Daniel Arella, publicado en 2009.</p>', $html );
		// The editions block renders the record; the lines it has no field
		// for and the other panels stay with the content.
		$this->assertStringContainsString( '<aside class="content-panel o-stack">', $html );
		$this->assertStringContainsString( 'Género: poesía', $html );
		$this->assertStringContainsString( '<h2>Disponibilidad</h2>', $html );
		// No field holds the author: the mock's line stays with the content.
		$this->assertStringContainsString( 'Autor: Daniel Arella', $html );
		foreach ( array( 'Ficha bibliográfica', 'Editorial:', 'Año:' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
	}

	/**
	 * The mock's book aside: quote, index, links and press reach the
	 * content; the ISBN goes to the edition.
	 */
	public function test_book_aside(): void {
		$item = $this->item( 'book/relatos-pioneros-ciencia-ficcion-latinoamericana.html' );
		$this->assertSame(
			array(
				'edition_publisher' => 'El perro y la rana',
				'edition_year'      => '2015',
				'edition_isbn'      => '978-980-14-2972-2',
			),
			$item['meta']['book_editions'][0]
		);
		$html = $item['html'];
		$this->assert_no_chrome( $html );
		foreach ( array( 'class="quote-block"', 'class="book-index"', 'Ciudad: Caracas', 'Extensión: 333 p.; 21 cm', 'Depósito legal: lf 4022015800251', '<h2>Dónde encontrar el libro</h2>', 'Ver libro en Goodreads', '<h2>Prensa y referencias</h2>', 'href="/prensa/"', 'href="/assets/icons/quote.svg#icon"' ) as $needle ) {
			$this->assertStringContainsString( $needle, $html );
		}
		foreach ( array( 'Ficha bibliográfica', 'Editorial:', 'Primera edición:', 'ISBN:' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}

		$espacios = $this->item( 'book/espacios-gelindo-casasola.html' );
		$this->assertSame( '978-980-14-2836-7', $espacios['meta']['book_editions'][0]['edition_isbn'] );
		$this->assertStringContainsString( 'href="/assets/pdf/espacios-gelindo-casasola-daniel-arella.pdf"', $espacios['html'] );
		$this->assertContains( 'assets/pdf/espacios-gelindo-casasola-daniel-arella.pdf', $espacios['media'] );
		// The compilation keeps its own author.
		$this->assertStringContainsString( 'Autor: Gelindo Casasola', $espacios['html'] );
		$this->assertStringContainsString( '<h2>Nota editorial</h2>', $espacios['html'] );
	}

	/**
	 * An event: date and place go to meta, the poster to the featured
	 * image, the data aside to the template.
	 */
	public function test_event(): void {
		$item = $this->item( 'eventos/poesia-sci-fi.html' );

		$this->assertSame( 'event:poesia-sci-fi', $item['key'] );
		$this->assertSame( 'event', $item['type'] );
		$this->assertSame( 'Poesía Sci-Fi', $item['title'] );
		$this->assertSame( '2024-09-29', $item['meta']['event_start_date'] );
		$this->assertSame( 'assets/images/press-33.jpeg', $item['featured_image']['src'] );
		$this->assertSame( 'Lectura y conversación literaria con datos de fecha, horario, anfitriones y contexto del encuentro.', $item['excerpt'] );

		$html = $item['html'];
		$this->assert_no_chrome( $html );
		$this->assertStringContainsString( '<p>Poesía Sci-Fi reunió una lectura y conversación literaria', $html );
		foreach ( array( 'Datos del evento', 'Volver a eventos', 'book-single__cover', 'content-kicker', 'Fecha:', 'Participación:' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
		// The event-meta block has no field for these lines.
		$this->assertSame( 'Daniel Arella', $item['meta']['event_role'] );
		foreach ( array( 'Hora publicada: 13:00 hrs MX / 15:00 hrs VEN', 'Formato: lectura y conversación', '<h2>Contexto</h2>' ) as $needle ) {
			$this->assertStringContainsString( $needle, $html );
		}

		$quito = $this->item( 'eventos/festival-internacional-poesia-quito.html' );
		$this->assertSame( 'Kaníbal', $quito['meta']['event_program'] );
		$this->assertSame( 'invitado internacional', $quito['meta']['event_role'] );
		$this->assertStringContainsString( '<h2>Instituciones visibles</h2>', $quito['html'] );
		$this->assertStringNotContainsString( 'Ciudad: Quito', $quito['html'] );
		// The block renders the back and contact links, not this one.
		$this->assertStringContainsString( 'href="/sobre-el-autor/">Sobre el autor</a>', $quito['html'] );
		$this->assertStringNotContainsString( 'Volver a eventos', $quito['html'] );
	}

	/**
	 * A workshop: a date range gives start and end, the status is meta,
	 * the price and contact panels stay with the content.
	 */
	public function test_workshop_aside(): void {
		$item = $this->item( 'talleres/heteronimia-porno-erotica-2020.html' );
		$this->assertSame( '2020-04-28', $item['meta']['workshop_start_date'] );
		$this->assertSame( '2020-05-05', $item['meta']['workshop_end_date'] );
		$this->assertSame( 'finalizado', $item['meta']['workshop_status'] );
		$this->assertSame( 'en línea por WhatsApp y correo', $item['meta']['workshop_place'] );
		$html = $item['html'];
		$this->assert_no_chrome( $html );
		foreach ( array( 'Duración: una semana', 'Valor anunciado: 15 USD', '<h2>Contacto de la convocatoria</h2>' ) as $needle ) {
			$this->assertStringContainsString( $needle, $html );
		}
		foreach ( array( 'Datos del taller', 'Volver a talleres', 'Estado:', 'Fechas:', 'Modalidad:' ) as $needle ) {
			$this->assertStringNotContainsString( $needle, $html );
		}
	}

	/**
	 * Archive cards: the item link wins over a Contacto link, and a bare
	 * year is not a start date.
	 */
	public function test_cards(): void {
		$workshop = $this->item( 'talleres/heteronimia-salvaje.html' );
		$this->assertStringStartsWith( 'Cinco días para construir un heterónimo propio', $workshop['excerpt'] );
		$this->assertSame( '2027-04-07', $workshop['meta']['workshop_start_date'] );

		$event = $this->item( 'eventos/festival-internacional-poesia-quito.html' );
		$this->assertArrayNotHasKey( 'event_start_date', $event['meta'] );
		$this->assertSame( 'Quito', $event['meta']['event_place'] );
	}

	/**
	 * Spanish dates in the mock's sidebars.
	 */
	public function test_spanish_dates(): void {
		$this->assertSame( '2027-04-07', \extract_payload_spanish_date( 'Inicio: 7 de abril de 2027' ) );
		$this->assertSame( '2024-09-29', \extract_payload_spanish_date( 'Fecha: domingo 29 sep 2024' ) );
		$this->assertSame( '2024-09-29', \extract_payload_spanish_date( '29 septiembre 2024' ) );
		$this->assertSame( '', \extract_payload_spanish_date( 'Fecha: 24 abril' ) );
		$this->assertSame( array( '2020-04-28', '2020-05-05' ), \extract_payload_spanish_range( '28 de abril al 5 de mayo de 2020' ) );
		$this->assertSame( array( '2027-04-07', '' ), \extract_payload_spanish_range( '7 de abril de 2027' ) );
		$this->assertSame( array( '', '' ), \extract_payload_spanish_range( '24 abril' ) );
	}

	/**
	 * The home page: the whole main, with routes and media rewritten.
	 */
	public function test_home(): void {
		$item = $this->item( 'index.html' );

		$this->assertSame( 'page:inicio', $item['key'] );
		$this->assertSame( 'inicio', $item['slug'] );
		$this->assertSame( 'Inicio', $item['title'] );

		$html = $item['html'];
		$this->assert_no_chrome( $html );
		$this->assertStringStartsWith( '<section class="hero-home" aria-labelledby="hero-carousel-title">', $html );
		$this->assertStringContainsString( '<h1 id="hero-carousel-title">Daniel Arella</h1>', $html );
		$this->assertStringContainsString( 'href="/book/relatos-pioneros-ciencia-ficcion-latinoamericana/"', $html );
		$this->assertStringContainsString( 'href="/blog/desde-el-inframundo-del-lenguaje/"', $html );
		$this->assertStringContainsString( 'href="/archivo/"', $html );
		$this->assertStringContainsString( 'src="/assets/images/press-33.jpeg"', $html );
		$this->assertStringContainsString( 'href="/assets/icons/archive.svg#icon"', $html );
		$this->assertStringContainsString( 'href="https://albaciudad.org/', $html );
		$this->assertContains( 'assets/images/press-33.jpeg', $item['media'] );
		$this->assertContains( 'assets/images/franz-kafka-1.jpg', $item['media'] );
		$this->assertNotContains( 'assets/icons/archive.svg', $item['media'], 'Icons belong to the theme.' );
	}

	/**
	 * The whole payload: unique keys, one item per corpus file, terms
	 * from the taxonomy pages.
	 */
	public function test_payload(): void {
		$payload = \extract_payload_build( Repo::static_mock() );
		$keys    = array_column( $payload['items'], 'key' );

		$this->assertSame( array_unique( $keys ), $keys );
		foreach ( array( 'page:inicio', 'page:archivo', 'page:contacto', 'page:galeria', 'poem:rostro-de-nadie', 'book:espacios-gelindo-casasola', 'essay:la-leyenda-del-grano-de-trigo', 'event:poesia-sci-fi', 'workshop:heteronimia-salvaje', 'post:tres-ejercicios-de-ajedrez' ) as $key ) {
			$this->assertContains( $key, $keys );
		}
		foreach ( $payload['items'] as $item ) {
			$this->assertMatchesRegularExpression( '/^[0-9a-f]{64}$/', $item['source_hash'], $item['key'] );
			$this->assertNotSame( '', trim( $item['title'] ), $item['key'] );
		}

		$terms = array();
		foreach ( $payload['terms'] as $term ) {
			$terms[ $term['taxonomy'] . ':' . $term['slug'] ] = $term;
		}
		$this->assertSame( 'Ajedrez', $terms['topic:ajedrez']['name'] );
		$this->assertContains( 'essay:la-leyenda-del-grano-de-trigo', $terms['topic:ajedrez']['members'] );
		$this->assertContains( 'post:la-clavada-en-ajedrez', $terms['topic:ajedrez']['members'] );
		$this->assertArrayHasKey( 'period:2020', $terms );
		$this->assertArrayHasKey( 'form:poema-en-prosa', $terms );
	}

	/**
	 * Pages whose interactive parts the theme renders.
	 */
	public function test_page_rules(): void {
		$contact = $this->item( 'contacto/index.html' );
		$this->assertStringStartsWith( '<p class="content-kicker">Contacto</p>', $contact['html'] );
		$this->assertStringNotContainsString( '<form', $contact['html'] );
		$this->assertStringNotContainsString( 'form-status', $contact['html'] );

		$archive = $this->item( 'archivo/index.html' );
		$this->assertStringNotContainsString( 'archive-list', $archive['html'] );

		$author = $this->item( 'sobre-el-autor/index.html' );
		$this->assertStringContainsString( '<h1>Daniel Arella</h1>', $author['html'], 'A page keeps the heading its template does not render.' );
		$this->assertSame( 'Sobre el autor', $author['title'] );

		$gallery = $this->item( 'galeria/index.html' );
		$this->assertCount( 11, $gallery['gallery'] );
		$this->assertSame( 'assets/images/daniel-arella-12.jpg', $gallery['gallery'][0]['src'] );
		$this->assertSame( 'Retrato de Daniel Arella', $gallery['gallery'][0]['alt'] );
		$this->assertStringContainsString( \EXTRACT_PAYLOAD_GALLERY_MARK, $gallery['html'] );
		$this->assertStringNotContainsString( 'gallery-grid', $gallery['html'] );
	}
}
