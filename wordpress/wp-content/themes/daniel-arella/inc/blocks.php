<?php
/**
 * Dynamic presentation blocks of the theme (docs/16 §6).
 *
 * Every block is declared with block.json and rendered by a PHP
 * render_callback that includes a file from template-parts/.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme blocks: directory under blocks/ => render callback.
 *
 * @return array<string, callable>
 */
function daniel_arella_block_callbacks(): array {
	return array(
		'site-header'    => 'daniel_arella_render_site_header',
		'site-footer'    => 'daniel_arella_render_site_footer',
		'archive-intro'  => 'daniel_arella_render_archive_intro',
		'listing'        => 'daniel_arella_render_listing',
		'entry-header'   => 'daniel_arella_render_entry_header',
		'entry-nav'      => 'daniel_arella_render_entry_nav',
		'share'          => 'daniel_arella_render_share',
		'editions'       => 'daniel_arella_render_editions',
		'event-meta'     => 'daniel_arella_render_event_meta',
		'workshop-meta'  => 'daniel_arella_render_workshop_meta',
		'contact-form'   => 'daniel_arella_render_contact_form',
		'not-found'      => 'daniel_arella_render_not_found',
		'chess-notation' => 'daniel_arella_render_chess_notation',
		'chess-diagram'  => 'daniel_arella_render_chess_diagram',
		'chess-exercise' => 'daniel_arella_render_chess_exercise',
	);
}

/**
 * Register the editor script and every theme block.
 */
function daniel_arella_register_blocks(): void {
	wp_register_script(
		'daniel-arella-blocks-editor',
		get_template_directory_uri() . '/assets/js/blocks-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-server-side-render' ),
		DANIEL_ARELLA_VERSION,
		array( 'in_footer' => true )
	);

	$names = array();
	foreach ( daniel_arella_block_callbacks() as $slug => $callback ) {
		$type = register_block_type(
			DANIEL_ARELLA_DIR . '/blocks/' . $slug,
			array( 'render_callback' => $callback )
		);
		if ( $type instanceof WP_Block_Type ) {
			$names[] = $type->name;
		}
	}

	wp_add_inline_script(
		'daniel-arella-blocks-editor',
		'window.danielArellaBlocks = ' . wp_json_encode( array( 'names' => $names ) ) . ';',
		'before'
	);
}
add_action( 'init', 'daniel_arella_register_blocks' );

/**
 * Render a file from template-parts/ with arguments and return its HTML.
 *
 * @param string               $name Template part name without extension.
 * @param array<string, mixed> $args Arguments available as $args in the file.
 * @return string
 */
function daniel_arella_render_template_part( string $name, array $args = array() ): string {
	ob_start();
	get_template_part( 'template-parts/' . $name, null, $args );
	return (string) ob_get_clean();
}

/**
 * Site header: brand, both link lists and the menu button.
 *
 * @return string
 */
function daniel_arella_render_site_header(): string {
	return daniel_arella_render_template_part(
		'header',
		array(
			'links'   => daniel_arella_header_links(),
			'current' => daniel_arella_current_nav(),
		)
	);
}

/**
 * Site footer: mailing list, site map links, legal line and credits.
 *
 * @return string
 */
function daniel_arella_render_site_footer(): string {
	return daniel_arella_render_template_part(
		'footer',
		array( 'links' => daniel_arella_footer_links() )
	);
}

/**
 * Contact form: mailto with a valid address, else the mock's visible form.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_contact_form( array $attributes ): string {
	return daniel_arella_render_template_part(
		'contact-form',
		array( 'email' => (string) ( $attributes['email'] ?? '' ) )
	);
}

/**
 * 404 state of the mock with its two links.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function daniel_arella_render_not_found( array $attributes ): string {
	$title = trim( (string) ( $attributes['title'] ?? '' ) );
	if ( '' === $title ) {
		return '';
	}
	$kicker  = trim( (string) ( $attributes['kicker'] ?? '' ) );
	$message = trim( (string) ( $attributes['message'] ?? '' ) );
	return '<div class="o-container"><section class="state-panel o-flow">'
		. ( '' !== $kicker ? '<p class="content-kicker">' . esc_html( $kicker ) . '</p>' : '' )
		. '<h1>' . esc_html( $title ) . '</h1>'
		. ( '' !== $message ? '<p>' . esc_html( $message ) . '</p>' : '' )
		. '<div class="button-row"><a class="button" href="' . esc_url( home_url( '/archivo/' ) ) . '">' . esc_html__( 'Explorar archivo', 'daniel-arella' ) . '</a>'
		. '<a class="button-link" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Volver', 'daniel-arella' ) . '</a></div>'
		. '</section></div>';
}
