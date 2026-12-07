<?php
/**
 * The payload importer behind wp da-core migrate (Session 5).
 *
 * @package Daniel_Arella
 */

/**
 * Dry-run writes nothing; apply creates what is missing, once.
 */
final class Plugin_MigrateTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * A one-pixel PNG.
	 */
	private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

	/**
	 * Temporary static/ folder.
	 *
	 * @var string
	 */
	private string $static_dir = '';

	/**
	 * Plugin meta, a fixture static/ folder.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->static_dir = trailingslashit( get_temp_dir() ) . 'da-static-' . wp_generate_password( 8, false );
		wp_mkdir_p( $this->static_dir . '/assets/images' );
		wp_mkdir_p( $this->static_dir . '/assets/bib' );
		file_put_contents( $this->static_dir . '/assets/images/retrato.png', base64_decode( self::PNG ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions,WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- Test fixture.
		file_put_contents( $this->static_dir . '/assets/images/cartel.png', base64_decode( self::PNG ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions,WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- Test fixture.
		file_put_contents( $this->static_dir . '/assets/bib/sitio.bib', "@misc{arella}\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- Test fixture.
	}

	/**
	 * Remove the fixture and the copied uploads.
	 */
	public function tear_down(): void {
		$this->remove_added_uploads();
		foreach ( array( 'images/retrato.png', 'images/cartel.png', 'bib/sitio.bib' ) as $file ) {
			wp_delete_file( $this->static_dir . '/assets/' . $file );
		}
		foreach ( array( 'assets/images', 'assets/bib', 'assets', '' ) as $dir ) {
			rmdir( $this->static_dir . '/' . $dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- Test fixture.
		}
		parent::tear_down();
	}

	/**
	 * A payload shaped like migration/payload.json.
	 *
	 * @return array
	 */
	private function payload(): array {
		$item = static function ( string $type, string $slug, array $extra ): array {
			return array_merge(
				array(
					'key'            => $type . ':' . $slug,
					'type'           => $type,
					'slug'           => $slug,
					'route'          => '/' . $slug . '/',
					'source'         => $slug . '.html',
					'source_hash'    => hash( 'sha256', $slug ),
					'title'          => ucfirst( $slug ),
					'excerpt'        => '',
					'date'           => '',
					'html'           => '',
					'meta'           => array(),
					'terms'          => array(),
					'featured_image' => null,
					'media'          => array(),
				),
				$extra
			);
		};
		return array(
			'schema' => 1,
			'source' => 'static/',
			'items'  => array(
				$item(
					'page',
					'inicio',
					array(
						'title' => 'Inicio',
						'html'  => '<section class="hero-home"><img src="/assets/images/retrato.png" alt="Retrato"><a href="/archivo/"><svg><use href="/assets/icons/archive.svg#icon"></use></svg>Archivo</a><img src="/assets/illustrations/sitting-reading.svg" alt=""></section>',
						'media' => array( 'assets/images/retrato.png' ),
					)
				),
				$item(
					'poem',
					'la-puerta',
					array(
						'title'   => 'La Puerta',
						'excerpt' => 'Un poema.',
						'date'    => '2016-08-29',
						'html'    => '<div class="content-body content-body--reading content-body--poem o-flow"><p>Verso "uno" -- dos...</p></div><iframe src="https://www.youtube-nocookie.com/embed/x" title="Video"></iframe>',
					)
				),
				$item(
					'event',
					'poesia-sci-fi',
					array(
						'title'          => 'Poesía Sci-Fi',
						'html'           => '<p>Lectura.</p><p><a href="/assets/bib/sitio.bib">BibTeX</a></p>',
						'meta'           => array(
							'event_start_date' => '2024-09-29',
							'event_place'      => 'Caracas',
						),
						'featured_image' => array(
							'src' => 'assets/images/cartel.png',
							'alt' => 'Cartel del evento',
						),
						'media'          => array( 'assets/bib/sitio.bib', 'assets/images/cartel.png' ),
					)
				),
				$item(
					'post',
					'nota',
					array(
						'title' => 'Nota',
						'date'  => '2015-01-01',
						'html'  => '<p>Texto.</p>',
						'terms' => array( 'category' => array( 'Nota editorial' ) ),
					)
				),
				$item(
					'page',
					'galeria',
					array(
						'title'   => 'Galería',
						'html'    => "<section class=\"archive-intro\"><h1>Galería</h1></section>\n<!--da:gallery-->\n<section class=\"section-panel\"><p>Fin</p></section>",
						'media'   => array( 'assets/images/retrato.png', 'assets/images/cartel.png' ),
						'gallery' => array(
							array(
								'src' => 'assets/images/retrato.png',
								'alt' => 'Retrato de Daniel Arella',
							),
							array(
								'src' => 'assets/images/cartel.png',
								'alt' => 'Cartel',
							),
						),
					)
				),
				$item( 'page', 'vacia', array( 'title' => 'Vacía' ) ),
			),
			'terms'  => array(
				array(
					'taxonomy' => 'topic',
					'slug'     => 'memoria',
					'name'     => 'Memoria',
					'members'  => array( 'poem:la-puerta', 'page:inicio' ),
				),
			),
		);
	}

	/**
	 * Everything the importer can write, for before/after comparisons.
	 *
	 * @return array
	 */
	private function snapshot(): array {
		global $wpdb;
		// phpcs:disable WordPress.DB.DirectDatabaseQuery
		return array(
			'posts'   => $wpdb->get_results( "SELECT ID, post_type, post_status, post_name, post_title, post_content, post_excerpt, post_date, post_modified, post_parent FROM {$wpdb->posts} ORDER BY ID", ARRAY_A ),
			'meta'    => $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} ORDER BY meta_id", ARRAY_A ),
			'terms'   => $wpdb->get_results( "SELECT t.term_id, t.slug, t.name, x.taxonomy, x.count FROM {$wpdb->terms} t JOIN {$wpdb->term_taxonomy} x USING (term_id) ORDER BY t.term_id", ARRAY_A ),
			'links'   => $wpdb->get_results( "SELECT object_id, term_taxonomy_id FROM {$wpdb->term_relationships} ORDER BY object_id, term_taxonomy_id", ARRAY_A ),
			'options' => array( get_option( 'show_on_front' ), (int) get_option( 'page_on_front' ) ),
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery
	}

	/**
	 * The fixture validates; broken payloads are refused with reasons.
	 */
	public function test_validate(): void {
		$this->assertSame( array(), da_core_migrate_validate( $this->payload() ) );

		$broken                      = $this->payload();
		$broken['items'][1]['key']   = 'page:inicio';
		$broken['items'][2]['type']  = 'album';
		$broken['items'][3]['media'] = array( 'assets/../../wp-config.php' );
		$errors                      = implode( "\n", da_core_migrate_validate( $broken ) );
		$this->assertStringContainsString( 'page:inicio', $errors );
		$this->assertStringContainsString( 'album', $errors );
		$this->assertStringContainsString( 'wp-config.php', $errors );

		$this->assertNotSame( array(), da_core_migrate_validate( array( 'schema' => 2 ) ) );
	}

	/**
	 * Dry-run (the default) reports the plan and writes nothing.
	 */
	public function test_dry_run_writes_nothing(): void {
		$before = $this->snapshot();
		$report = da_core_migrate_import( $this->payload(), $this->static_dir );
		$this->assertSame( $before, $this->snapshot() );

		$this->assertTrue( $report['dry_run'] );
		$this->assertCount( 6, $report['create'] );
		$this->assertSame( array(), $report['skip'] );
		$this->assertSame( 0, da_core_migrate_find( 'page:inicio' ) );
	}

	/**
	 * Apply creates each object with its source key and hash, the body
	 * wrapped as one core/html block, media in the library, meta, terms
	 * and the static front page.
	 */
	public function test_apply_creates_the_objects(): void {
		$report = da_core_migrate_import( $this->payload(), $this->static_dir, true );
		$this->assertFalse( $report['dry_run'] );
		$this->assertCount( 6, $report['create'] );
		$this->assertSame( 3, $report['media'] );

		$poem = get_post( da_core_migrate_find( 'poem:la-puerta' ) );
		$this->assertSame( 'poem', $poem->post_type );
		$this->assertSame( 'publish', $poem->post_status );
		$this->assertSame( 'la-puerta', $poem->post_name );
		$this->assertSame( 'La Puerta', $poem->post_title );
		$this->assertSame( 'Un poema.', $poem->post_excerpt );
		$this->assertSame( '2016-08-29 00:00:00', $poem->post_date );
		$this->assertSame( hash( 'sha256', 'la-puerta' ), get_post_meta( $poem->ID, '_da_source_hash', true ) );
		$this->assertSame( "<!-- wp:html -->\n" . $this->payload()['items'][1]['html'] . "\n<!-- /wp:html -->", $poem->post_content, 'the body is one core/html block, iframe and quotes untouched' );
		$blocks = parse_blocks( $poem->post_content );
		$this->assertSame( 'core/html', $blocks[0]['blockName'] );
		$this->assertSame( array( 'Memoria' ), wp_list_pluck( get_the_terms( $poem, 'topic' ), 'name' ) );

		$home = get_post( da_core_migrate_find( 'page:inicio' ) );
		$this->assertSame( 'page', get_option( 'show_on_front' ) );
		$this->assertSame( $home->ID, (int) get_option( 'page_on_front' ) );
		$this->assertFalse( get_the_terms( $home, 'topic' ), 'pages take no topic' );
		$photo = $this->attachment( 'assets/images/retrato.png' );
		$this->assertStringContainsString( 'src="' . wp_get_attachment_url( $photo ) . '"', $home->post_content );
		$this->assertStringNotContainsString( '"/assets/', $home->post_content );
		$this->assertStringContainsString( 'href="' . get_theme_file_uri( 'assets/images/icons/archive.svg' ) . '#icon"', $home->post_content );
		$this->assertStringContainsString( 'src="' . get_theme_file_uri( 'assets/images/illustrations/sitting-reading.svg' ) . '"', $home->post_content );
		$this->assertStringContainsString( 'href="/archivo/"', $home->post_content, 'internal links keep their route' );

		$event = get_post( da_core_migrate_find( 'event:poesia-sci-fi' ) );
		$this->assertSame( '2024-09-29', get_post_meta( $event->ID, 'event_start_date', true ) );
		$this->assertSame( 'Caracas', get_post_meta( $event->ID, 'event_place', true ) );
		$poster = $this->attachment( 'assets/images/cartel.png' );
		$this->assertSame( $poster, (int) get_post_thumbnail_id( $event ) );
		$this->assertSame( 'Cartel del evento', get_post_meta( $poster, '_wp_attachment_image_alt', true ) );
		$this->assertSame( 'image/png', get_post_mime_type( $poster ) );
		$this->assertNotEmpty( wp_get_attachment_metadata( $poster ) );
		$bib = $this->attachment( 'assets/bib/sitio.bib' );
		$this->assertSame( 'text/plain', get_post_mime_type( $bib ) );
		$this->assertFileExists( get_attached_file( $bib ) );
		$this->assertStringContainsString( 'href="' . wp_get_attachment_url( $bib ) . '"', $event->post_content );

		$post = get_post( da_core_migrate_find( 'post:nota' ) );
		$this->assertSame( array( 'Nota editorial' ), wp_list_pluck( get_the_terms( $post, 'category' ), 'name' ) );

		$gallery = get_post( da_core_migrate_find( 'page:galeria' ) );
		$names   = array_values( array_filter( wp_list_pluck( parse_blocks( $gallery->post_content ), 'blockName' ) ) );
		$this->assertSame( array( 'core/html', 'core/gallery', 'core/html' ), $names );
		$this->assertStringNotContainsString( 'da:gallery', $gallery->post_content );
		$images = parse_blocks( $gallery->post_content )[2]['innerBlocks'];
		$this->assertCount( 2, $images );
		$this->assertSame( $photo, $images[0]['attrs']['id'] );
		$this->assertTrue( $images[0]['attrs']['lightbox']['enabled'] );
		$this->assertSame( 'none', $images[0]['attrs']['linkDestination'], 'no album or attachment URLs' );
		$this->assertStringContainsString( 'alt="Retrato de Daniel Arella"', $images[0]['innerHTML'] );

		$empty = get_post( da_core_migrate_find( 'page:vacia' ) );
		$this->assertSame( '', $empty->post_content, 'empty HTML is not wrapped' );
	}

	/**
	 * A second apply skips every key and changes nothing.
	 */
	public function test_apply_is_idempotent(): void {
		da_core_migrate_import( $this->payload(), $this->static_dir, true );
		$before = $this->snapshot();
		$report = da_core_migrate_import( $this->payload(), $this->static_dir, true );
		$this->assertSame( $before, $this->snapshot() );
		$this->assertSame( array(), $report['create'] );
		$this->assertCount( 6, $report['skip'] );
		$this->assertSame( 0, $report['media'] );
	}

	/**
	 * An object that exists under the same slug without a source key is
	 * reported, not duplicated or overwritten.
	 */
	public function test_same_slug_without_key_is_a_conflict(): void {
		$poem   = self::factory()->post->create(
			array(
				'post_type'    => 'poem',
				'post_name'    => 'la-puerta',
				'post_title'   => 'Escrito a mano',
				'post_content' => 'Original',
				'post_status'  => 'publish',
			)
		);
		$report = da_core_migrate_import( $this->payload(), $this->static_dir, true );
		$this->assertSame( array( 'poem:la-puerta' ), $report['conflict'] );
		$this->assertSame( 'Original', get_post( $poem )->post_content );
		$this->assertSame( 0, da_core_migrate_find( 'poem:la-puerta' ) );
		$this->assertCount(
			1,
			get_posts(
				array(
					'post_type'   => 'poem',
					'name'        => 'la-puerta',
					'post_status' => 'any',
				)
			)
		);
	}

	/**
	 * Attachment imported from a static/ path.
	 *
	 * @param string $path Path under static/.
	 * @return int
	 */
	private function attachment( string $path ): int {
		$ids = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'meta_key'    => '_da_source_path', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $path, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'      => 'ids',
			)
		);
		$this->assertCount( 1, $ids, $path );
		return (int) $ids[0];
	}
}
