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
	 * The editor panel writes meta through core/editor editPost.
	 */
	public function test_editor_panel_uses_edit_post(): void {
		$js = Repo::read( Repo::plugin() . '/assets/js/editor-panel.js' );
		$this->assertStringContainsString( "'core/editor'", $js );
		$this->assertStringContainsString( 'editPost', $js );
		$this->assertStringContainsString( 'PluginDocumentSettingPanel', $js );
	}
}
