<?php
/**
 * Public routes: permalinks with a trailing slash, no /es/, no feeds,
 * no date or author archives, native sitemap only.
 *
 * @package Daniel_Arella
 */

/**
 * URL contract (ADR 0012, ADR 0017, ADR 0023, ADR 0025, docs/15).
 */
final class Plugin_RoutesTest extends WP_UnitTestCase {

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
	 * Articles live under /blog/{slug}/.
	 */
	public function test_post_permalink_is_under_blog(): void {
		$post = self::factory()->post->create(
			array(
				'post_name'   => 'una-nota',
				'post_status' => 'publish',
			)
		);
		$this->assertSame( home_url( '/blog/una-nota/' ), get_permalink( $post ) );
		$this->go_to( get_permalink( $post ) );
		$this->assertTrue( is_single( $post ) );
	}

	/**
	 * /blog/ is the posts listing (home.html), not a Page and not the front page.
	 */
	public function test_blog_is_the_posts_listing(): void {
		$inicio = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'inicio',
				'post_status' => 'publish',
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $inicio );
		self::factory()->post->create_many( 12, array( 'post_status' => 'publish' ) );

		$this->assertNull( get_page_by_path( 'blog' ) );
		$this->go_to( home_url( '/blog/' ) );
		$this->assertTrue( is_home() );
		$this->assertFalse( is_front_page() );
		$this->assertFalse( is_404() );

		$this->go_to( home_url( '/blog/page/2/' ) );
		$this->assertTrue( is_home() );
		$this->assertSame( 2, (int) get_query_var( 'paged' ) );
		$this->assertCount( 2, $GLOBALS['wp_query']->posts );

