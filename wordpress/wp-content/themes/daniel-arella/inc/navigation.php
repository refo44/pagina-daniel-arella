<?php
/**
 * Header and footer link lists (docs/14) and the active item.
 *
 * @package Daniel_Arella
 */

defined( 'ABSPATH' ) || exit;

/**
 * Header links, in the order of docs/14 §2.
 *
 * @return array{primary: array<int, array{key: string, label: string, path: string}>, secondary: array<int, array{key: string, label: string, path: string}>}
 */
function daniel_arella_header_links(): array {
	return array(
		'primary'   => array(
			array(
				'key'   => 'home',
				'label' => __( 'Inicio', 'daniel-arella' ),
				'path'  => '/',
			),
			array(
				'key'   => 'archivo',
				'label' => __( 'Archivo', 'daniel-arella' ),
				'path'  => '/archivo/',
			),
			array(
				'key'   => 'libros',
				'label' => __( 'Libros', 'daniel-arella' ),
				'path'  => '/book/',
			),
			array(
				'key'   => 'autor',
				'label' => __( 'Sobre el autor', 'daniel-arella' ),
				'path'  => '/sobre-el-autor/',
			),
			array(
				'key'   => 'servicios',
				'label' => __( 'Servicios editoriales', 'daniel-arella' ),
				'path'  => '/servicios-editoriales/',
			),
			array(
				'key'   => 'talleres',
				'label' => __( 'Talleres', 'daniel-arella' ),
				'path'  => '/talleres/',
			),
			array(
				'key'   => 'contacto',
				'label' => __( 'Contacto', 'daniel-arella' ),
				'path'  => '/contacto/',
			),
		),
		'secondary' => array(
			array(
				'key'   => 'blog',
				'label' => __( 'Blog', 'daniel-arella' ),
				'path'  => '/blog/',
			),
			array(
				'key'   => 'eventos',
				'label' => __( 'Eventos', 'daniel-arella' ),
				'path'  => '/eventos/',
			),
			array(
				'key'   => 'galeria',
				'label' => __( 'Galería', 'daniel-arella' ),
				'path'  => '/galeria/',
			),
			array(
				'key'   => 'multimedia',
				'label' => __( 'Videos y audios', 'daniel-arella' ),
				'path'  => '/multimedia/',
			),
		),
	);
}

/**
 * Footer links, in the fixed order of docs/14 §2.
 *
 * @return array<int, array{label: string, path: string}>
 */
function daniel_arella_footer_links(): array {
	return array(
		array(
			'label' => __( 'Servicios editoriales', 'daniel-arella' ),
			'path'  => '/servicios-editoriales/',
		),
		array(
			'label' => __( 'Prensa', 'daniel-arella' ),
			'path'  => '/prensa/',
		),
		array(
			'label' => __( 'Derechos y permisos', 'daniel-arella' ),
			'path'  => '/derechos/',
		),
		array(
			'label' => __( 'Contacto', 'daniel-arella' ),
			'path'  => '/contacto/',
		),
		array(
			'label' => __( 'Correspondencia', 'daniel-arella' ),
			'path'  => '/correspondencia/',
		),
		array(
			'label' => __( 'Ver todo el sitio', 'daniel-arella' ),
			'path'  => '/sitemap/',
		),
	);
}

/**
 * Header item that matches the current request, as the mock's body
 * data-nav did. Empty when no header item applies.
 *
 * @return string
 */
function daniel_arella_current_nav(): string {
	if ( is_front_page() ) {
		return 'home';
	}

	$pages = array(
		'archivo'               => 'archivo',
		'sobre-el-autor'        => 'autor',
		'servicios-editoriales' => 'servicios',
		'contacto'              => 'contacto',
		'galeria'               => 'galeria',
		'multimedia'            => 'multimedia',
	);
	if ( is_page() ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		return $pages[ $slug ] ?? '';
	}

	$types = array(
		'poem'     => 'archivo',
		'essay'    => 'archivo',
		'story'    => 'archivo',
		'book'     => 'libros',
		'workshop' => 'talleres',
		'event'    => 'eventos',
		'post'     => 'blog',
	);
	if ( is_singular() ) {
		return $types[ get_post_type() ] ?? '';
	}
	if ( is_post_type_archive() ) {
		$type = get_query_var( 'post_type' );
		$type = is_array( $type ) ? reset( $type ) : $type;
		return $types[ $type ] ?? '';
	}
	if ( is_tax( array( 'topic', 'period', 'form' ) ) || is_search() ) {
		return 'archivo';
	}
	if ( is_home() || is_category() || is_tag() ) {
		return 'blog';
	}
	return '';
}
