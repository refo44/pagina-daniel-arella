<?php
/**
 * Plugin activation (ADR 0024, ADR 0025).
 *
 * @package Daniel_Arella
 */

/**
 * What activation does and does not do.
 */
final class Plugin_InstallTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * Plugin meta, cleared by the harness after every test.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
	}

	/**
	 * Recreate the installer's sample content as wp_install_defaults() leaves it.
	 *
	 * @return array{post:int, page:int, comment:int}
	 */
	private function factory_content(): array {
		$date = '2026-01-01 00:00:00';
		$post = self::factory()->post->create(
			array(
				'post_title'        => 'Hello world!',
				'post_name'         => 'hello-world',
				'post_status'       => 'publish',
				'post_date'         => $date,
				'post_date_gmt'     => $date,
				'post_modified'     => $date,
				'post_modified_gmt' => $date,
			)
		);
		$page = self::factory()->post->create(
			array(
				'post_type'         => 'page',
				'post_title'        => 'Sample Page',
				'post_name'         => 'sample-page',
				'post_status'       => 'publish',
				'post_date'         => $date,
				'post_date_gmt'     => $date,
				'post_modified'     => $date,
				'post_modified_gmt' => $date,
			)
		);
		// The factory stamps "now" as the modified date; restore the installer's.
		global $wpdb;
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET post_modified = %s, post_modified_gmt = %s WHERE ID IN (%d, %d)", $date, $date, $post, $page ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_post_cache( $post );
		clean_post_cache( $page );
		$comment = self::factory()->comment->create(
			array(
				'comment_post_ID'      => $post,
				'comment_author'       => 'A WordPress Commenter',
				'comment_author_email' => 'wapuu@wordpress.example',
				'comment_author_url'   => 'https://wordpress.org/',
				'comment_approved'     => '1',
			)
		);
		return compact( 'post', 'page', 'comment' );
	}

	/**
	 * Untouched sample post, page and comment are no longer published.
	 */
	public function test_activation_retires_untouched_factory_content(): void {
		$ids = $this->factory_content();
		da_core_activate();
		$this->assertNotSame( 'publish', get_post_status( $ids['post'] ) );
		$this->assertNotSame( 'publish', get_post_status( $ids['page'] ) );
		$this->assertNotSame( 'approved', wp_get_comment_status( $ids['comment'] ) );
	}

	/**
	 * An edited sample post is the owner's content now and stays.
	 */
	public function test_activation_keeps_edited_factory_post(): void {
		$ids = $this->factory_content();
		wp_update_post(
			array(
				'ID'           => $ids['post'],
				'post_content' => 'Texto propio.',
			)
		);
		da_core_activate();
		$this->assertSame( 'publish', get_post_status( $ids['post'] ) );
	}

	/**
	 * Activation sets the article permalink and grants capabilities, and seeds nothing.
	 */
	public function test_activation_sets_permalinks_caps_and_seeds_nothing(): void {
		da_core_activate();
		$this->assertSame( '/blog/%postname%/', get_option( 'permalink_structure' ) );
		$this->assertTrue( get_role( 'editor' )->has_cap( 'publish_poems' ) );
		$this->assertArrayHasKey( '^llms\.txt$', (array) get_option( 'rewrite_rules' ) );
		foreach ( array( 'poem', 'book', 'essay', 'story', 'workshop', 'event' ) as $type ) {
			$this->assertSame( 0, (int) wp_count_posts( $type )->publish, $type );
		}
		$this->assertSame(
			array(),
			get_terms(
				array(
					'taxonomy'   => 'topic',
					'hide_empty' => false,
				)
			)
		);
	}

	/**
	 * Deactivation removes the plugin routes and leaves native category rules.
	 */
	public function test_deactivation_drops_plugin_routes(): void {
		// Native taxonomies with their permastructs, whatever ran before.
		$this->da_pretty_routes();
		da_core_activate();
		try {
			da_core_deactivate();
			$rules = implode( "\n", array_keys( (array) get_option( 'rewrite_rules' ) ) );
			$this->assertStringNotContainsString( '^llms\.txt$', $rules );
			// WP_Rewrite::rewrite_rules() copies each permastruct's rules
			// into extra_rules_top during the activation flush.
			foreach ( array( 'poem', 'book', 'essay', 'story', 'talleres', 'eventos', 'tema', 'periodo', 'forma' ) as $slug ) {
				$this->assertDoesNotMatchRegularExpression( '#^\^?' . $slug . '/#m', $rules, $slug );
			}
			$this->assertStringNotContainsString( '^blog/?$', $rules );
			$this->assertMatchesRegularExpression( '/category/', $rules );
		} finally {
			da_core_register_taxonomies();
			da_core_register_post_types();
			da_core_blog_rewrites();
			da_core_llms_rewrite();
			flush_rewrite_rules();
		}
	}

	/**
	 * A front request does not rewrite the stored rules.
	 */
	public function test_front_request_does_not_flush(): void {
		da_core_activate();
		$flushed = 0;
		add_action(
			'update_option_rewrite_rules',
			static function () use ( &$flushed ): void {
				++$flushed;
			}
		);
		$this->go_to( home_url( '/' ) );
		$this->go_to( home_url( '/poem/' ) );
		$this->assertSame( 0, $flushed );
	}
}
