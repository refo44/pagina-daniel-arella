<?php
/**
 * Front-end styles and scripts.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the ITCSS stack and the ported mock behaviour.
 */
function daniel_arella_enqueue_assets(): void {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'daniel-arella', $uri . '/assets/css/main.css', array( 'global-styles' ), DANIEL_ARELLA_VERSION );
	wp_add_inline_style( 'daniel-arella', daniel_arella_font_variables_css() );

	wp_enqueue_script(
		'daniel-arella',
		$uri . '/assets/js/main.js',
		array(),
		DANIEL_ARELLA_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'daniel_arella_enqueue_assets' );

/**
 * The theme's CSS replaces the core block library stylesheet on the front.
 * Global Styles stays: it carries the palette and the font families.
 */
function daniel_arella_dequeue_block_library(): void {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'daniel_arella_dequeue_block_library', 100 );

/**
 * Convert a Global Styles font-family value to CSS.
 *
 * Accepts a preset reference (var:preset|font-family|slug), a CSS variable,
 * or a plain family list. Anything else is dropped.
 *
 * @param mixed $value Raw value from Global Styles.
 * @return string CSS value, or '' when unusable.
 */
function daniel_arella_font_family_value( $value ): string {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return '';
	}
	$value = trim( $value );

	if ( preg_match( '/^var:preset\|font-family\|([a-z0-9-]+)$/', $value, $match ) ) {
		return 'var(--wp--preset--font-family--' . $match[1] . ')';
	}
	if ( preg_match( '/^var\(--wp--preset--font-family--[a-z0-9-]+\)$/', $value ) ) {
		return $value;
	}
	if ( preg_match( '/^[A-Za-z0-9 ,"\'_-]+$/', $value ) ) {
		return $value;
	}
	return '';
}

/**
 * Custom properties that carry the families chosen in Styles into the
 * component CSS (body text, headings, links).
 *
 * @return string
 */
function daniel_arella_font_variables_css(): string {
	$map = array(
		'--da-font-body'    => array( 'typography', 'fontFamily' ),
		'--da-font-heading' => array( 'elements', 'heading', 'typography', 'fontFamily' ),
		'--da-font-link'    => array( 'elements', 'link', 'typography', 'fontFamily' ),
	);

	$declarations = '';
	foreach ( $map as $property => $path ) {
		$value = daniel_arella_font_family_value( wp_get_global_styles( $path ) );
		if ( '' !== $value ) {
			$declarations .= $property . ':' . $value . ';';
		}
	}

	return '' === $declarations ? '' : ':root{' . $declarations . '}';
}
