<?php
/**
 * /llms.txt, the curated map for agents (ADR 0024, llmstxt.org).
 *
 * The rule is declared on init (in memory) and written to the stored
 * rewrite rules only by activation. Turned off, the route answers 404.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option that turns publishing off. Absent means on.
 */
const DA_CORE_LLMS_OPTION = 'da_core_llms_enabled';

/**
 * Whether /llms.txt is published.
 *
 * @return bool
 */
function da_core_llms_enabled(): bool {
	$value = get_option( DA_CORE_LLMS_OPTION, '1' );
	return ! in_array( $value, array( '0', 0, false, 'no', 'off', '' ), true );
}

/**
 * Declare the route.
 */
function da_core_llms_rewrite(): void {
	add_rewrite_rule( '^llms\.txt$', 'index.php?da_llms=1', 'top' );
}
add_action( 'init', 'da_core_llms_rewrite' );

/**
 * Public query var.
 *
 * @param string[] $vars Query vars.
 * @return string[]
 */
function da_core_llms_query_var( array $vars ): array {
	$vars[] = 'da_llms';
	return $vars;
}
add_filter( 'query_vars', 'da_core_llms_query_var' );

/**
 * Off answers 404.
 *
 * @param array<string, mixed> $query_vars Parsed request.
 * @return array<string, mixed>
 */
function da_core_llms_request( array $query_vars ): array {
	if ( isset( $query_vars['da_llms'] ) && ! da_core_llms_enabled() ) {
		return array( 'error' => '404' );
	}
	return $query_vars;
}
add_filter( 'request', 'da_core_llms_request' );

/**
 * text/plain; charset=utf-8 for the map.
 *
 * @param array<string, string> $headers Headers.
 * @param WP                    $wp      Request.
 * @return array<string, string>
 */
function da_core_llms_headers( array $headers, $wp ): array {
	if ( $wp instanceof WP && ! empty( $wp->query_vars['da_llms'] ) ) {
		$headers['Content-Type'] = 'text/plain; charset=utf-8';
		$headers['X-Robots-Tag'] = 'noindex';
	}
	return $headers;
}
add_filter( 'wp_headers', 'da_core_llms_headers', 10, 2 );

/**
 * Print the map and stop, before canonical redirects touch the path.
 */
function da_core_llms_serve(): void {
	if ( ! get_query_var( 'da_llms' ) || ! da_core_llms_enabled() ) {
		return;
	}
	echo da_core_llms_body(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text/plain; every field is stripped in da_core_llms_line().
	exit;
}
add_action( 'template_redirect', 'da_core_llms_serve', 0 );

/**
 * One single-line, tag-free piece of text.
 *
 * @param string $text Text.
 * @return string
 */
function da_core_llms_clean( string $text ): string {
	$text = wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) );
	$text = preg_replace( '/\s+/u', ' ', $text );
	return trim( str_replace( array( '[', ']' ), array( '(', ')' ), (string) $text ) );
}

/**
 * A list item: - [Title](URL): description.
 *
 * @param string $title       Title.
 * @param string $url         Absolute URL.
 * @param string $description Description.
 * @return string
 */
function da_core_llms_line( string $title, string $url, string $description = '' ): string {
	$line        = '- [' . da_core_llms_clean( $title ) . '](' . esc_url_raw( $url ) . ')';
	$description = da_core_llms_clean( $description );
	return '' === $description ? $line : $line . ': ' . $description;
}

/**
 * Description of a published object for the map.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function da_core_llms_description( WP_Post $post ): string {
	return da_core_post_description( $post );
}

/**
 * Sections: H2 label => post type. Pages first, then books, then the singles.
 *
 * @return array<string, string>
 */
function da_core_llms_sections(): array {
	return array(
		__( 'Páginas', 'daniel-arella' )   => 'page',
		__( 'Libros', 'daniel-arella' )    => 'book',
		__( 'Poemas', 'daniel-arella' )    => 'poem',
		__( 'Ensayos', 'daniel-arella' )   => 'essay',
		__( 'Relatos', 'daniel-arella' )   => 'story',
		__( 'Artículos', 'daniel-arella' ) => 'post',
		__( 'Talleres', 'daniel-arella' )  => 'workshop',
		__( 'Eventos', 'daniel-arella' )   => 'event',
	);
}

/**
 * Build the map from published objects only.
 *
 * @return string
 */
function da_core_llms_body(): string {
	$tagline = (string) get_bloginfo( 'description' );
	$lines   = array(
		'# ' . da_core_llms_clean( (string) get_bloginfo( 'name' ) ),
		'',
		'> ' . da_core_llms_clean( '' !== $tagline ? $tagline : DA_CORE_SITE_DESCRIPTION ),
	);

	foreach ( da_core_llms_sections() as $label => $type ) {
		$posts = get_posts(
			array(
				'post_type'        => $type,
				'post_status'      => 'publish',
				'has_password'     => false,
				'posts_per_page'   => -1,
				'orderby'          => 'page' === $type ? array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				) : 'title',
				'order'            => 'ASC',
				'no_found_rows'    => true,
				'suppress_filters' => false,
			)
		);
		if ( ! $posts ) {
			continue;
		}
		$lines[] = '';
		$lines[] = '## ' . $label;
		$lines[] = '';
		foreach ( $posts as $post ) {
			if ( get_post_meta( $post->ID, '_da_seo_noindex', true ) ) {
				continue;
			}
			$lines[] = da_core_llms_line( get_the_title( $post ), (string) get_permalink( $post ), da_core_llms_description( $post ) );
		}
	}

	$lines[] = '';
	$lines[] = '## Optional';
	$lines[] = '';
	foreach ( da_core_llms_indexes() as $index ) {
		$lines[] = da_core_llms_line( $index['title'], $index['url'], $index['description'] );
	}

	return implode( "\n", $lines ) . "\n";
}

/**
 * Index pages for the Optional section.
 *
 * @return array<int, array{title:string, url:string, description:string}>
 */
function da_core_llms_indexes(): array {
	$indexes = array();
	foreach ( da_core_post_types() as $type => $def ) {
		$indexes[] = array(
			'title'       => $def['plural'],
			'url'         => (string) get_post_type_archive_link( $type ),
			'description' => da_core_archive_description( $type ),
		);
	}
	$indexes[] = array(
		'title'       => __( 'Blog', 'daniel-arella' ),
		'url'         => home_url( user_trailingslashit( 'blog' ) ),
		'description' => da_core_archive_description( 'post' ),
	);
	$archivo   = get_page_by_path( 'archivo' );
	if ( $archivo instanceof WP_Post && 'publish' === $archivo->post_status ) {
		$indexes[] = array(
			'title'       => get_the_title( $archivo ),
			'url'         => (string) get_permalink( $archivo ),
			'description' => '',
		);
	}
	return $indexes;
}
