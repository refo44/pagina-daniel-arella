<?php
/**
 * Domain meta saved through REST, as the block editor panel does (ADR 0026).
 *
 * @package Daniel_Arella
 */

/**
 * REST round trip of domain and SEO meta; thumbnail rule on publish.
 */
final class Plugin_RestMetaTest extends WP_Test_REST_TestCase {

	use Plugin_Bench;

	/**
	 * Editor user.
	 *
	 * @var int
	 */
	private static int $editor;

	/**
	 * Create the editor and give the role the plugin capabilities.
	 *
	 * @param WP_UnitTest_Factory $factory Factory.
	 */
	public static function wpSetUpBeforeClass( WP_UnitTest_Factory $factory ): void {
		da_core_grant_capabilities();
		self::$editor = $factory->user->create( array( 'role' => 'editor' ) );
	}

	/**
	 * Log in as editor.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		wp_set_current_user( self::$editor );
	}

	/**
	 * Dispatch a REST request.
	 *
	 * @param string               $method Method.
	 * @param string               $route  Route.
	 * @param array<string, mixed> $params Body.
	 * @return WP_REST_Response
	 */
	private function rest( string $method, string $route, array $params = array() ): WP_REST_Response {
		$request = new WP_REST_Request( $method, $route );
		$request->set_body_params( $params );
		return rest_get_server()->dispatch( $request );
	}

	/**
	 * Event fields and the book relation saved by REST are read back.
	 */
	public function test_event_meta_round_trip(): void {
		$book     = self::factory()->post->create( array( 'post_type' => 'book' ) );
		$response = $this->rest(
			'POST',
			'/wp/v2/event',
			array(
				'title'  => 'Lectura en Quito',
				'status' => 'publish',
				'meta'   => array(
					'event_start_date' => '2027-03-01',
					'event_end_date'   => '2027-03-03',
					'event_place'      => 'Quito, Ecuador',
					'event_role'       => 'Invitado internacional',
					'event_program'    => 'Lectura y conversatorio.',
					'event_book'       => $book,
				),
			)
		);
		$this->assertSame( 201, $response->get_status(), wp_json_encode( $response->get_data() ) );
		$id = $response->get_data()['id'];
		$this->assertSame( '2027-03-01', get_post_meta( $id, 'event_start_date', true ) );
		$this->assertSame( 'Quito, Ecuador', get_post_meta( $id, 'event_place', true ) );
		$this->assertSame( $book, (int) get_post_meta( $id, 'event_book', true ) );
	}

	/**
	 * A malformed date is rejected.
	 */
	public function test_event_date_must_be_iso(): void {
		$response = $this->rest(
			'POST',
			'/wp/v2/event',
			array(
				'title' => 'Fecha mala',
				'meta'  => array( 'event_start_date' => '01/03/2027' ),
			)
		);
		$this->assertSame( 400, $response->get_status() );
	}

	/**
	 * Editions round-trip with nested buy links; the SEO description too.
	 */
	public function test_book_editions_and_seo_round_trip(): void {
		$cover    = self::factory()->attachment->create_object(
			'portada.jpg',
			0,
			array( 'post_mime_type' => 'image/jpeg' )
		);
		$editions = array(
			array(
				'edition_label'       => 'Primera edición',
				'edition_year'        => '2013',
				'edition_publisher'   => 'Editorial',
				'edition_isbn'        => '978-0-00-000000-0',
				'edition_cover'       => $cover,
				'edition_format'      => 'Impreso',
				'edition_buy_links'   => array(
					array(
						'link_label'  => 'Comprar',
						'link_url'    => 'https://example.test/libro',
						'link_source' => 'Librería',
					),
				),
				'edition_pdf'         => 0,
				'edition_epub'        => 0,
				'edition_rights_note' => '',
			),
		);
		$response = $this->rest(
			'POST',
			'/wp/v2/book',
			array(
				'title'          => 'Un libro',
				'status'         => 'publish',
				'featured_media' => $cover,
				'meta'           => array(
					'book_subtitle'         => 'Poemas',
					'book_editions'         => $editions,
					'book_featured_edition' => 1,
					'_da_seo_description'   => 'Descripción para buscadores.',
				),
			)
		);
		$this->assertSame( 201, $response->get_status(), wp_json_encode( $response->get_data() ) );
		$id    = $response->get_data()['id'];
		$saved = get_post_meta( $id, 'book_editions', true );
		$this->assertSame( 'Primera edición', $saved[0]['edition_label'] );
		$this->assertSame( 'https://example.test/libro', $saved[0]['edition_buy_links'][0]['link_url'] );
		$this->assertSame( $cover, (int) $saved[0]['edition_cover'] );
		$this->assertSame( 'Descripción para buscadores.', get_post_meta( $id, '_da_seo_description', true ) );
		$this->assertSame( 'Descripción para buscadores.', da_core_seo_document( get_post( $id ) )['description'] );
	}

	/**
	 * A book or a workshop cannot be published without a featured image.
	 */
	public function test_thumbnail_required_to_publish_book_and_workshop(): void {
		foreach ( array( 'book', 'workshop' ) as $type ) {
			$response = $this->rest(
				'POST',
				'/wp/v2/' . $type,
				array(
					'title'  => 'Sin imagen',
					'status' => 'publish',
				)
			);
			$this->assertSame( 400, $response->get_status(), $type );
			$this->assertSame( 'da_core_thumbnail_required', $response->get_data()['code'] );

			$draft = $this->rest(
				'POST',
				'/wp/v2/' . $type,
				array(
					'title'  => 'Borrador sin imagen',
					'status' => 'draft',
				)
			);
			$this->assertSame( 201, $draft->get_status(), $type );
		}
		$poem = $this->rest(
			'POST',
			'/wp/v2/poem',
			array(
				'title'  => 'Poema sin imagen',
				'status' => 'publish',
			)
		);
		$this->assertSame( 201, $poem->get_status() );
	}

	/**
	 * Import identity meta is not writable through REST.
	 */
	public function test_source_key_not_in_rest(): void {
		$poem = self::factory()->post->create( array( 'post_type' => 'poem' ) );
		update_post_meta( $poem, '_da_source_key', 'poem:algo' );
		$response = $this->rest( 'GET', '/wp/v2/poem/' . $poem );
		$this->assertArrayNotHasKey( '_da_source_key', $response->get_data()['meta'] );
	}
}
