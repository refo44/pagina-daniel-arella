<?php
/**
 * Importer for migration/payload.json (tools/extract-payload.php).
 *
 * wp da-core migrate validate | plan | import [--apply]
 *
 * Import is a dry run unless --apply is given. Apply creates the objects
 * whose source key is missing and skips the rest, so a second apply
 * changes nothing. Each body is one core/html block; the media it uses
 * is copied from static/ into the library.
 *
 * @package Daniel_Arella_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Comment the extractor leaves where the gallery grid was.
 */
const DA_CORE_MIGRATE_GALLERY_MARK = '<!--da:gallery-->';

/**
 * Files the importer copies into the library, by extension. A fixed map:
 * upload_mimes refuses svg and bib, and nothing here is a user upload.
 *
 * @return array<string, string>
 */
function da_core_migrate_mimes(): array {
	return array(
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png'  => 'image/png',
		'gif'  => 'image/gif',
		'webp' => 'image/webp',
		'svg'  => 'image/svg+xml',
		'pdf'  => 'application/pdf',
		'bib'  => 'text/plain',
	);
}

/**
 * Whether a path is a media file under static/assets/, with no dot segment.
 *
 * @param mixed $path Path from the payload.
 * @return bool
 */
function da_core_migrate_safe_path( $path ): bool {
	if ( ! is_string( $path ) || ! preg_match( '~^assets/(?:[A-Za-z0-9_-][A-Za-z0-9._-]*/)*[A-Za-z0-9_-][A-Za-z0-9._-]*$~', $path ) ) {
		return false;
	}
	return isset( da_core_migrate_mimes()[ strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) ] );
}

/**
 * Read a payload file.
 *
 * @param string $file Path to payload.json.
 * @return array|WP_Error
 */
function da_core_migrate_load( string $file ) {
	if ( ! is_readable( $file ) ) {
		/* translators: %s: file path. */
		return new WP_Error( 'da_core_migrate_missing', sprintf( __( 'No se puede leer %s.', 'daniel-arella' ), $file ) );
	}
	$payload = wp_json_file_decode( $file, array( 'associative' => true ) );
	if ( ! is_array( $payload ) ) {
		/* translators: %s: file path. */
		return new WP_Error( 'da_core_migrate_json', sprintf( __( '%s no es JSON válido.', 'daniel-arella' ), $file ) );
	}
	return $payload;
}

/**
 * Problems that stop an import. An empty list means the payload is valid.
 *
 * @param array $payload Decoded payload.
 * @return string[]
 */
