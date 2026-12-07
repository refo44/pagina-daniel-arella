<?php
/**
 * Document head additions owned by the theme.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Copyright notice (ADR 0028).
 */
function daniel_arella_copyright_meta(): void {
	printf(
		'<meta name="copyright" content="%s">' . "\n",
		esc_attr__( '© 2026 Daniel Arella. Derechos reservados.', 'daniel-arella' )
	);
}
add_action( 'wp_head', 'daniel_arella_copyright_meta', 2 );

/**
 * Favicons from the mock, unless a site icon is set in the admin.
 * The web app manifest is not linked.
 */
function daniel_arella_favicons(): void {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_template_directory_uri() . '/assets/images/favicon/';
	printf( '<link rel="icon" href="%s">' . "\n", esc_url( $base . 'favicon.ico' ) );
	printf( '<link rel="icon" href="%s" type="image/svg+xml" sizes="any">' . "\n", esc_url( $base . 'favicon.svg' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'daniel_arella_favicons', 3 );

/*
 * SEO (ADR 0026): the plugin builds the document, the theme prints it.
 * Core's title tag, canonical and robots meta are replaced, not doubled.
 */
remove_action( 'wp_head', '_wp_render_title_tag', 1 );
remove_action( 'wp_head', 'rel_canonical' );
// Core robots stay when the plugin cannot replace them (a noindex site
// would otherwise publish with no robots meta).
if ( function_exists( 'da_core_seo_document' ) ) {
	remove_action( 'wp_head', 'wp_robots', 1 );
}

/**
 * Drop core's title tag once the template is loaded: locate_block_template()
 * adds _block_template_render_title_tag to wp_head after this file runs.
 */
function daniel_arella_remove_core_title(): void {
	remove_action( 'wp_head', '_block_template_render_title_tag', 1 );
	remove_action( 'wp_head', '_wp_render_title_tag', 1 );
}
add_action( 'wp_head', 'daniel_arella_remove_core_title', 0 );

/**
 * Print the plugin's SEO document. Without the plugin, print the site name.
 */
function daniel_arella_seo_head(): void {
	if ( ! function_exists( 'da_core_seo_document' ) ) {
		printf( '<title>%s</title>' . "\n", esc_html( get_bloginfo( 'name' ) ) );
		return;
	}
	$doc = da_core_seo_document();
	printf( '<title>%s</title>' . "\n", esc_html( $doc['title'] ) );
	if ( '' !== $doc['description'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $doc['description'] ) );
	}
	printf( '<meta name="robots" content="%s">' . "\n", esc_attr( $doc['robots'] ) );
	if ( '' !== $doc['canonical'] ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $doc['canonical'] ) );
	}
	foreach ( $doc['og'] as $property => $content ) {
		$value = in_array( $property, array( 'og:url', 'og:image' ), true ) ? esc_url( $content ) : esc_attr( $content );
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	foreach ( $doc['twitter'] as $name => $content ) {
		$value = 'twitter:image' === $name ? esc_url( $content ) : esc_attr( $content );
		printf( '<meta name="%s" content="%s">' . "\n", esc_attr( $name ), $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}
add_action( 'wp_head', 'daniel_arella_seo_head', 1 );
