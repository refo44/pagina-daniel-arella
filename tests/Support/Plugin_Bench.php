<?php
/**
 * Put back the plugin state the wp-phpunit harness clears between tests.
 *
 * WP_UnitTestCase::tear_down() unregisters every meta key, and post types
 * and taxonomies registered on the bootstrap init (plain permalinks) carry
 * no permastruct. The bench runs with /blog/%postname%/.
 *
 * @package Daniel_Arella
 */

/**
 * Helpers for tests that load the daniel-arella-core plugin.
 */
trait Plugin_Bench {

	/**
	 * Register the plugin meta again.
	 */
	protected function da_restore_meta(): void {
		da_core_register_meta();
	}

	/**
	 * Pretty permalinks as the bench serves them, with the plugin's
	 * post type and taxonomy permastructs in the stored rules.
	 */
	protected function da_pretty_routes(): void {
		$this->set_permalink_structure( '/blog/%postname%/' );
		create_initial_taxonomies();
		da_core_register_taxonomies();
		da_core_register_post_types();
		$this->set_permalink_structure( '/blog/%postname%/' );
	}

	/**
	 * Inicio as the static front page, as the importer leaves the site.
	 *
	 * @return int Page ID.
	 */
	protected function da_static_front_page(): int {
		$page = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'inicio',
				'post_title'  => 'Inicio',
				'post_status' => 'publish',
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page );
		return $page;
	}

	/**
	 * Render the block template the current request resolves to, the way
	 * wp-includes/template-loader.php picks it.
	 *
	 * @return string
	 */
	protected function da_render_template(): string {
		$GLOBALS['_wp_current_template_content'] = '';
		$GLOBALS['_wp_current_template_id']      = '';
		$tags                                    = array(
			'is_404'               => 'get_404_template',
			'is_search'            => 'get_search_template',
			'is_front_page'        => 'get_front_page_template',
			'is_home'              => 'get_home_template',
			'is_post_type_archive' => 'get_post_type_archive_template',
			'is_tax'               => 'get_taxonomy_template',
			'is_single'            => 'get_single_template',
			'is_page'              => 'get_page_template',
			'is_category'          => 'get_category_template',
			'is_tag'               => 'get_tag_template',
			'is_archive'           => 'get_archive_template',
		);
		$template                                = '';
		foreach ( $tags as $tag => $getter ) {
			if ( $tag() ) {
				$template = $getter();
				if ( $template ) {
					break;
				}
			}
		}
		if ( ! $template ) {
			get_index_template();
		}
		return get_the_block_template_html();
	}

	/**
	 * The main element of an HTML document.
	 *
	 * @param string $html Document.
	 * @return string
	 */
	protected function da_main( string $html ): string {
		return preg_match( '#<main\b[^>]*>.*</main>#s', $html, $m ) ? $m[0] : '';
	}

	/**
	 * Class names used in an HTML fragment.
	 *
	 * @param string $html Fragment.
	 * @return string[]
	 */
	protected function da_classes( string $html ): array {
		preg_match_all( '/\bclass="([^"]*)"/', $html, $m );
		$names = preg_split( '/\s+/', trim( implode( ' ', $m[1] ) ) );
		$names = array_values( array_unique( array_filter( $names ) ) );
		sort( $names );
		return $names;
	}

	/**
	 * Main element of a static mock page.
	 *
	 * @param string $relative Path under static/.
	 * @return string
	 */
	protected function da_static_main( string $relative ): string {
		return $this->da_main( \DanielArella\Tests\Support\Repo::read( \DanielArella\Tests\Support\Repo::static_mock() . '/' . $relative ) );
	}
}