function da_core_migrate_validate( array $payload ): array {
	if ( 1 !== ( $payload['schema'] ?? null ) ) {
		return array( 'schema: se esperaba 1' );
	}
	if ( ! isset( $payload['items'] ) || ! is_array( $payload['items'] ) ) {
		return array( 'items: falta la lista' );
	}
	$errors = array();
	$keys   = array();
	$types  = da_core_public_types();
	foreach ( $payload['items'] as $index => $item ) {
		$key   = is_array( $item ) && is_string( $item['key'] ?? null ) ? $item['key'] : '#' . $index;
		$type  = $item['type'] ?? '';
		$slug  = $item['slug'] ?? '';
		$where = $key . ': ';
		if ( ! is_array( $item ) ) {
			$errors[] = $where . 'no es un objeto';
			continue;
		}
		if ( isset( $keys[ $key ] ) ) {
			$errors[] = $where . 'clave repetida';
		}
		$keys[ $key ] = true;
		if ( ! in_array( $type, $types, true ) ) {
			$errors[] = $where . 'tipo desconocido ' . ( is_string( $type ) ? $type : '' );
		}
		if ( ! is_string( $slug ) || '' === $slug || sanitize_title( $slug ) !== $slug ) {
			$errors[] = $where . 'slug no válido';
		} elseif ( $key !== $type . ':' . $slug ) {
			$errors[] = $where . 'la clave no es tipo:slug';
		}
		if ( ! is_string( $item['title'] ?? null ) || '' === trim( $item['title'] ) ) {
			$errors[] = $where . 'sin título';
		}
		if ( ! is_string( $item['source_hash'] ?? null ) || ! preg_match( '/^[0-9a-f]{64}$/', $item['source_hash'] ) ) {
			$errors[] = $where . 'source_hash no es sha256';
		}
		if ( ! is_string( $item['html'] ?? '' ) ) {
			$errors[] = $where . 'html no es texto';
		}
		$paths = (array) ( $item['media'] ?? array() );
		if ( is_array( $item['featured_image'] ?? null ) ) {
			$paths[] = $item['featured_image']['src'] ?? null;
		}
		foreach ( (array) ( $item['gallery'] ?? array() ) as $entry ) {
			$paths[] = is_array( $entry ) ? ( $entry['src'] ?? null ) : null;
		}
		foreach ( $paths as $path ) {
			if ( ! da_core_migrate_safe_path( $path ) ) {
				$errors[] = $where . 'medio no válido ' . ( is_string( $path ) ? $path : '' );
			}
		}
	}
	foreach ( (array) ( $payload['terms'] ?? array() ) as $term ) {
		$taxonomy = is_array( $term ) ? ( $term['taxonomy'] ?? '' ) : '';
		if ( ! is_string( $taxonomy ) || ! taxonomy_exists( $taxonomy ) ) {
			$errors[] = 'término: taxonomía desconocida ' . ( is_string( $taxonomy ) ? $taxonomy : '' );
		} elseif ( ! is_string( $term['slug'] ?? null ) || ! is_string( $term['name'] ?? null ) ) {
			$errors[] = 'término: falta slug o nombre en ' . $taxonomy;
		}
	}
	return $errors;
}

/**
 * Object imported under a source key, or 0.
 *
 * @param string $key Source key, type:slug.
 * @return int
 */
