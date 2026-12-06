<?php
/**
 * Content types, taxonomies and meta registered by daniel-arella-core.
 *
 * @package Daniel_Arella
 */

/**
 * Domain contract from docs/04 (ADR 0005, ADR 0023).
 */
final class Plugin_DomainTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * Plugin meta, cleared by the harness after every test.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
	}

	/**
	 * Custom types and their public slugs.
	 *
	 * @return array<string, array{string, string}>
	 */
	public function custom_types(): array {
		return array(
			'poem'     => array( 'poem', 'poem' ),
			'book'     => array( 'book', 'book' ),
			'essay'    => array( 'essay', 'essay' ),
			'story'    => array( 'story', 'story' ),
			'workshop' => array( 'workshop', 'talleres' ),
			'event'    => array( 'event', 'eventos' ),
		);
	}

	/**
	 * Every custom type is public, in REST, has an archive and no /blog/ front.
	 *
	 * @dataProvider custom_types
	 * @param string $type Post type key.
	 * @param string $slug Public slug.
	 */
	public function test_custom_type_is_registered( string $type, string $slug ): void {
		$this->assertTrue( post_type_exists( $type ), $type );
		$object = get_post_type_object( $type );
		$this->assertTrue( $object->public );
		$this->assertTrue( $object->show_in_rest );
		$this->assertNotEmpty( $object->has_archive );
		$this->assertSame( $slug, $object->rewrite['slug'] );
		$this->assertFalse( $object->rewrite['with_front'] );
		$this->assertTrue( $object->map_meta_cap );
		$this->assertSame( 'edit_' . $type . 's', $object->cap->edit_posts );
	}

	/**
	 * Supports per docs/04 section 3.
	 */
	public function test_supports_match_the_content_model(): void {
		$work = array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' );
		foreach ( array( 'poem', 'essay', 'story', 'workshop', 'event' ) as $type ) {
			foreach ( $work as $feature ) {
				$this->assertTrue( post_type_supports( $type, $feature ), "$type supports $feature" );
			}
			$this->assertFalse( post_type_supports( $type, 'comments' ), "$type has no comments" );
		}
		foreach ( array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'comments' ) as $feature ) {
			$this->assertTrue( post_type_supports( 'book', $feature ), "book supports $feature" );
		}
	}

	/**
	 * Corpus taxonomies: hierarchical, public slugs tema/periodo/forma, never on event.
	 */
	public function test_corpus_taxonomies(): void {
		$expected_types = array( 'book', 'essay', 'poem', 'post', 'story', 'workshop' );
		foreach ( array(
			'topic'  => 'tema',
			'period' => 'periodo',
			'form'   => 'forma',
		) as $taxonomy => $slug ) {
			$this->assertTrue( taxonomy_exists( $taxonomy ), $taxonomy );
			$object = get_taxonomy( $taxonomy );
			$this->assertTrue( $object->hierarchical );
			$this->assertTrue( $object->public );
			$this->assertTrue( $object->show_in_rest );
			$this->assertSame( $slug, $object->rewrite['slug'] );
			$this->assertFalse( $object->rewrite['with_front'] );
			$types = $object->object_type;
			sort( $types );
			$this->assertSame( $expected_types, $types, $taxonomy );
		}
		$this->assertSame( array(), get_object_taxonomies( 'event' ) );
	}

	/**
	 * Category and tag classify articles only (ADR 0023).
	 */
	public function test_category_and_tag_only_on_post(): void {
		$this->assertContains( 'category', get_object_taxonomies( 'post' ) );
		$this->assertContains( 'post_tag', get_object_taxonomies( 'post' ) );
		foreach ( array( 'poem', 'book', 'essay', 'story', 'workshop', 'event' ) as $type ) {
			$this->assertNotContains( 'category', get_object_taxonomies( $type ), $type );
			$this->assertNotContains( 'post_tag', get_object_taxonomies( $type ), $type );
		}
	}

	/**
	 * Every meta key named in docs/04.
	 *
	 * @return array<string, array{string, string}>
	 */
	public function meta_keys(): array {
		$map  = array(
			'poem'     => array( 'poem_book', 'book_order', 'poem_video_url' ),
			'book'     => array( 'book_subtitle', 'book_abstract', 'book_rights_note', 'book_editions', 'book_featured_edition' ),
			'essay'    => array( 'essay_abstract', 'essay_book', 'book_order' ),
			'story'    => array( 'story_book', 'book_order' ),
			'workshop' => array( 'workshop_start_date', 'workshop_end_date', 'workshop_place', 'workshop_status', 'workshop_signup_url', 'workshop_program_pdf', 'workshop_book' ),
			'event'    => array( 'event_start_date', 'event_end_date', 'event_place', 'event_role', 'event_program', 'event_book' ),
		);
		$data = array();
		foreach ( $map as $type => $keys ) {
			foreach ( $keys as $key ) {
				$data[ "$type.$key" ] = array( $type, $key );
			}
		}
		return $data;
	}

	/**
	 * The key is registered on its type and exposed to REST (ADR 0026).
	 *
	 * @dataProvider meta_keys
	 * @param string $type Post type.
	 * @param string $key  Meta key.
	 */
	public function test_meta_key_is_registered_in_rest( string $type, string $key ): void {
		$this->assertTrue( registered_meta_key_exists( 'post', $key, $type ), "$type.$key" );
		$registered = get_registered_meta_keys( 'post', $type );
		$this->assertNotEmpty( $registered[ $key ]['show_in_rest'], "$type.$key in REST" );
		$this->assertTrue( $registered[ $key ]['single'] );
	}

	/**
	 * Editions are a repeatable group with nested buy links.
	 */
	public function test_book_editions_schema(): void {
		$registered = get_registered_meta_keys( 'post', 'book' );
		$schema     = $registered['book_editions']['show_in_rest']['schema'];
		$this->assertSame( 'array', $schema['type'] );
		$item = $schema['items'];
		$this->assertSame( 'object', $item['type'] );
		foreach ( array( 'edition_label', 'edition_year', 'edition_publisher', 'edition_isbn', 'edition_cover', 'edition_format', 'edition_buy_links', 'edition_pdf', 'edition_epub', 'edition_rights_note' ) as $key ) {
			$this->assertArrayHasKey( $key, $item['properties'], $key );
		}
		$link = $item['properties']['edition_buy_links']['items']['properties'];
		$this->assertSame( array( 'link_label', 'link_url', 'link_source' ), array_keys( $link ) );
	}

	/**
	 * Import identity meta exists on every importable type and stays out of REST.
	 */
	public function test_import_identity_meta(): void {
		foreach ( array( 'poem', 'book', 'essay', 'story', 'workshop', 'event', 'post', 'page' ) as $type ) {
			foreach ( array( '_da_source_key', '_da_source_hash' ) as $key ) {
				$this->assertTrue( registered_meta_key_exists( 'post', $key, $type ), "$type.$key" );
				$registered = get_registered_meta_keys( 'post', $type );
				$this->assertFalse( $registered[ $key ]['show_in_rest'], "$type.$key not in REST" );
			}
		}
	}

	/**
	 * /eventos/ is the event archive. No Page with slug eventos is needed.
	 */
	public function test_event_archive_needs_no_page(): void {
		$this->da_pretty_routes();
		$this->assertNull( get_page_by_path( 'eventos' ) );
		$this->assertSame( home_url( '/eventos/' ), get_post_type_archive_link( 'event' ) );
		$this->go_to( home_url( '/eventos/' ) );
		$this->assertTrue( is_post_type_archive( 'event' ) );
		$this->assertFalse( is_404() );
	}

	/**
	 * Administrator and editor hold every primitive capability of each custom type.
	 */
	public function test_capabilities_go_to_administrator_and_editor(): void {
		da_core_grant_capabilities();
		foreach ( array( 'poem', 'book', 'essay', 'story', 'workshop', 'event' ) as $type ) {
			$caps = da_core_primitive_caps( $type );
			$this->assertContains( 'edit_others_' . $type . 's', $caps );
			foreach ( array( 'administrator', 'editor' ) as $role ) {
				foreach ( $caps as $cap ) {
					$this->assertTrue( get_role( $role )->has_cap( $cap ), "$role $cap" );
				}
			}
			$this->assertFalse( get_role( 'author' )->has_cap( 'edit_others_' . $type . 's' ) );
		}
	}

	/**
	 * ADR 0023: a category, a tag, a topic and a published post that uses them.
	 */
	public function test_post_round_trip_with_category_tag_and_topic(): void {
		$category = self::factory()->term->create(
			array(
				'taxonomy' => 'category',
				'name'     => 'Crónicas',
			)
		);
		$tag      = self::factory()->term->create(
			array(
				'taxonomy' => 'post_tag',
				'name'     => 'Ajedrez',
			)
		);
		$topic    = self::factory()->term->create(
			array(
				'taxonomy' => 'topic',
				'name'     => 'Lenguaje',
			)
		);
		$post     = self::factory()->post->create(
			array(
				'post_status' => 'publish',
				'post_title'  => 'Nota de prueba',
			)
		);
		wp_set_post_terms( $post, array( $category ), 'category' );
		wp_set_post_terms( $post, array( $tag ), 'post_tag' );
		wp_set_post_terms( $post, array( $topic ), 'topic' );

		clean_post_cache( $post );
		$this->assertSame( 'publish', get_post_status( $post ) );
		$this->assertSame( array( 'Crónicas' ), wp_get_post_terms( $post, 'category', array( 'fields' => 'names' ) ) );
		$this->assertSame( array( 'Ajedrez' ), wp_get_post_terms( $post, 'post_tag', array( 'fields' => 'names' ) ) );
		$this->assertSame( array( 'Lenguaje' ), wp_get_post_terms( $post, 'topic', array( 'fields' => 'names' ) ) );
	}

	/**
	 * Posts, Categories and Tags stay in the admin menu.
	 */
	public function test_admin_menu_keeps_posts_categories_and_tags(): void {
		global $menu, $submenu, $_wp_submenu_nopriv, $_registered_pages, $_parent_pages;
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_current_screen( 'dashboard' );
		$menu               = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Rebuilt by wp-admin/menu.php.
		$submenu            = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Rebuilt by wp-admin/menu.php.
		$_wp_submenu_nopriv = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Rebuilt by wp-admin/menu.php.
		$_registered_pages  = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Rebuilt by wp-admin/menu.php.
		$_parent_pages      = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Rebuilt by wp-admin/menu.php.
		require ABSPATH . 'wp-admin/menu.php';
		do_action( 'admin_menu', '' );

		$top = wp_list_pluck( $menu, 2 );
		$this->assertContains( 'edit.php', $top );
		foreach ( array( 'poem', 'book', 'essay', 'story', 'workshop', 'event' ) as $type ) {
			$this->assertContains( 'edit.php?post_type=' . $type, $top, $type );
		}
		$posts = wp_list_pluck( $submenu['edit.php'], 2 );
		$this->assertContains( 'edit-tags.php?taxonomy=category', $posts );
		$this->assertContains( 'edit-tags.php?taxonomy=post_tag', $posts );
		$this->assertContains( 'edit-tags.php?taxonomy=topic', $posts );
		set_current_screen( 'front' );
	}

	/**
	 * Comments: open only on book and post, every comment held.
	 */
	public function test_comments_only_on_book_and_post_and_held(): void {
		$poem = self::factory()->post->create(
			array(
				'post_type'      => 'poem',
				'comment_status' => 'open',
			)
		);
		$book = self::factory()->post->create(
			array(
				'post_type'      => 'book',
				'comment_status' => 'open',
			)
		);
		$this->assertFalse( comments_open( $poem ) );
		$this->assertTrue( comments_open( $book ) );
		$this->assertSame( 'open', get_default_comment_status( 'book' ) );
		$this->assertSame( 'closed', get_default_comment_status( 'poem' ) );

		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $admin );
		$comment = wp_new_comment(
			array(
				'comment_post_ID'      => $book,
				'comment_author'       => 'Lectora',
				'comment_author_email' => 'lectora@example.test',
				'comment_author_url'   => '',
				'comment_content'      => 'Un comentario sobre el libro.',
				'comment_type'         => 'comment',
				'user_id'              => $admin,
				'comment_author_IP'    => '127.0.0.1',
				'comment_agent'        => 'phpunit',
			)
		);
		$this->assertIsInt( $comment );
		$this->assertSame( 'unapproved', wp_get_comment_status( $comment ) );
	}

	/**
	 * Upcoming events and workshops share; past ones do not. Books and posts always do.
	 */
	public function test_share_rule(): void {
		$book     = self::factory()->post->create( array( 'post_type' => 'book' ) );
		$post     = self::factory()->post->create();
		$poem     = self::factory()->post->create( array( 'post_type' => 'poem' ) );
		$upcoming = self::factory()->post->create( array( 'post_type' => 'event' ) );
		$past     = self::factory()->post->create( array( 'post_type' => 'workshop' ) );
		update_post_meta( $upcoming, 'event_start_date', gmdate( 'Y-m-d', time() + WEEK_IN_SECONDS ) );
		update_post_meta( $past, 'workshop_start_date', '2020-01-01' );

		$this->assertTrue( da_core_share_enabled( $book ) );
		$this->assertTrue( da_core_share_enabled( $post ) );
		$this->assertFalse( da_core_share_enabled( $poem ) );
		$this->assertTrue( da_core_share_enabled( $upcoming ) );
		$this->assertFalse( da_core_share_enabled( $past ) );
	}

	/**
	 * The event archive lists upcoming first (soonest first), then past (latest first).
	 */
	public function test_event_archive_orders_upcoming_before_past(): void {
		$this->da_pretty_routes();
		$dates = array(
			'pasado-reciente' => gmdate( 'Y-m-d', time() - DAY_IN_SECONDS * 10 ),
			'futuro-lejano'   => gmdate( 'Y-m-d', time() + DAY_IN_SECONDS * 60 ),
			'pasado-antiguo'  => '2019-05-01',
			'futuro-cercano'  => gmdate( 'Y-m-d', time() + DAY_IN_SECONDS * 3 ),
		);
		foreach ( $dates as $slug => $date ) {
			$id = self::factory()->post->create(
				array(
					'post_type'   => 'event',
					'post_name'   => $slug,
					'post_status' => 'publish',
				)
			);
			update_post_meta( $id, 'event_start_date', $date );
		}
		$this->go_to( home_url( '/eventos/' ) );
		$this->assertSame(
			array( 'futuro-cercano', 'futuro-lejano', 'pasado-reciente', 'pasado-antiguo' ),
			wp_list_pluck( $GLOBALS['wp_query']->posts, 'post_name' )
		);
	}
}
