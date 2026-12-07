<?php
/**
 * Domain, import and SEO meta (docs/04, ADR 0007, ADR 0026).
 *
 * Every editable field is show_in_rest and edited in the block-editor panel
 * (assets/js/editor-panel.js) through core/editor editPost.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Editable domain fields per type. `input` tells the panel which control
 * to draw and the sanitizer what to keep.
 *
 * Inputs: text, textarea, url, date (Y-m-d), number, book (book post ID),
 * media (attachment ID), editions (book_editions group).
 *
 * @return array<string, array<string, array{input:string, label:string}>>
 */
function da_core_meta_fields(): array {
	$book_order = array(
		'input' => 'number',
		'label' => __( 'Orden en el libro', 'daniel-arella' ),
	);
	return array(
		'poem'     => array(
			'poem_book'      => array(
				'input' => 'book',
				'label' => __( 'Libro', 'daniel-arella' ),
			),
			'book_order'     => $book_order,
			'poem_video_url' => array(
				'input' => 'url',
				'label' => __( 'Video (YouTube o Vimeo)', 'daniel-arella' ),
			),
		),
		'book'     => array(
			'book_subtitle'         => array(
				'input' => 'text',
				'label' => __( 'Subtítulo', 'daniel-arella' ),
			),
			'book_abstract'         => array(
				'input' => 'textarea',
				'label' => __( 'Resumen', 'daniel-arella' ),
			),
			'book_rights_note'      => array(
				'input' => 'textarea',
				'label' => __( 'Nota de derechos', 'daniel-arella' ),
			),
			'book_editions'         => array(
				'input' => 'editions',
				'label' => __( 'Ediciones', 'daniel-arella' ),
			),
			'book_featured_edition' => array(
				'input' => 'number',
				'label' => __( 'Edición destacada (número en la lista, 0 = ninguna)', 'daniel-arella' ),
			),
		),
		'essay'    => array(
			'essay_abstract' => array(
				'input' => 'textarea',
				'label' => __( 'Resumen', 'daniel-arella' ),
			),
			'essay_book'     => array(
				'input' => 'book',
				'label' => __( 'Libro', 'daniel-arella' ),
			),
			'book_order'     => $book_order,
		),
		'story'    => array(
			'story_book' => array(
				'input' => 'book',
				'label' => __( 'Libro', 'daniel-arella' ),
			),
			'book_order' => $book_order,
		),
		'workshop' => array(
			'workshop_start_date'  => array(
				'input' => 'date',
				'label' => __( 'Fecha de inicio', 'daniel-arella' ),
			),
			'workshop_end_date'    => array(
				'input' => 'date',
				'label' => __( 'Fecha de cierre', 'daniel-arella' ),
			),
			'workshop_place'       => array(
				'input' => 'text',
				'label' => __( 'Lugar o modalidad', 'daniel-arella' ),
			),
			'workshop_status'      => array(
				'input' => 'text',
				'label' => __( 'Estado', 'daniel-arella' ),
			),
			'workshop_signup_url'  => array(
				'input' => 'url',
				'label' => __( 'Enlace de inscripción', 'daniel-arella' ),
			),
			'workshop_program_pdf' => array(
				'input' => 'media',
				'label' => __( 'Programa (PDF)', 'daniel-arella' ),
			),
			'workshop_book'        => array(
				'input' => 'book',
				'label' => __( 'Libro', 'daniel-arella' ),
			),
		),
		'event'    => array(
			'event_start_date' => array(
				'input' => 'date',
				'label' => __( 'Fecha de inicio', 'daniel-arella' ),
			),
			'event_end_date'   => array(
				'input' => 'date',
				'label' => __( 'Fecha de cierre', 'daniel-arella' ),
			),
			'event_place'      => array(
				'input' => 'text',
				'label' => __( 'Lugar', 'daniel-arella' ),
			),
			'event_role'       => array(
				'input' => 'text',
				'label' => __( 'Participación', 'daniel-arella' ),
			),
			'event_program'    => array(
				'input' => 'textarea',
				'label' => __( 'Programa', 'daniel-arella' ),
			),
			'event_book'       => array(
				'input' => 'book',
				'label' => __( 'Libro presentado', 'daniel-arella' ),
			),
		),
	);
}

/**
 * SEO fields, on every public type.
 *
 * @return array<string, array{input:string, label:string}>
 */