function da_core_migrate_find( string $key ): int {
	$ids = get_posts(
		array(
			'post_type'        => da_core_public_types(),
			'post_status'      => 'any',
			'meta_key'         => '_da_source_key', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'       => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Object of a type that already owns a slug, or 0.
 *
 * @param string $type Post type.
 * @param string $slug Slug.
 * @return int
 */
function da_core_migrate_slug_owner( string $type, string $slug ): int {
	global $wpdb;
	return (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name = %s AND post_status NOT IN ('trash', 'auto-draft', 'inherit') LIMIT 1",
			$type,
			$slug
		)
	);
}

/**
 * What import would do with each item: create, skip (key exists) or
 * conflict (the slug belongs to an object without a key).
 *
 * @param array $payload Valid payload.
 * @return array<int, array{key:string, action:string, id:int, changed:bool}>
 */
function da_core_migrate_plan( array $payload ): array {
	$rows = array();
	foreach ( $payload['items'] as $item ) {
		$id      = da_core_migrate_find( $item['key'] );
		$action  = 'skip';
		$changed = false;
		if ( $id ) {
			$changed = get_post_meta( $id, '_da_source_hash', true ) !== $item['source_hash'];
		} else {
			$id     = da_core_migrate_slug_owner( $item['type'], $item['slug'] );
			$action = $id ? 'conflict' : 'create';
		}
		$rows[] = array(
			'key'     => $item['key'],
			'action'  => $action,
			'id'      => $id,
			'changed' => $changed,
		);
	}
	return $rows;
}

/**
 * Run the import. Without $apply nothing is written.
 *
 * @param array  $payload Valid payload.
 * @param string $static_dir  Folder the media paths are relative to.
 * @param bool   $apply   Write to the site.
 * @return array{dry_run:bool, create:string[], skip:string[], conflict:string[], changed:string[], media:int, warnings:string[]}
 */
function da_core_migrate_import( array $payload, string $static_dir, bool $apply = false ): array {
	$report = array(
		'dry_run'  => ! $apply,
		'create'   => array(),
		'skip'     => array(),
		'conflict' => array(),
		'changed'  => array(),
		'media'    => 0,
		'warnings' => array(),
	);
	foreach ( da_core_migrate_plan( $payload ) as $row ) {
		$report[ $row['action'] ][] = $row['key'];
		if ( $row['changed'] ) {
			$report['changed'][] = $row['key'];
		}
	}
	if ( ! $apply ) {
		return $report;
	}

	// The bodies are the mock's markup (iframes, forms, SVG); WP-CLI runs
	// without a user, so kses would strip them.
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	kses_remove_filters();
	try {
		$created = array();
		foreach ( $payload['items'] as $item ) {
			if ( in_array( $item['key'], $report['create'], true ) ) {
				$id = da_core_migrate_create( $item, $static_dir, $report );
				if ( $id ) {
					$created[ $item['key'] ] = $id;
				}
			}
		}
		da_core_migrate_terms( (array) ( $payload['terms'] ?? array() ), $created, $report );
		if ( isset( $created['page:inicio'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $created['page:inicio'] );
		}
	} finally {
		if ( $kses ) {
			kses_init_filters();
		}
	}
	return $report;
}

/**
 * Create one object with its body, meta, featured image and terms.
 *
 * @param array  $item   Payload item.
 * @param string $static_dir Static folder.
 * @param array  $report Report, updated.
 * @return int Post ID, or 0.
 */
function da_core_migrate_create( array $item, string $static_dir, array &$report ): int {
	$featured = is_array( $item['featured_image'] ?? null ) ? $item['featured_image'] : null;
	$urls     = array();
	foreach ( (array) ( $item['media'] ?? array() ) as $path ) {
		$alt = $featured && $featured['src'] === $path ? (string) ( $featured['alt'] ?? '' ) : '';
		$id  = da_core_migrate_media( $path, $static_dir, $alt, $report );
		if ( $id ) {
			$urls[ $path ] = (string) wp_get_attachment_url( $id );
		}
	}
	$html    = da_core_migrate_rewrite( (string) ( $item['html'] ?? '' ), $urls, $report );
	$content = da_core_migrate_content( $html, (array) ( $item['gallery'] ?? array() ), $static_dir, $report );

	$postarr = array(
		'post_type'    => $item['type'],
		'post_status'  => 'publish',
		'post_title'   => $item['title'],
		'post_name'    => $item['slug'],
		'post_excerpt' => (string) ( $item['excerpt'] ?? '' ),
		'post_content' => $content,
		'post_author'  => da_core_migrate_author(),
	);
	$date    = (string) ( $item['date'] ?? '' );
	if ( '' !== $date ) {
		$valid = DateTimeImmutable::createFromFormat( '!Y-m-d', $date );
		if ( $valid && $valid->format( 'Y-m-d' ) === $date && $date <= current_time( 'Y-m-d' ) ) {
			$postarr['post_date']     = $date . ' 00:00:00';
			$postarr['post_date_gmt'] = get_gmt_from_date( $postarr['post_date'] );
		} else {
			$report['warnings'][] = $item['key'] . ': fecha ignorada ' . $date;
		}
	}
	$id = wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $id ) ) {
		$report['warnings'][] = $item['key'] . ': ' . $id->get_error_message();
		return 0;
	}
	update_post_meta( $id, '_da_source_key', $item['key'] );
	update_post_meta( $id, '_da_source_hash', $item['source_hash'] );

	$fields = da_core_meta_fields()[ $item['type'] ] ?? array();
	foreach ( (array) ( $item['meta'] ?? array() ) as $key => $value ) {
		if ( isset( $fields[ $key ] ) ) {
			update_post_meta( $id, $key, wp_slash( $value ) );
		} else {
			$report['warnings'][] = $item['key'] . ': campo sin registrar ' . $key;
		}
	}
	if ( $featured ) {
		$thumbnail = da_core_migrate_media( $featured['src'], $static_dir, (string) ( $featured['alt'] ?? '' ), $report );
		if ( $thumbnail ) {
			set_post_thumbnail( $id, $thumbnail );
		}
	}
	foreach ( (array) ( $item['terms'] ?? array() ) as $taxonomy => $names ) {
		if ( ! is_object_in_taxonomy( $item['type'], $taxonomy ) ) {
			$report['warnings'][] = $item['key'] . ': no admite ' . $taxonomy;
			continue;
		}
		$ids = array();
		foreach ( (array) $names as $name ) {
			$term = term_exists( $name, $taxonomy );
			if ( ! $term ) {
				$term = wp_insert_term( $name, $taxonomy );
			}
			if ( is_array( $term ) ) {
				$ids[] = (int) $term['term_id'];
			}
		}
		wp_set_object_terms( $id, $ids, $taxonomy );
	}
	return (int) $id;
}

/**
 * First administrator, so imported objects have an author.
 *
 * @return int
 */
function da_core_migrate_author(): int {
	$ids = get_users(
		array(
			'role'    => 'administrator',
			'number'  => 1,
			'orderby' => 'ID',
			'fields'  => 'ID',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Copy one static/ file into the library, once. Attachments are found
 * again by their _da_source_path.
 *
 * @param string $path   Path under static/.
 * @param string $static_dir Static folder.
 * @param string $alt    Alt text, for images that have none yet.
 * @param array  $report Report, updated.
 * @return int Attachment ID, or 0.
 */
function da_core_migrate_media( string $path, string $static_dir, string $alt, array &$report ): int {
	$found = get_posts(
		array(
			'post_type'        => 'attachment',
			'post_status'      => 'inherit',
			'meta_key'         => '_da_source_path', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'       => $path, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);
	if ( $found ) {
		$id = (int) $found[0];
		if ( '' !== $alt && '' === get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $alt ) );
		}
		return $id;
	}

	$root   = realpath( $static_dir );
	$source = realpath( trailingslashit( $static_dir ) . $path );
	if ( ! da_core_migrate_safe_path( $path ) || ! $root || ! $source || ! str_starts_with( $source, trailingslashit( $root ) ) || ! is_file( $source ) ) {
		$report['warnings'][] = 'medio no encontrado ' . $path;
		return 0;
	}
	$mime    = da_core_migrate_mimes()[ strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) ];
	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		$report['warnings'][] = 'uploads: ' . $uploads['error'];
		return 0;
	}
	$name   = wp_unique_filename( $uploads['path'], basename( $path ) );
	$target = trailingslashit( $uploads['path'] ) . $name;
	if ( ! copy( $source, $target ) ) {
		$report['warnings'][] = 'no se pudo copiar ' . $path;
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => $mime,
			'post_title'     => sanitize_text_field( pathinfo( $path, PATHINFO_FILENAME ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
			'guid'           => trailingslashit( $uploads['url'] ) . $name,
		),
		$target,
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $target );
		$report['warnings'][] = $path . ': ' . $id->get_error_message();
		return 0;
	}
	update_post_meta( $id, '_da_source_path', $path );
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $alt ) );
	}
	if ( str_starts_with( $mime, 'image/' ) && 'image/svg+xml' !== $mime ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
	}
	++$report['media'];
	return (int) $id;
}