		$this->go_to( home_url( '/' ) );
		$this->assertTrue( is_front_page() );
		$this->assertTrue( is_page( $inicio ) );
	}

	/**
	 * Type archives and singles resolve with a trailing slash.
	 */
	public function test_poem_archive_and_single(): void {
		$this->assertSame( home_url( '/poem/' ), get_post_type_archive_link( 'poem' ) );
		$this->go_to( home_url( '/poem/' ) );
		$this->assertTrue( is_post_type_archive( 'poem' ) );

		$poem = self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_name'   => 'un-poema',
				'post_status' => 'publish',
			)
		);
		$this->assertSame( home_url( '/poem/un-poema/' ), get_permalink( $poem ) );
		$this->go_to( get_permalink( $poem ) );
		$this->assertTrue( is_singular( 'poem' ) );

		$this->assertSame( home_url( '/talleres/' ), get_post_type_archive_link( 'workshop' ) );
		$this->assertSame( home_url( '/book/' ), get_post_type_archive_link( 'book' ) );
	}

	/**
	 * A fixed page sits at the root with a trailing slash.
	 */
	public function test_contacto_page(): void {
		$page = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'contacto',
				'post_status' => 'publish',
			)
		);
		$this->assertSame( home_url( '/contacto/' ), get_permalink( $page ) );
		$this->go_to( home_url( '/contacto/' ) );
		$this->assertTrue( is_page( 'contacto' ) );
	}

	/**
	 * No language prefix exists (ADR 0017).
	 */
	public function test_language_prefixes_are_not_routes(): void {
		foreach ( array( '/es/', '/en/', '/es/poem/' ) as $path ) {
			$this->go_to( home_url( $path ) );
			$this->assertTrue( is_404(), $path );
		}
	}

	/**
	 * Taxonomy archives: tema/periodo/forma for the corpus, category/tag for articles.
	 */
	public function test_taxonomy_links(): void {
		$topic    = self::factory()->term->create(
			array(
				'taxonomy' => 'topic',
				'slug'     => 'ajedrez',
			)
		);
		$period   = self::factory()->term->create(
			array(
				'taxonomy' => 'period',
				'slug'     => '2010s',
			)
		);
		$form     = self::factory()->term->create(
			array(
				'taxonomy' => 'form',
				'slug'     => 'poema-en-prosa',
			)
		);
		$category = self::factory()->term->create(
			array(
				'taxonomy' => 'category',
				'slug'     => 'cronicas',
			)
		);
		$tag      = self::factory()->term->create(
			array(
				'taxonomy' => 'post_tag',
				'slug'     => 'lecturas',
			)
		);
		$this->assertSame( home_url( '/tema/ajedrez/' ), get_term_link( $topic ) );
		$this->assertSame( home_url( '/periodo/2010s/' ), get_term_link( $period ) );
		$this->assertSame( home_url( '/forma/poema-en-prosa/' ), get_term_link( $form ) );
		$this->assertSame( home_url( '/category/cronicas/' ), get_term_link( $category ) );
		$this->assertSame( home_url( '/tag/lecturas/' ), get_term_link( $tag ) );

		$this->go_to( home_url( '/category/cronicas/' ) );
		$this->assertTrue( is_category( 'cronicas' ) );
		$this->go_to( home_url( '/tag/lecturas/' ) );
		$this->assertTrue( is_tag( 'lecturas' ) );
		$this->go_to( home_url( '/tema/ajedrez/' ) );
		$this->assertTrue( is_tax( 'topic', 'ajedrez' ) );
	}

	/**
	 * Feeds answer 404 (ADR 0025).
	 */
	public function test_feeds_answer_404(): void {
		self::factory()->post->create(
			array(
				'post_name'   => 'con-feed',
				'post_status' => 'publish',
			)
		);
		foreach ( array( '/feed/', '/?feed=rss2', '/feed/rss2/', '/feed/atom/', '/comments/feed/', '/blog/con-feed/feed/', '/poem/feed/' ) as $path ) {
			$this->go_to( home_url( $path ) );
			$this->assertTrue( is_404(), $path );
			$this->assertFalse( is_feed(), $path );
		}
	}

	/**
	 * The head announces no RSS or Atom.
	 */
	public function test_head_has_no_feed_links(): void {
		self::factory()->post->create( array( 'post_status' => 'publish' ) );
		$this->go_to( home_url( '/' ) );
		$head = get_echo( 'wp_head' );
		$this->assertStringNotContainsString( 'application/rss+xml', $head );
		$this->assertStringNotContainsString( 'application/atom+xml', $head );
		$this->assertFalse( has_action( 'wp_head', 'feed_links' ) );
		$this->assertFalse( has_action( 'wp_head', 'feed_links_extra' ) );
	}

	/**
	 * Date and author archives answer 404.
	 */
	public function test_date_and_author_archives_answer_404(): void {
		$author = self::factory()->user->create( array( 'role' => 'author' ) );
		self::factory()->post->create(
			array(
				'post_status' => 'publish',
				'post_author' => $author,
				'post_date'   => '2024-05-01 10:00:00',
			)
		);
		foreach ( array( get_year_link( 2024 ), get_month_link( 2024, 5 ), home_url( '/?m=202405' ), get_author_posts_url( $author ), home_url( '/?author=' . $author ) ) as $url ) {
			$this->go_to( $url );
			$this->assertTrue( is_404(), $url );
			$this->assertFalse( is_date(), $url );
			$this->assertFalse( is_author(), $url );
		}
	}

	/**
	 * Native sitemap: no users, no drafts; taxonomies included; robots.txt declares it.
	 */
	public function test_native_sitemap(): void {
		$published = self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_name'   => 'poema-visible',
				'post_status' => 'publish',
			)
		);
		self::factory()->post->create(
			array(
				'post_type'   => 'poem',
				'post_name'   => 'poema-borrador',
				'post_status' => 'draft',
			)
		);
		$server = wp_sitemaps_get_server();
		$this->assertTrue( $server->sitemaps_enabled() );
		$this->assertNull( $server->registry->get_provider( 'users' ) );

		$urls = wp_list_pluck( $server->registry->get_provider( 'posts' )->get_url_list( 1, 'poem' ), 'loc' );
		$this->assertContains( get_permalink( $published ), $urls );
		foreach ( $urls as $url ) {
			$this->assertStringNotContainsString( 'poema-borrador', $url );
		}

		$taxonomies = array_keys( $server->registry->get_provider( 'taxonomies' )->get_object_subtypes() );
		foreach ( array( 'category', 'post_tag', 'topic', 'period', 'form' ) as $taxonomy ) {
			$this->assertContains( $taxonomy, $taxonomies );
		}

		$robots = apply_filters( 'robots_txt', '', true );
		$this->assertStringContainsString( 'Sitemap: ' . home_url( '/wp-sitemap.xml' ), $robots );
	}

	/**
	 * /wp-sitemap.xml answers 200 even before any work is published.
	 */
	public function test_sitemap_index_is_not_404_on_an_empty_site(): void {
		foreach ( get_posts(
			array(
				'post_type'   => 'any',
				'post_status' => 'publish',
				'numberposts' => -1,
			)
		) as $post ) {
			wp_trash_post( $post->ID );
		}
		// The harness drops the sitemap server between tests; booting it
		// declares the sitemap query vars and rewrites again.
		wp_sitemaps_get_server();
		$this->da_pretty_routes();
		$this->go_to( home_url( '/wp-sitemap.xml' ) );
		$this->assertSame( 'index', get_query_var( 'sitemap' ) );
		$this->assertTrue( is_sitemap() );
		$this->assertFalse( is_404() );
	}
}