function da_core_seo_fields(): array {
	return array(
		'_da_seo_title'       => array(
			'input' => 'text',
			'label' => __( 'Título para buscadores', 'daniel-arella' ),
		),
		'_da_seo_description' => array(
			'input' => 'textarea',
			'label' => __( 'Descripción para buscadores', 'daniel-arella' ),
		),
		'_da_seo_image'       => array(
			'input' => 'media',
			'label' => __( 'Imagen para compartir', 'daniel-arella' ),
		),
		'_da_seo_noindex'     => array(
			'input' => 'toggle',
			'label' => __( 'Pedir a los buscadores que no indexen', 'daniel-arella' ),
		),
	);
}

/**
 * Types that carry SEO and import meta.
 *
 * @return string[]
 */
function da_core_public_types(): array {
	return array_merge( array_keys( da_core_post_types() ), array( 'post', 'page' ) );
}

/**
 * REST schema and sanitizer for one input kind.
 *
 * @param string $input Input kind.
 * @return array{type:string, schema:array<string, mixed>, default:mixed, sanitize:callable}
 */
function da_core_meta_spec( string $input ): array {
	switch ( $input ) {
		case 'number':
		case 'book':
		case 'media':
			return array(
				'type'     => 'integer',
				'schema'   => array(
					'type'    => 'integer',
					'minimum' => 0,
				),
				'default'  => 0,
				'sanitize' => 'absint',
			);
		case 'toggle':
			return array(
				'type'     => 'boolean',
				'schema'   => array( 'type' => 'boolean' ),
				'default'  => false,
				'sanitize' => 'rest_sanitize_boolean',
			);
		case 'url':
			return array(
				'type'     => 'string',
				'schema'   => array( 'type' => 'string' ),
				'default'  => '',
				'sanitize' => 'esc_url_raw',
			);
		case 'date':
			return array(
				'type'     => 'string',
				'schema'   => array(
					'type'    => 'string',
					'pattern' => '^(\d{4}-\d{2}-\d{2})?$',
				),
				'default'  => '',
				'sanitize' => 'da_core_sanitize_date',
			);
		case 'textarea':
			return array(
				'type'     => 'string',
				'schema'   => array( 'type' => 'string' ),
				'default'  => '',
				'sanitize' => 'sanitize_textarea_field',
			);
		case 'editions':
			return array(
				'type'     => 'array',
				'schema'   => da_core_editions_schema(),
				'default'  => array(),
				'sanitize' => 'da_core_sanitize_editions',
			);
		default:
			return array(
				'type'     => 'string',
				'schema'   => array( 'type' => 'string' ),
				'default'  => '',
				'sanitize' => 'sanitize_text_field',
			);
	}
}

/**
 * Schema of the book_editions repeatable group (docs/04 section 3, book).
 *
 * @return array<string, mixed>
 */
function da_core_editions_schema(): array {
	$string  = array( 'type' => 'string' );
	$integer = array(
		'type'    => 'integer',
		'minimum' => 0,
	);
	return array(
		'type'  => 'array',
		'items' => array(
			'type'                 => 'object',
			'additionalProperties' => false,
			'properties'           => array(
				'edition_label'       => $string,
				'edition_year'        => $string,
				'edition_publisher'   => $string,
				'edition_isbn'        => $string,
				'edition_cover'       => $integer,
				'edition_format'      => $string,
				'edition_buy_links'   => array(
					'type'  => 'array',
					'items' => array(
						'type'                 => 'object',
						'additionalProperties' => false,
						'properties'           => array(
							'link_label'  => $string,
							'link_url'    => $string,
							'link_source' => $string,
						),
					),
				),
				'edition_pdf'         => $integer,
				'edition_epub'        => $integer,
				'edition_rights_note' => $string,
			),
		),
	);
}

/**
 * Keep an ISO date (Y-m-d) or nothing.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function da_core_sanitize_date( $value ): string {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( 1 !== preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
		return '';
	}
	[ $year, $month, $day ] = array_map( 'intval', explode( '-', $value ) );
	return checkdate( $month, $day, $year ) ? $value : '';
}

/**
 * Sanitize the editions group. Unknown keys are dropped.
 *
 * @param mixed $value Raw value.
 * @return array<int, array<string, mixed>>
 */