/**
 * Point /assets/ links at the library, and the mock's icons and
 * illustrations at the theme's copies. Routes stay as they are.
 *
 * @param string                $html   Body.
 * @param array<string, string> $urls   Library URL by static path.
 * @param array                 $report Report, updated.
 * @return string
 */
function da_core_migrate_rewrite( string $html, array $urls, array &$report ): string {
	return (string) preg_replace_callback(
		'~\b(src|href)="/(assets/([^"#?]+))([^"]*)"~',
		static function ( array $m ) use ( $urls, &$report ): string {
			if ( isset( $urls[ $m[2] ] ) ) {
				return $m[1] . '="' . esc_url( $urls[ $m[2] ] ) . $m[4] . '"';
			}
			if ( preg_match( '~^(icons|illustrations)/~', $m[3] ) ) {
				$file = 'assets/images/' . $m[3];
				if ( file_exists( get_theme_file_path( $file ) ) ) {
					return $m[1] . '="' . esc_url( get_theme_file_uri( $file ) ) . $m[4] . '"';
				}
			}
			$report['warnings'][] = 'enlace sin destino /' . $m[2];
			return $m[0];
		},
		$html
	);
}

/**
 * Wrap a body as core/html, with a core/gallery where the extractor left
 * its mark. Empty HTML gives empty content.
 *
 * @param string $html    Body.
 * @param array  $gallery Gallery entries {src, alt}.
 * @param string $static_dir  Static folder.
 * @param array  $report  Report, updated.
 * @return string
 */
