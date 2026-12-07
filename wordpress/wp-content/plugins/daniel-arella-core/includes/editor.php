<?php
/**
 * Block-editor panel for domain and SEO meta (ADR 0026). No metabox.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the panel with the field map it draws.
 */
function da_core_enqueue_editor_panel(): void {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, da_core_public_types(), true ) ) {
		return;
	}
	$path = DA_CORE_DIR . '/assets/js/editor-panel.js';
	wp_enqueue_script(
		'da-core-editor-panel',
		plugins_url( 'assets/js/editor-panel.js', DA_CORE_FILE ),
		array( 'wp-plugins', 'wp-editor', 'wp-data', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-core-data', 'wp-i18n' ),
		(string) filemtime( $path ),
		true
	);
	wp_add_inline_script(
		'da-core-editor-panel',
		'window.daCoreEditor = ' . wp_json_encode(
			array(
				'fields'            => da_core_meta_fields(),
				'seo'               => da_core_seo_fields(),
				'thumbnailRequired' => da_core_thumbnail_required_types(),
				'labels'            => array(
					'domain'        => __( 'Datos de la ficha', 'daniel-arella' ),
					'seo'           => __( 'Buscadores y redes', 'daniel-arella' ),
					'none'          => __( '— Ninguno —', 'daniel-arella' ),
					'choose'        => __( 'Elegir archivo', 'daniel-arella' ),
					'remove'        => __( 'Quitar', 'daniel-arella' ),
					'addEdition'    => __( 'Añadir edición', 'daniel-arella' ),
					'addLink'       => __( 'Añadir enlace de compra', 'daniel-arella' ),
					'edition'       => __( 'Edición', 'daniel-arella' ),
					'thumbnail'     => __( 'Para publicar hace falta una imagen destacada.', 'daniel-arella' ),
					'edition_label' => __( 'Nombre de la edición', 'daniel-arella' ),
					'edition_year'  => __( 'Año', 'daniel-arella' ),
					'publisher'     => __( 'Editorial', 'daniel-arella' ),
					'isbn'          => __( 'ISBN', 'daniel-arella' ),
					'format'        => __( 'Formato', 'daniel-arella' ),
					'cover'         => __( 'Cubierta', 'daniel-arella' ),
					'pdf'           => __( 'PDF', 'daniel-arella' ),
					'epub'          => __( 'EPUB', 'daniel-arella' ),
					'rights'        => __( 'Nota de derechos', 'daniel-arella' ),
					'link_label'    => __( 'Texto del enlace', 'daniel-arella' ),
					'link_url'      => __( 'URL', 'daniel-arella' ),
					'link_source'   => __( 'Tienda o fuente', 'daniel-arella' ),
				),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'da_core_enqueue_editor_panel' );
