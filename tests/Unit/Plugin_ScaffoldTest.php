<?php
/**
 * Static rules of the domain plugin and its boundary with the theme.
 *
 * @package Daniel_Arella
 */

namespace DanielArella\Tests\Unit;

use DanielArella\Tests\Support\Repo;
use PHPUnit\Framework\TestCase;

/**
 * ADR 0005, ADR 0024, ADR 0026.
 */
final class Plugin_ScaffoldTest extends TestCase {

	/**
	 * First-party PHP files of a directory.
	 *
	 * @param string $dir Directory.
	 * @return array<string, string> Path => contents.
	 */
	private function php_files( string $dir ): array {
		$files    = array();
		$iterator = new \RecursiveIteratorIterator( new \RecursiveDirectoryIterator( $dir, \FilesystemIterator::SKIP_DOTS ) );
		foreach ( $iterator as $file ) {
			if ( 'php' === $file->getExtension() ) {
				$files[ $file->getPathname() ] = Repo::read( $file->getPathname() );
			}
		}
		return $files;
	}

	/**
	 * Plugin header.
	 */
	public function test_plugin_header(): void {
		$main = Repo::read( Repo::plugin() . '/daniel-arella-core.php' );
		$this->assertMatchesRegularExpression( '/^\s*\*\s*Plugin Name:\s*Daniel Arella Core\s*$/m', $main );
		$this->assertMatchesRegularExpression( '/^\s*\*\s*Text Domain:\s*daniel-arella\s*$/m', $main );
		$this->assertMatchesRegularExpression( '/^\s*\*\s*Requires at least:\s*7\.1\s*$/m', $main );
		$this->assertStringContainsString( 'register_activation_hook', $main );
	}

	/**
	 * The theme registers no types, taxonomies or meta.
	 */
	public function test_theme_registers_no_domain(): void {
		foreach ( $this->php_files( Repo::theme() ) as $path => $code ) {
			$this->assertDoesNotMatchRegularExpression( '/\b(register_post_type|register_taxonomy|register_post_meta|register_meta|add_rewrite_rule)\s*\(/', $code, $path );
		}
	}

	/**
	 * Rewrites are flushed only by activation and deactivation.
	 */
	public function test_flush_only_in_install(): void {
		foreach ( $this->php_files( Repo::plugin() ) as $path => $code ) {
			if ( 'install.php' === basename( $path ) ) {
				continue;
			}
			$this->assertStringNotContainsString( 'flush_rewrite_rules', $code, $path );
		}
	}

	/**
	 * No classic metabox, no Customizer, no third-party dependencies.
	 */
	public function test_no_metabox_or_customizer(): void {
		$all = $this->php_files( Repo::plugin() ) + $this->php_files( Repo::theme() );
		foreach ( $all as $path => $code ) {
			$this->assertStringNotContainsString( 'add_meta_box', $code, $path );
			$this->assertStringNotContainsString( 'customize_register', $code, $path );
			$this->assertStringNotContainsString( 'acf_', $code, $path );
		}
	}

	/**
	 * The theme calls plugin functions only after function_exists, and drops
	 * core robots only when the plugin can replace them.
	 */
	public function test_theme_guards_plugin_functions(): void {
		$entry   = Repo::read( Repo::theme() . '/inc/render-entry.php' );
		$listing = Repo::read( Repo::theme() . '/inc/render-listing.php' );
		$content = Repo::read( Repo::theme() . '/inc/content.php' );
		$head    = Repo::read( Repo::theme() . '/inc/head.php' );

		$this->assertStringContainsString( "function_exists( 'da_core_share_enabled' )", $entry );
		$this->assertStringContainsString( "function_exists( 'da_core_is_upcoming' )", $entry );
		$this->assertStringContainsString( "function_exists( 'da_core_is_upcoming' )", $listing );
		$this->assertStringContainsString( "function_exists( 'da_core_start_date_key' )", $listing );
		$this->assertStringContainsString( "function_exists( 'da_core_start_date_key' )", $content );
		$this->assertMatchesRegularExpression( "/function_exists\\(\\s*'da_core_seo_document'\\s*\\)[\\s\\S]{0,180}remove_action\\(\\s*'wp_head',\\s*'wp_robots'/", $head );
		$this->assertDoesNotMatchRegularExpression( "/^remove_action\\(\\s*'wp_head',\\s*'wp_robots'/m", $head );
	}

	/**
	 * Archivo search primes posts in one batch before reading titles.
	 */
	public function test_archive_search_primes_posts(): void {
		$search = Repo::read( Repo::plugin() . '/includes/search.php' );
		$prime  = strpos( $search, '_prime_post_caches' );
		$loop   = strpos( $search, 'foreach ( $ids as $id )' );
		$this->assertNotFalse( $prime );
		$this->assertNotFalse( $loop );
		$this->assertLessThan( $loop, $prime );
	}

	/**
	 * The WordPress suite runs on the host, before the Composer image fallback.
	 */
	public function test_wordpress_suite_runs_on_the_host(): void {
		$script = Repo::read( Repo::root() . '/tools/composer.sh' );
		$suite  = strpos( $script, 'test:wp' );
		$image  = strpos( $script, 'docker run' );
		$this->assertNotFalse( $suite );
		$this->assertNotFalse( $image );
		$this->assertLessThan( $image, $suite );
		$this->assertStringContainsString( 'tools/run-phpunit-wp.sh', $script );
	}

	/**
	 * The contact block editor stores the mailto recipient.
	 */
	public function test_contact_editor_sets_the_recipient(): void {
		$js = Repo::read( Repo::theme() . '/assets/js/blocks-editor.js' );
		$this->assertStringContainsString( "'danielarella/contact-form'", $js );
		$this->assertStringContainsString( 'setAttributes( { email } )', $js );
	}

	/**
	 * The editor panel writes meta through core/editor editPost.
	 */
	public function test_editor_panel_uses_edit_post(): void {
		$js = Repo::read( Repo::plugin() . '/assets/js/editor-panel.js' );
		$this->assertStringContainsString( "'core/editor'", $js );
		$this->assertStringContainsString( 'editPost', $js );
		$this->assertStringContainsString( 'PluginDocumentSettingPanel', $js );
	}
}