function da_core_migrate_content( string $html, array $gallery, string $static_dir, array &$report ): string {
	$blocks = array();
	foreach ( explode( DA_CORE_MIGRATE_GALLERY_MARK, $html, 2 ) as $index => $part ) {
		if ( 1 === $index ) {
			$blocks[] = da_core_migrate_gallery( $gallery, $static_dir, $report );
		}
		$part = trim( $part );
		if ( '' !== $part ) {
			$blocks[] = "<!-- wp:html -->\n" . $part . "\n<!-- /wp:html -->";
		}
	}
	return implode( "\n\n", array_filter( $blocks ) );
}

/**
 * A core/gallery of library images with the core lightbox and no links
 * (no album or attachment URLs).
 *
 * @param array  $entries Gallery entries {src, alt}.
 * @param string $static_dir  Static folder.
 * @param array  $report  Report, updated.
 * @return string
 */
function da_core_migrate_gallery( array $entries, string $static_dir, array &$report ): string {
	$images = '';
	foreach ( $entries as $entry ) {
		$alt = (string) ( $entry['alt'] ?? '' );
		$id  = da_core_migrate_media( (string) ( $entry['src'] ?? '' ), $static_dir, $alt, $report );
		if ( ! $id ) {
			continue;
		}
		$url     = wp_get_attachment_image_url( $id, 'large' );
		$images .= get_comment_delimited_block_content(
			'core/image',
			array(
				'id'              => $id,
				'sizeSlug'        => 'large',
				'linkDestination' => 'none',
				'lightbox'        => array( 'enabled' => true ),
			),
			'<figure class="wp-block-image size-large"><img src="' . esc_url( $url ? $url : (string) wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>'
		) . "\n";
	}
	if ( '' === $images ) {
		return '';
	}
	return get_comment_delimited_block_content(
		'core/gallery',
		array(
			'linkTo'    => 'none',
			'className' => 'gallery-grid',
		),
		"<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped gallery-grid\">\n" . $images . '</figure>'
	);
}

/**
 * Create the payload's terms and attach them to the objects created in
 * this run. Types without the taxonomy (pages) are left out.
 *
 * @param array            $terms   Payload terms.
 * @param array<string,int> $created Post ID by source key.
 * @param array            $report  Report, updated.
 */
function da_core_migrate_terms( array $terms, array $created, array &$report ): void {
	foreach ( $terms as $term ) {
		$taxonomy = $term['taxonomy'];
		$existing = get_term_by( 'slug', $term['slug'], $taxonomy );
		$term_id  = $existing ? (int) $existing->term_id : 0;
		if ( ! $term_id ) {
			$inserted = wp_insert_term( $term['name'], $taxonomy, array( 'slug' => $term['slug'] ) );
			if ( is_wp_error( $inserted ) ) {
				$report['warnings'][] = $taxonomy . ':' . $term['slug'] . ': ' . $inserted->get_error_message();
				continue;
			}
			$term_id = (int) $inserted['term_id'];
		}
		foreach ( (array) ( $term['members'] ?? array() ) as $key ) {
			if ( ! isset( $created[ $key ] ) ) {
				continue;
			}
			if ( is_object_in_taxonomy( get_post_type( $created[ $key ] ), $taxonomy ) ) {
				wp_set_object_terms( $created[ $key ], array( $term_id ), $taxonomy, true );
			} else {
				$report['warnings'][] = $key . ': no admite ' . $taxonomy . ':' . $term['slug'];
			}
		}
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/migrate-cli.php';
}