function da_core_sanitize_editions( $value ): array {
	if ( ! is_array( $value ) ) {
		return array();
	}
	$clean = array();
	foreach ( $value as $edition ) {
		if ( ! is_array( $edition ) ) {
			continue;
		}
		$links = array();
		foreach ( (array) ( $edition['edition_buy_links'] ?? array() ) as $link ) {
			if ( ! is_array( $link ) ) {
				continue;
			}
			$links[] = array(
				'link_label'  => sanitize_text_field( (string) ( $link['link_label'] ?? '' ) ),
				'link_url'    => esc_url_raw( (string) ( $link['link_url'] ?? '' ) ),
				'link_source' => sanitize_text_field( (string) ( $link['link_source'] ?? '' ) ),
			);
		}
		$clean[] = array(
			'edition_label'       => sanitize_text_field( (string) ( $edition['edition_label'] ?? '' ) ),
			'edition_year'        => sanitize_text_field( (string) ( $edition['edition_year'] ?? '' ) ),
			'edition_publisher'   => sanitize_text_field( (string) ( $edition['edition_publisher'] ?? '' ) ),
			'edition_isbn'        => sanitize_text_field( (string) ( $edition['edition_isbn'] ?? '' ) ),
			'edition_cover'       => absint( $edition['edition_cover'] ?? 0 ),
			'edition_format'      => sanitize_text_field( (string) ( $edition['edition_format'] ?? '' ) ),
			'edition_buy_links'   => $links,
			'edition_pdf'         => absint( $edition['edition_pdf'] ?? 0 ),
			'edition_epub'        => absint( $edition['edition_epub'] ?? 0 ),
			'edition_rights_note' => sanitize_textarea_field( (string) ( $edition['edition_rights_note'] ?? '' ) ),
		);
	}
	return $clean;
}

/**
 * Only users who can edit the post may write its meta through REST.
 *
 * @param bool   $allowed  Unused.
 * @param string $meta_key Unused.
 * @param int    $post_id  Post ID.
 * @return bool
 */
function da_core_meta_auth( $allowed, $meta_key, $post_id ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundBeforeLastUsed -- Core signature.
	return current_user_can( 'edit_post', (int) $post_id );
}

/**
 * Register one meta key on a type.
 *
 * @param string $type  Post type.
 * @param string $key   Meta key.
 * @param string $input Input kind.
 */
function da_core_register_field( string $type, string $key, string $input ): void {
	$spec = da_core_meta_spec( $input );
	register_post_meta(
		$type,
		$key,
		array(
			'type'              => $spec['type'],
			'single'            => true,
			'default'           => $spec['default'],
			'sanitize_callback' => $spec['sanitize'],
			'auth_callback'     => 'da_core_meta_auth',
			'show_in_rest'      => array( 'schema' => $spec['schema'] ),
		)
	);
}

/**
 * Register domain, SEO and import meta.
 */
function da_core_register_meta(): void {
	foreach ( da_core_meta_fields() as $type => $fields ) {
		foreach ( $fields as $key => $field ) {
			da_core_register_field( $type, $key, $field['input'] );
		}
	}
	foreach ( da_core_public_types() as $type ) {
		foreach ( da_core_seo_fields() as $key => $field ) {
			da_core_register_field( $type, $key, $field['input'] );
		}
		// Import identity (ADR 0007): written by WP-CLI only, never by REST.
		foreach ( array( '_da_source_key', '_da_source_hash' ) as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
					'show_in_rest'      => false,
				)
			);
		}
	}
}
add_action( 'init', 'da_core_register_meta', 6 );

/**
 * Refuse to publish a book or a workshop without a featured image.
 *
 * @param stdClass        $prepared Post about to be saved.
 * @param WP_REST_Request $request  Request.
 * @return stdClass|WP_Error
 */
function da_core_require_thumbnail( $prepared, WP_REST_Request $request ) {
	$id     = isset( $prepared->ID ) ? (int) $prepared->ID : 0;
	$status = $prepared->post_status ?? ( $id ? get_post_status( $id ) : 'draft' );
	if ( ! in_array( $status, array( 'publish', 'future' ), true ) ) {
		return $prepared;
	}
	$featured = $request->has_param( 'featured_media' )
		? (int) $request['featured_media']
		: ( $id ? (int) get_post_thumbnail_id( $id ) : 0 );
	if ( $featured > 0 ) {
		return $prepared;
	}
	return new WP_Error(
		'da_core_thumbnail_required',
		__( 'Este contenido necesita una imagen destacada para publicarse.', 'daniel-arella' ),
		array( 'status' => 400 )
	);
}
foreach ( da_core_thumbnail_required_types() as $da_core_type ) {
	add_filter( "rest_pre_insert_{$da_core_type}", 'da_core_require_thumbnail', 10, 2 );
}
unset( $da_core_type );
