<?php
/**
 * Theme supports and core behaviour the design does not use.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Editor styles: the same ITCSS layers as the front end.
 */
function daniel_arella_setup(): void {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style(
		array(
			'assets/css/settings.css',
			'assets/css/generic.css',
			'assets/css/elements.css',
			'assets/css/objects.css',
			'assets/css/components.css',
			'assets/css/utilities.css',
		)
	);
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'daniel_arella_setup' );

/**
 * Reading types open with the mock's content-body group, so text written
 * in the editor keeps the reading layout of static/.
 *
 * @param array  $args Post type arguments.
 * @param string $type Post type.
 * @return array
 */
function daniel_arella_post_type_template( array $args, string $type ): array {
	$reading = 'content-body content-body--reading o-flow';
	$classes = array(
		'poem'     => 'content-body content-body--reading content-body--poem o-flow',
		'essay'    => $reading,
		'story'    => $reading,
		'post'     => $reading,
		'workshop' => $reading,
	);
	if ( isset( $classes[ $type ] ) ) {
		$args['template'] = array(
			array(
				'core/group',
				array(
					'className' => $classes[ $type ],
					'layout'    => array( 'type' => 'default' ),
				),
			),
		);
	}
	return $args;
}
add_filter( 'register_post_type_args', 'daniel_arella_post_type_template', 10, 2 );

// Patterns from the WordPress.org directory are not part of the design.
add_filter( 'should_load_remote_block_patterns', '__return_false' );

// The mock's skip link ("Saltar al contenido") is the only one. Core's
// block-template skip link is removed.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );

/**
 * Print the mock's skip link as the first element of the body.
 */
function daniel_arella_skip_link(): void {
	printf(
		'<a class="u-visually-hidden" href="#main">%s</a>' . "\n",
		esc_html__( 'Saltar al contenido', 'daniel-arella' )
	);
}
add_action( 'wp_body_open', 'daniel_arella_skip_link', 5 );

/**
 * Comment fields in the docs/10 order: Nombre, Correo, Comentario.
 *
 * @param array<string, string> $fields Field markup by name.
 * @return array<string, string>
 */
function daniel_arella_comment_fields( array $fields ): array {
	if ( isset( $fields['comment'] ) ) {
		$comment = $fields['comment'];
		unset( $fields['comment'] );
		$fields['comment'] = $comment;
	}
	return $fields;
}
add_filter( 'comment_form_fields', 'daniel_arella_comment_fields' );
