<?php
/**
 * Session 4 gate: one single rendered and compared with static/, and the
 * wptexturize shield on literary text.
 *
 * Shielding switches wptexturize off for the rest of the request (core
 * keeps that in a static), so every test runs in its own process.
 *
 * @package Daniel_Arella
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */

/**
 * Singles of the corpus inside WordPress.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
final class Theme_SingleRenderTest extends WP_UnitTestCase {

	use Plugin_Bench;

	/**
	 * Text wptexturize would curl, dash or replace.
	 */
	private const RAW = 'Blancas -- negras... "jaque" 1.e4 e5 2.Nf3 -- 1-0';

	/**
	 * The bench permalink structure.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->da_restore_meta();
		$this->da_pretty_routes();
	}

	/**
	 * Publish one item with a paragraph of raw text.
	 *
	 * @param string $type  Post type.
	 * @param string $title Title.
	 * @return int
	 */
	private function publish( string $type, string $title ): int {
		return self::factory()->post->create(
			array(
				'post_type'    => $type,
				'post_title'   => $title,
				'post_content' => $this->body( $type, '<!-- wp:paragraph --><p>' . self::RAW . '</p><!-- /wp:paragraph -->' ),
				'post_status'  => 'publish',
			)
		);
	}

	/**
	 * Body as the editor starts it: inside the type's block template group.
	 *
	 * @param string $type  Post type.
	 * @param string $inner Inner blocks.
	 * @return string
	 */
	private function body( string $type, string $inner ): string {
		$template = (array) get_post_type_object( $type )->template;
		if ( ! isset( $template[0][0] ) || 'core/group' !== $template[0][0] ) {
			return $inner;
		}
		$classes = $template[0][1]['className'];
		return '<!-- wp:group {"className":"' . $classes . '","layout":{"type":"default"}} --><div class="wp-block-group ' . $classes . '">'
			. $inner . '</div><!-- /wp:group -->';
	}

	/**
	 * Reading types start with the mock's content-body group, so text
	 * written in the editor keeps the reading layout; the singles' post
	 * content wrapper carries only o-flow, as imported bodies bring their
	 * own content-body (static/ puts content panels beside it).
	 */
	public function test_reading_types_start_with_a_content_body(): void {
		$expected = array(
			'poem'     => 'content-body content-body--reading content-body--poem o-flow',
			'essay'    => 'content-body content-body--reading o-flow',
			'story'    => 'content-body content-body--reading o-flow',
			'post'     => 'content-body content-body--reading o-flow',
			'workshop' => 'content-body content-body--reading o-flow',
		);
		foreach ( $expected as $type => $classes ) {
			$template = get_post_type_object( $type )->template;
			$this->assertSame( 'core/group', $template[0][0], $type );
			$this->assertSame( $classes, $template[0][1]['className'], $type );
		}
		foreach ( array( 'book', 'event', 'page' ) as $type ) {
			$this->assertEmpty( get_post_type_object( $type )->template, $type );
		}
	}

	/**
	 * Poem single: the class names of the matching file in static/poem/.
	 */
	public function test_poem_single_matches_the_mock(): void {
		$older = $this->publish( 'poem', 'Rostro de nadie' );
		$poem  = $this->publish( 'poem', 'Carta abierta de despedida a la poesía' );
		wp_update_post(
			array(
				'ID'        => $older,
				'post_date' => '2020-01-01 00:00:00',
			)
		);
		$this->go_to( get_permalink( $poem ) );
		$this->assertTrue( is_singular( 'poem' ) );
		$page = $this->da_render_template();
		$main = $this->da_main( $page );

		$this->assertSame( 1, substr_count( $page, '<main ' ) );
		$this->assertStringContainsString( 'id="main"', $main );
		$this->assertStringContainsString( 'class="site-header"', $page );
		$this->assertStringContainsString( 'class="site-footer"', $page );

		$missing = array_diff(
			$this->da_classes( $this->da_static_main( 'poem/carta-abierta-de-despedida-a-la-poesia.html' ) ),
			$this->da_classes( $main )
		);
		$this->assertSame( array(), array_values( $missing ), 'classes of the static poem missing from the single' );

		$this->assertStringContainsString( '<p class="content-kicker">Poema</p>', $main );
		$this->assertStringContainsString( '<h1>Carta abierta de despedida a la poesía</h1>', $main );
		$this->assertStringContainsString( '<nav class="entry-nav" aria-label="Navegación del poema">', $main );
		$this->assertStringContainsString( '<a href="' . get_permalink( $older ) . '">Poema anterior</a>', $main );
		$this->assertStringNotContainsString( 'Siguiente poema', $main );
		$this->assertStringContainsString( '<a href="' . home_url( '/archivo/' ) . '">Volver al archivo</a>', $main );
		$this->assertStringNotContainsString( 'comment', $main );
	}

	/**
	 * Poems, essays, stories and articles keep dashes, ellipses, straight
	 * quotes and chess notation as written.
	 */
	public function test_literary_text_is_not_texturized(): void {
		foreach ( array( 'poem', 'essay', 'story', 'post' ) as $type ) {
			$this->go_to( get_permalink( $this->publish( $type, 'Texto ' . $type ) ) );
			$main = $this->da_main( $this->da_render_template() );
			$this->assertStringContainsString( '>' . self::RAW . '</p>', $main, $type );
		}
	}

	/**
	 * A book is not shielded: wptexturize still runs there.
	 */
	public function test_book_is_texturized(): void {
		$this->go_to( get_permalink( $this->publish( 'book', 'Un libro' ) ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringNotContainsString( self::RAW, $main );
		$this->assertStringContainsString( '&#8230;', $main );
	}

	/**
	 * Articles carry the docs/10 comment copy and the share row.
	 */
	public function test_post_single_has_comments_and_share(): void {
		$post = $this->publish( 'post', 'La clavada' );
		$this->go_to( get_permalink( $post ) );
		$main = $this->da_main( $this->da_render_template() );
		$this->assertStringContainsString( '<p class="content-kicker">Artículo</p>', $main );
		$this->assertStringContainsString( '>Ver más artículos</a>', $main );
		$this->assertStringContainsString( 'data-share', $main );
		$this->assertStringContainsString( 'Todavía no hay comentarios.', $main );
		$this->assertStringContainsString( 'Deja un comentario', $main );
		$this->assertStringContainsString( 'Publicar comentario', $main );
		$this->assertStringNotContainsString( 'entry-nav', $main );
		// docs/10 lists three fields, in this order, and no English copy.
		$this->assertStringNotContainsString( 'Cancel reply', $main );
		$this->assertStringNotContainsString( 'wp-comment-cookies-consent', $main );
		$this->assertMatchesRegularExpression( '/>Nombre<.*>Correo<.*>Comentario<\/label>/s', $main );
	}
}
