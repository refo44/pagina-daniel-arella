<?php
/**
 * Custom post types and corpus taxonomies (docs/04 sections 1-3).
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Custom types: public slug, labels, supports, menu icon.
 *
 * @return array<string, array{slug:string, plural:string, singular:string, supports:string[], icon:string}>
 */
function da_core_post_types(): array {
	$work = array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' );
	return array(
		'poem'     => array(
			'slug'     => 'poem',
			'plural'   => __( 'Poemas', 'daniel-arella' ),
			'singular' => __( 'Poema', 'daniel-arella' ),
			'supports' => $work,
			'icon'     => 'dashicons-editor-quote',
		),
		'book'     => array(
			'slug'     => 'book',
			'plural'   => __( 'Libros', 'daniel-arella' ),
			'singular' => __( 'Libro', 'daniel-arella' ),
			'supports' => array( 'title', 'editor', 'thumbnail', 'revisions', 'custom-fields', 'comments' ),
			'icon'     => 'dashicons-book',
		),
		'essay'    => array(
			'slug'     => 'essay',
			'plural'   => __( 'Ensayos', 'daniel-arella' ),
			'singular' => __( 'Ensayo', 'daniel-arella' ),
			'supports' => $work,
			'icon'     => 'dashicons-media-document',
		),
		'story'    => array(
			'slug'     => 'story',
			'plural'   => __( 'Relatos', 'daniel-arella' ),
			'singular' => __( 'Relato', 'daniel-arella' ),
			'supports' => $work,
			'icon'     => 'dashicons-media-text',
		),
		'workshop' => array(
			'slug'     => 'talleres',
			'plural'   => __( 'Talleres', 'daniel-arella' ),
			'singular' => __( 'Taller', 'daniel-arella' ),
			'supports' => $work,
			'icon'     => 'dashicons-welcome-learn-more',
		),
		'event'    => array(
			'slug'     => 'eventos',
			'plural'   => __( 'Eventos', 'daniel-arella' ),
			'singular' => __( 'Evento', 'daniel-arella' ),
			'supports' => $work,
			'icon'     => 'dashicons-calendar-alt',
		),
	);
}

/**
 * Types that need a featured image to be published (docs/04 section 3).
 *
 * @return string[]
 */
function da_core_thumbnail_required_types(): array {
	return array( 'book', 'workshop' );
}

/**
 * Corpus taxonomies: public slug and labels (docs/04 section 2).
 *
 * @return array<string, array{slug:string, plural:string, singular:string}>
 */
function da_core_taxonomies(): array {
	return array(
		'topic'  => array(
			'slug'     => 'tema',
			'plural'   => __( 'Temas', 'daniel-arella' ),
			'singular' => __( 'Tema', 'daniel-arella' ),
		),
		'period' => array(
			'slug'     => 'periodo',
			'plural'   => __( 'Periodos', 'daniel-arella' ),
			'singular' => __( 'Periodo', 'daniel-arella' ),
		),
		'form'   => array(
			'slug'     => 'forma',
			'plural'   => __( 'Formas', 'daniel-arella' ),
			'singular' => __( 'Forma', 'daniel-arella' ),
		),
	);
}

/**
 * Types classified by topic, period and form. Never event.
 *
 * @return string[]
 */
function da_core_corpus_taxonomy_types(): array {
	return array( 'poem', 'book', 'essay', 'story', 'post', 'workshop' );
}

/**
 * Register the custom types.
 */
function da_core_register_post_types(): void {
	foreach ( da_core_post_types() as $type => $def ) {
		register_post_type(
			$type,
			array(
				'labels'          => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
					'menu_name'     => $def['plural'],
					'all_items'     => $def['plural'],
					/* translators: %s: singular type label. */
					'add_new_item'  => sprintf( __( 'Añadir %s', 'daniel-arella' ), mb_strtolower( $def['singular'] ) ),
					/* translators: %s: singular type label. */
					'edit_item'     => sprintf( __( 'Editar %s', 'daniel-arella' ), mb_strtolower( $def['singular'] ) ),
					/* translators: %s: singular type label. */
					'view_item'     => sprintf( __( 'Ver %s', 'daniel-arella' ), mb_strtolower( $def['singular'] ) ),
					/* translators: %s: plural type label. */
					'search_items'  => sprintf( __( 'Buscar %s', 'daniel-arella' ), mb_strtolower( $def['plural'] ) ),
					'not_found'     => __( 'No hay resultados.', 'daniel-arella' ),
				),
				'public'          => true,
				'show_in_rest'    => true,
				'has_archive'     => true,
				'rewrite'         => array(
					'slug'       => $def['slug'],
					'with_front' => false,
					'feeds'      => false,
				),
				'supports'        => $def['supports'],
				'menu_icon'       => $def['icon'],
				'capability_type' => array( $type, $type . 's' ),
				'map_meta_cap'    => true,
				'taxonomies'      => in_array( $type, da_core_corpus_taxonomy_types(), true ) ? array_keys( da_core_taxonomies() ) : array(),
			)
		);
	}
}
add_action( 'init', 'da_core_register_post_types', 5 );

/**
 * Register topic, period and form.
 */
function da_core_register_taxonomies(): void {
	foreach ( da_core_taxonomies() as $taxonomy => $def ) {
		register_taxonomy(
			$taxonomy,
			da_core_corpus_taxonomy_types(),
			array(
				'labels'            => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
					'menu_name'     => $def['plural'],
					/* translators: %s: singular taxonomy label. */
					'add_new_item'  => sprintf( __( 'Añadir %s', 'daniel-arella' ), mb_strtolower( $def['singular'] ) ),
					/* translators: %s: singular taxonomy label. */
					'edit_item'     => sprintf( __( 'Editar %s', 'daniel-arella' ), mb_strtolower( $def['singular'] ) ),
				),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => $def['slug'],
					'with_front'   => false,
					'hierarchical' => false,
				),
			)
		);
	}
}
add_action( 'init', 'da_core_register_taxonomies', 4 );

/**
 * Keep /category/ and /tag/ at the root even though articles live under /blog/
 * (ADR 0023, docs/15).
 *
 * @param array<string, mixed> $args     Taxonomy arguments.
 * @param string               $taxonomy Taxonomy key.
 * @return array<string, mixed>
 */
function da_core_native_taxonomy_args( array $args, string $taxonomy ): array {
	if ( in_array( $taxonomy, array( 'category', 'post_tag' ), true ) && is_array( $args['rewrite'] ?? null ) ) {
		$args['rewrite']['with_front'] = false;
	}
	return $args;
}
add_filter( 'register_taxonomy_args', 'da_core_native_taxonomy_args', 10, 2 );

/**
 * Primitive capabilities of a custom type (no meta caps).
 *
 * @param string $type Post type key.
 * @return string[]
 */
function da_core_primitive_caps( string $type ): array {
	$object = get_post_type_object( $type );
	if ( ! $object ) {
		return array();
	}
	$caps = (array) $object->cap;
	unset( $caps['edit_post'], $caps['read_post'], $caps['delete_post'], $caps['read'] );
	return array_values( array_unique( $caps ) );
}

/**
 * Grant every custom-type capability to administrator and editor.
 */
function da_core_grant_capabilities(): void {
	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			continue;
		}
		foreach ( array_keys( da_core_post_types() ) as $type ) {
			foreach ( da_core_primitive_caps( $type ) as $cap ) {
				$role->add_cap( $cap );
			}
		}
	}
}
