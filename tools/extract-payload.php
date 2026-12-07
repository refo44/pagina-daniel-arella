<?php
/**
 * Extract the migration payload from the static mock (Session 5, ADR 0007).
 *
 *   php tools/extract-payload.php [static-dir] [payload.json]
 *
 * Reads only the main element of each corpus file in static/. Drops script,
 * template, header, footer and nav, and every part a block template renders
 * (entry header, cover, data sidebar, share row, entry navigation). Writes
 * migration/payload.json: one item per source key (page:inicio, poem:{slug},
 * event:{slug}...) with a sha256 hash of the source file. Deterministic: the
 * same static/ gives the same bytes.
 *
 * Archives, taxonomy pages, parts and the 404 are not items: templates
 * render them. Taxonomy pages give term names and members; archive cards
 * give excerpts, dates and covers.
 *
 * @package Daniel_Arella
 */

const EXTRACT_PAYLOAD_GALLERY_MARK = '<!--da:gallery-->';

/**
 * Static folders of each single type.
 *
 * @return array<string, string> Folder => post type.
 */
function extract_payload_folders(): array {
	return array(
		'poem'     => 'poem',
		'book'     => 'book',
		'essay'    => 'essay',
		'story'    => 'story',
		'eventos'  => 'event',
		'talleres' => 'workshop',
	);
}

/**
 * Pages imported as WordPress Pages.
 *
 * @return string[]
 */
function extract_payload_pages(): array {
	return array( 'archivo', 'sobre-el-autor', 'correspondencia', 'contacto', 'servicios-editoriales', 'prensa', 'derechos', 'multimedia', 'galeria' );
}

/**
 * Source key of a static file, or null when a template renders it.
 *
 * @param string $relative Path under static/.
 * @return array{key: string, type: string, slug: string, route: string}|null
 */
function extract_payload_key( string $relative ): ?array {
	$relative = ltrim( str_replace( '\\', '/', $relative ), '/' );
	$make     = static function ( string $type, string $slug, string $route ): array {
		return array(
			'key'   => $type . ':' . $slug,
			'type'  => $type,
			'slug'  => $slug,
			'route' => $route,
		);
	};

	if ( 'index.html' === $relative ) {
		return $make( 'page', 'inicio', '/' );
	}
	if ( 'sitemap.html' === $relative ) {
		return $make( 'page', 'sitemap', '/sitemap/' );
	}
	if ( preg_match( '#^([a-z]+)/([a-z0-9-]+)\.html$#', $relative, $m ) && 'index' !== $m[2] ) {
		$folders = extract_payload_folders();
		return isset( $folders[ $m[1] ] ) ? $make( $folders[ $m[1] ], $m[2], '/' . $m[1] . '/' . $m[2] . '/' ) : null;
	}
	if ( preg_match( '#^blog/([a-z0-9-]+)/index\.html$#', $relative, $m ) ) {
		return $make( 'post', $m[1], '/blog/' . $m[1] . '/' );
	}
	if ( preg_match( '#^([a-z0-9-]+)/index\.html$#', $relative, $m ) && in_array( $m[1], extract_payload_pages(), true ) ) {
		return $make( 'page', $m[1], '/' . $m[1] . '/' );
	}
	return null;
}

/**
 * Parse a static file.
 *
 * @param string $file Absolute path.
 * @return DOMDocument
 */
function extract_payload_load( string $file ): DOMDocument {
	$html = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- CLI tool, local file.
	if ( false === $html ) {
		throw new RuntimeException( 'Cannot read ' . $file );
	}
	$doc      = new DOMDocument();
	$previous = libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );
	return $doc;
}

/**
 * Normalize a path with dot segments.
 *
 * @param string $path Path relative to static/.
 * @return string
 */
function extract_payload_normalize( string $path ): string {
	$parts = array();
	foreach ( explode( '/', $path ) as $segment ) {
		if ( '' === $segment || '.' === $segment ) {
			continue;
		}
		if ( '..' === $segment ) {
			array_pop( $parts );
			continue;
		}
		$parts[] = $segment;
	}
	return implode( '/', $parts );
}

/**
 * Resolve a link of a static file.
 *
 * @param string $relative Source path under static/.
 * @param string $value    Attribute value.
 * @return array{url: string, asset: string}|null Root-relative URL and asset path, or null to keep the value.
 */
function extract_payload_resolve( string $relative, string $value ): ?array {
	$value = trim( $value );
	if ( '' === $value || preg_match( '#^([a-z][a-z0-9+.-]*:|//|\#)#i', $value ) ) {
		return null;
	}
	$suffix = '';
	if ( preg_match( '/^([^?#]*)([?#].*)$/', $value, $m ) ) {
		$value  = $m[1];
		$suffix = $m[2];
	}
	$dir  = dirname( $relative );
	$path = extract_payload_normalize( ( '.' === $dir ? '' : $dir . '/' ) . $value );
	$dirs = '' === $value || str_ends_with( $value, '/' );

	if ( str_starts_with( $path, 'assets/' ) ) {
		return array(
			'url'   => '/' . $path . $suffix,
			'asset' => $path,
		);
	}
	if ( 'index.html' === basename( $path ) ) {
		$path = dirname( $path );
		$path = '.' === $path ? '' : $path;
		$dirs = true;
	} elseif ( str_ends_with( $path, '.html' ) ) {
		$path = substr( $path, 0, -5 );
		$dirs = true;
	}
	$url = '/' . $path;
	if ( $dirs && '/' !== $url ) {
		$url .= '/';
	}
	return array(
		'url'   => $url . $suffix,
		'asset' => '',
	);
}

/**
 * Whether an asset is copied into the media library. Icons and
 * illustrations ship with the theme.
 *
 * @param string $asset Path under static/.
 * @return bool
 */
function extract_payload_is_media( string $asset ): bool {
	return (bool) preg_match( '#^assets/(images/.+\.(jpe?g|png|gif|webp|svg)|pdf/.+\.pdf|bib/.+\.bib)$#i', $asset );
}

/**
 * Rewrite links and media of a subtree; collect media paths.
 *
 * @param DOMElement $root     Subtree.
 * @param string     $relative Source path.
 * @param string[]   $media    Media paths, by reference.
 */
function extract_payload_rewrite( DOMElement $root, string $relative, array &$media ): void {
	$xpath = new DOMXPath( $root->ownerDocument );
	foreach ( iterator_to_array( $xpath->query( './/*[@data-route]', $root ) ) as $node ) {
		$node->removeAttribute( 'data-route' );
	}
	foreach ( iterator_to_array( $xpath->query( './/*[@href or @src]', $root ) ) as $node ) {
		foreach ( array( 'href', 'src' ) as $attribute ) {
			if ( ! $node->hasAttribute( $attribute ) ) {
				continue;
			}
			$resolved = extract_payload_resolve( $relative, $node->getAttribute( $attribute ) );
			if ( null === $resolved ) {
				continue;
			}
			$node->setAttribute( $attribute, $resolved['url'] );
			if ( '' !== $resolved['asset'] && extract_payload_is_media( $resolved['asset'] ) ) {
				$media[] = $resolved['asset'];
			}
		}
	}
}

/**
 * Remove nodes.
 *
 * @param iterable<DOMNode> $nodes Nodes.
 */
function extract_payload_remove( iterable $nodes ): void {
	foreach ( is_array( $nodes ) ? $nodes : iterator_to_array( $nodes ) as $node ) {
		if ( $node->parentNode ) {
			$node->parentNode->removeChild( $node );
		}
	}
}

/**
 * Replace an element with its children.
 *
 * @param DOMElement $node Element.
 */
function extract_payload_unwrap( DOMElement $node ): void {
	$parent = $node->parentNode;
	while ( $node->firstChild ) {
		$parent->insertBefore( $node->firstChild, $node );
	}
	$parent->removeChild( $node );
}

/**
 * HTML of the children of a node, trimmed, without blank lines.
 *
 * @param DOMNode $node Node.
 * @return string
 */
function extract_payload_inner( DOMNode $node ): string {
	$html = '';
	foreach ( $node->childNodes as $child ) {
		$html .= $node->ownerDocument->saveHTML( $child );
	}
	return trim( (string) preg_replace( '/\n[ \t]*(?=\n)/', '', $html ) );
}

/**
 * Text of a node with collapsed spaces.
 *
 * @param DOMNode|null $node Node.
 * @return string
 */
function extract_payload_text( ?DOMNode $node ): string {
	return null === $node ? '' : trim( (string) preg_replace( '/\s+/u', ' ', $node->textContent ) );
}

/**
 * A Spanish date in words as Y-m-d, or '' without a full date.
 *
 * @param string $text Text such as "Inicio: 7 de abril de 2027" or "domingo 29 sep 2024".
 * @return string
 */
function extract_payload_spanish_date( string $text ): string {
	$months = array(
		'ene' => 1,
		'feb' => 2,
		'mar' => 3,
		'abr' => 4,
		'may' => 5,
		'jun' => 6,
		'jul' => 7,
		'ago' => 8,
		'sep' => 9,
		'set' => 9,
		'oct' => 10,
		'nov' => 11,
		'dic' => 12,
	);
	if ( ! preg_match( '/(\d{1,2})\s+(?:de\s+)?(\p{L}+)\.?\s+(?:de\s+)?(\d{4})/u', mb_strtolower( $text ), $m ) ) {
		return '';
	}
	$month = $months[ mb_substr( $m[2], 0, 3 ) ] ?? 0;
	$day   = (int) $m[1];
	$year  = (int) $m[3];
	return $month && checkdate( $month, $day, $year ) ? sprintf( '%04d-%02d-%02d', $year, $month, $day ) : '';
}

/**
 * Start and end of a Spanish date or range such as "28 de abril al 5 de
 * mayo de 2020", where the start borrows the end's year. '' when absent.
 *
 * @param string $text Text.
 * @return array{0: string, 1: string}
 */
function extract_payload_spanish_range( string $text ): array {
	if ( preg_match( '/(\d{1,2})\s+(?:de\s+)?(\p{L}+)\s+al\s+(.+)$/u', $text, $m ) ) {
		$end = extract_payload_spanish_date( $m[3] );
		if ( '' !== $end ) {
			$start = extract_payload_spanish_date( $m[1] . ' de ' . $m[2] . ' de ' . substr( $end, 0, 4 ) );
			return array( $start, '' !== $start ? $end : '' );
		}
	}
	return array( extract_payload_spanish_date( $text ), '' );
}

/**
 * A full Y-m-d date, or '' for a partial one such as a bare year.
 *
 * @param string $value Datetime attribute.
 * @return string
 */
function extract_payload_ymd( string $value ): string {
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})/', $value, $m ) ) {
		return '';
	}
	return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ? $m[0] : '';
}

/**
 * Labelled lines ("Label: value") of content-meta paragraphs.
 *
 * @param DOMXPath $xpath XPath.
 * @param DOMNode  $root  Subtree.
 * @return array<string, string> First value per label.
 */
function extract_payload_lines( DOMXPath $xpath, DOMNode $root ): array {
	$lines = array();
	foreach ( $xpath->query( './/p[contains(concat(" ", normalize-space(@class), " "), " content-meta ")]', $root ) as $p ) {
		$text = extract_payload_text( $p );
		if ( preg_match( '/^([^:]+):\s*(.+)$/u', $text, $m ) && ! isset( $lines[ $m[1] ] ) ) {
			$lines[ $m[1] ] = $m[2];
		}
	}
	return $lines;
}

/**
 * XPath test for a class.
 *
 * @param string $name Class.
 * @return string
 */
function extract_payload_class( string $name ): string {
	return 'contains(concat(" ", normalize-space(@class), " "), " ' . $name . ' ")';
}

/**
 * Cards and rows of the type archives, by route: excerpt, date, cover, meta.
 *
 * @param string $static_dir Static directory.
 * @return array<string, array{excerpt: string, date: string, meta: string, image: array{src: string, alt: string}|null}>
 */
function extract_payload_cards( string $static_dir ): array {
	static $cache = array();
	if ( isset( $cache[ $static_dir ] ) ) {
		return $cache[ $static_dir ];
	}
	$cards    = array();
	$archives = array();
	foreach ( array_keys( extract_payload_folders() ) as $folder ) {
		$archives[] = $folder . '/index.html';
	}
	$archives[] = 'blog/index.html';
	foreach ( $archives as $archive ) {
		if ( ! is_file( $static_dir . '/' . $archive ) ) {
			continue;
		}
		$doc   = extract_payload_load( $static_dir . '/' . $archive );
		$xpath = new DOMXPath( $doc );
		foreach ( $xpath->query( '//main//article[' . extract_payload_class( 'card' ) . ' or ' . extract_payload_class( 'archive-row' ) . ']' ) as $card ) {
			$route = '';
			foreach ( $xpath->query( './/a[@href]', $card ) as $link ) {
				$resolved = extract_payload_resolve( $archive, $link->getAttribute( 'href' ) );
				$member   = null !== $resolved && '' === $resolved['asset'] ? extract_payload_route_key( $resolved['url'] ) : null;
				// A workshop card also links to Contacto: the item is the single.
				if ( null !== $member && ! str_starts_with( $member, 'page:' ) ) {
					$route = $resolved['url'];
					break;
				}
			}
			if ( '' === $route || isset( $cards[ $route ] ) ) {
				continue;
			}
			$excerpt = $xpath->query( './/p[' . extract_payload_class( 'card__excerpt' ) . '] | ./p[not(@class)]', $card )->item( 0 );
			$time    = $xpath->query( './/time[@datetime]', $card )->item( 0 );
			$meta    = $xpath->query( './/p[' . extract_payload_class( 'card__meta' ) . ' or ' . extract_payload_class( 'archive-row__meta' ) . ']', $card )->item( 0 );
			$img     = $xpath->query( './/img[' . extract_payload_class( 'card__cover' ) . ']', $card )->item( 0 );
			$image   = null;
			if ( $img instanceof DOMElement ) {
				$resolved = extract_payload_resolve( $archive, $img->getAttribute( 'src' ) );
				$image    = null !== $resolved && extract_payload_is_media( $resolved['asset'] ) ? array(
					'src' => $resolved['asset'],
					'alt' => $img->getAttribute( 'alt' ),
				) : null;
			}
			$cards[ $route ] = array(
				'excerpt' => extract_payload_text( $excerpt ),
				'date'    => $time instanceof DOMElement ? extract_payload_ymd( $time->getAttribute( 'datetime' ) ) : '',
				'meta'    => extract_payload_text( $meta ),
				'image'   => $image,
			);
		}
	}
	$cache[ $static_dir ] = $cards;
	return $cards;
}

/**
 * Source key of a root-relative route, or null.
 *
 * @param string $route Route such as /poem/x/.
 * @return string|null
 */
function extract_payload_route_key( string $route ): ?string {
	$path = trim( (string) preg_replace( '/[?#].*$/', '', $route ), '/' );
	if ( '' === $path ) {
		return 'page:inicio';
	}
	$candidates = array( $path . '/index.html', $path . '.html' );
	foreach ( $candidates as $candidate ) {
		$key = extract_payload_key( $candidate );
		if ( null !== $key ) {
			return $key['key'];
		}
	}
	return null;
}

/**
 * Type-specific meta from the sidebar and header lines.
 *
 * @param string                $type  Post type.
 * @param array<string, string> $lines Labelled lines.
 * @param string                $date  Start date already known, Y-m-d or ''.
 * @param string[]|null         $used  Receives the labels a field took.
 * @return array<string, mixed>
 */
function extract_payload_meta( string $type, array $lines, string $date, ?array &$used = null ): array {
	$meta = array();
	$used = array();
	$take = static function ( array $labels ) use ( $lines, &$used ): string {
		foreach ( $labels as $label ) {
			if ( isset( $lines[ $label ] ) ) {
				$used[] = $label;
				return $lines[ $label ];
			}
		}
		return '';
	};
	if ( 'event' === $type || 'workshop' === $type ) {
		$end = '';
		foreach ( array( 'Fecha', 'Inicio', 'Fechas' ) as $label ) {
			if ( ! isset( $lines[ $label ] ) ) {
				continue;
			}
			list( $from, $to ) = extract_payload_spanish_range( $lines[ $label ] );
			if ( '' !== $from ) {
				$date = '' === $date ? $from : $date;
				$end  = $to;
				break;
			}
		}
		if ( '' !== $date ) {
			$meta[ $type . '_start_date' ] = $date;
			// The block renders the date, so the date lines go with it,
			// even one the parser could not read (such as "24 abril").
			foreach ( array( 'Fecha', 'Inicio', 'Fechas' ) as $label ) {
				if ( isset( $lines[ $label ] ) ) {
					$used[] = $label;
				}
			}
		}
		if ( '' !== $end && $end > $date ) {
			$meta[ $type . '_end_date' ] = $end;
		}
		$place = $take( 'event' === $type ? array( 'Lugar', 'Ciudad' ) : array( 'Lugar', 'Modalidad' ) );
		if ( '' !== $place ) {
			$meta[ $type . '_place' ] = $place;
		}
	}
	if ( 'event' === $type ) {
		$role = $take( array( 'Rol', 'Participación' ) );
		if ( '' !== $role ) {
			$meta['event_role'] = $role;
		}
		$program = $take( array( 'Programa' ) );
		if ( '' !== $program ) {
			$meta['event_program'] = $program;
		}
	}
	if ( 'workshop' === $type ) {
		$status = $take( array( 'Estado' ) );
		if ( '' !== $status ) {
			$meta['workshop_status'] = $status;
		}
	}
	if ( 'book' === $type ) {
		$edition   = array();
		$publisher = $take( array( 'Editorial' ) );
		if ( '' !== $publisher ) {
			$edition['edition_publisher'] = $publisher;
		}
		foreach ( array( 'Año', 'Primera edición' ) as $label ) {
			if ( isset( $lines[ $label ] ) && preg_match( '/^\d{4}$/', $lines[ $label ] ) ) {
				$edition['edition_year'] = $lines[ $label ];
				$used[]                  = $label;
				break;
			}
		}
		$isbn = $take( array( 'ISBN' ) );
		if ( '' !== $isbn ) {
			$edition['edition_isbn'] = $isbn;
		}
		if ( $edition ) {
			$meta['book_editions'] = array( $edition );
		}
		// The editions block names the site's author; another author stays.
		if ( 'Daniel Arella' === ( $lines['Autor'] ?? '' ) ) {
			$used[] = 'Autor';
		}
	}
	return $meta;
}

/**
 * Prepare the mock's aside for the content: the template's sidebar block
 * renders the back links and the lines in $used, so they go; every other
 * panel and line stays.
 *
 * @param DOMXPath   $xpath XPath of the document.
 * @param DOMElement $aside Aside next to the article.
 * @param string[]   $used  Labels a field took.
 * @return bool Whether anything is left.
 */
function extract_payload_aside( DOMXPath $xpath, DOMElement $aside, array $used ): bool {
	extract_payload_remove( $xpath->query( './/script | .//template | .//footer | .//nav | .//header', $aside ) );
	// The block renders the back and contact links; other links stay.
	foreach ( iterator_to_array( $xpath->query( './div[' . extract_payload_class( 'button-row' ) . ']', $aside ) ) as $row ) {
		foreach ( iterator_to_array( $xpath->query( './/a', $row ) ) as $link ) {
			$text = extract_payload_text( $link );
			if ( in_array( $text, array( 'Contacto', 'Solicitar inscripción' ), true ) || str_starts_with( $text, 'Volver a ' ) ) {
				$link->parentNode->removeChild( $link );
			}
		}
		if ( 0 === $xpath->query( './/a', $row )->length ) {
			$row->parentNode->removeChild( $row );
		}
	}
	$titles = array( 'Ficha bibliográfica', 'Datos del evento', 'Datos del taller' );
	foreach ( iterator_to_array( $xpath->query( './div[h2]', $aside ) ) as $panel ) {
		$heading = $xpath->query( './h2', $panel )->item( 0 );
		if ( ! in_array( extract_payload_text( $heading ), $titles, true ) ) {
			continue;
		}
		$panel->removeChild( $heading );
		foreach ( iterator_to_array( $xpath->query( './p[' . extract_payload_class( 'content-meta' ) . ']', $panel ) ) as $line ) {
			if ( preg_match( '/^([^:]+):/u', extract_payload_text( $line ), $m ) && in_array( $m[1], $used, true ) ) {
				$panel->removeChild( $line );
			}
		}
		if ( 0 === $xpath->query( './*', $panel )->length ) {
			$panel->parentNode->removeChild( $panel );
		}
	}
	return $xpath->query( './*', $aside )->length > 0;
}

/**
 * Extract one corpus file.
 *
 * @param string $static_dir   Static directory.
 * @param string $relative Path under static/.
 * @return array<string, mixed>|null
 */
function extract_payload_item( string $static_dir, string $relative ): ?array {
	$key = extract_payload_key( $relative );
	if ( null === $key ) {
		return null;
	}
	$file  = $static_dir . '/' . $relative;
	$doc   = extract_payload_load( $file );
	$xpath = new DOMXPath( $doc );
	$main  = $xpath->query( '//main' )->item( 0 );
	if ( ! $main instanceof DOMElement ) {
		throw new RuntimeException( 'No main element in ' . $relative );
	}

	$item  = $key + array(
		'source'         => $relative,
		'source_hash'    => hash_file( 'sha256', $file ),
		'title'          => '',
		'excerpt'        => '',
		'date'           => '',
		'html'           => '',
		'meta'           => array(),
		'terms'          => array(),
		'featured_image' => null,
		'media'          => array(),
	);
	$media = array();
	$card  = extract_payload_cards( $static_dir )[ $key['route'] ] ?? null;

	if ( 'page' === $key['type'] ) {
		$title         = extract_payload_text( $xpath->query( '//title' )->item( 0 ) );
		$item['title'] = 'inicio' === $key['slug'] ? 'Inicio' : trim( (string) preg_replace( '/\s*\|\s*Daniel Arella$/u', '', $title ) );

		if ( 'galeria' === $key['slug'] ) {
			$item['gallery'] = array();
			$data            = $xpath->query( './/script[@id="gallery-data"]', $main )->item( 0 );
			foreach ( (array) json_decode( $data ? $data->textContent : '[]', true ) as $image ) {
				$resolved = extract_payload_resolve( $relative, (string) ( $image['src'] ?? '' ) );
				if ( null !== $resolved && extract_payload_is_media( $resolved['asset'] ) ) {
					$item['gallery'][] = array(
						'src' => $resolved['asset'],
						'alt' => (string) ( $image['alt'] ?? '' ),
					);
					$media[]           = $resolved['asset'];
				}
			}
			$grid = $xpath->query( './/*[@id="gallery-grid"]', $main )->item( 0 );
			if ( $grid ) {
				$grid->parentNode->replaceChild( $doc->createComment( 'da:gallery' ), $grid );
			}
		}

		extract_payload_remove( $xpath->query( './/script | .//template | .//footer | .//nav', $main ) );
		// A page template renders no title: the heading a header wraps is content.
		foreach ( iterator_to_array( $xpath->query( './/header', $main ) ) as $header ) {
			extract_payload_unwrap( $header );
		}

		$root = $main;
		if ( 'archivo' === $key['slug'] ) {
			// The listing block renders the rows.
			extract_payload_remove( $xpath->query( './section[.//*[' . extract_payload_class( 'archive-list' ) . ']]', $main ) );
		}
		if ( 'contacto' === $key['slug'] ) {
			// The contact-form block renders the form and its status line.
			$root = $xpath->query( './/*[' . extract_payload_class( 'form-panel' ) . ']/div[' . extract_payload_class( 'o-flow' ) . ']', $main )->item( 0 ) ?? $main;
		}
		extract_payload_rewrite( $root, $relative, $media );
		$item['html'] = extract_payload_inner( $root );
	} else {
		$article = $xpath->query( './/article', $main )->item( 0 );
		if ( ! $article instanceof DOMElement ) {
			throw new RuntimeException( 'No article in ' . $relative );
		}
		$item['title'] = extract_payload_text( $xpath->query( './/h1', $article )->item( 0 ) );
		$time          = $xpath->query( './/header//time[@datetime] | ./p//time[@datetime]', $article )->item( 0 );
		$item['date']  = $time instanceof DOMElement ? extract_payload_ymd( $time->getAttribute( 'datetime' ) ) : '';

		$aside = $xpath->query( 'following-sibling::aside', $article )->item( 0 );
		$lines = extract_payload_lines( $xpath, $article );
		if ( $aside ) {
			$lines += extract_payload_lines( $xpath, $aside );
		}
		$start        = $item['date'];
		$start        = '' === $start && $card ? $card['date'] : $start;
		$used         = array();
		$item['meta'] = extract_payload_meta( $key['type'], $lines, $start, $used );

		$cover = $xpath->query( './img[' . extract_payload_class( 'book-single__cover' ) . ']', $article )->item( 0 );
		if ( $cover instanceof DOMElement ) {
			$resolved = extract_payload_resolve( $relative, $cover->getAttribute( 'src' ) );
			if ( null !== $resolved && extract_payload_is_media( $resolved['asset'] ) ) {
				$item['featured_image'] = array(
					'src' => $resolved['asset'],
					'alt' => $cover->getAttribute( 'alt' ),
				);
			}
		}

		// The entry-header block renders the kicker, the title, the meta
		// lines and the cover; the share block renders the share row.
		foreach ( iterator_to_array( $article->childNodes ) as $child ) {
			if ( ! $child instanceof DOMElement ) {
				continue;
			}
			$classes = ' ' . $child->getAttribute( 'class' ) . ' ';
			$leading = 'header' === $child->tagName || 'h1' === $child->tagName
				|| ( 'p' === $child->tagName && ( str_contains( $classes, ' content-kicker ' ) || str_contains( $classes, ' content-meta ' ) ) )
				|| ( 'img' === $child->tagName && str_contains( $classes, ' book-single__cover ' ) );
			if ( ! $leading ) {
				break;
			}
			$article->removeChild( $child );
		}
		extract_payload_remove( $xpath->query( './/script | .//template | .//footer | .//nav | .//header', $article ) );
		extract_payload_remove( $xpath->query( './div[' . extract_payload_class( 'button-row' ) . '][.//*[@data-share]]', $article ) );

		extract_payload_rewrite( $article, $relative, $media );
		$item['html'] = extract_payload_inner( $article );
		// What the sidebar blocks have no field for is content: it follows
		// the body instead of being lost (ADR 0006).
		if ( $aside instanceof DOMElement && extract_payload_aside( $xpath, $aside, $used ) ) {
			extract_payload_rewrite( $aside, $relative, $media );
			$item['html'] = trim( $item['html'] . "\n" . trim( (string) $doc->saveHTML( $aside ) ) );
		}

		if ( $card ) {
			$item['excerpt'] = $card['excerpt'];
			if ( null === $item['featured_image'] && null !== $card['image'] ) {
				$item['featured_image'] = $card['image'];
			}
			if ( 'post' === $key['type'] && preg_match( '/^(.+?)\s+·\s+(.+)$/u', $card['meta'], $m ) ) {
				$item['terms']['category'] = array( $m[1] );
				if ( '' === $item['date'] && preg_match( '/^\d{4}$/', $m[2] ) ) {
					// The mock gives only the year; the card shows only the year.
					$item['date'] = $m[2] . '-01-01';
				}
			}
		}
	}

	if ( null !== $item['featured_image'] ) {
		$media[] = $item['featured_image']['src'];
	}
	$item['media'] = array_values( array_unique( $media ) );
	return $item;
}

/**
 * Terms of the taxonomy pages: name from the heading, members from the rows.
 *
 * @param string $static_dir Static directory.
 * @return array<int, array{taxonomy: string, slug: string, name: string, members: string[]}>
 */
function extract_payload_terms( string $static_dir ): array {
	$terms = array();
	foreach ( array(
		'tema'    => 'topic',
		'periodo' => 'period',
		'forma'   => 'form',
	) as $folder => $taxonomy ) {
		$files = glob( $static_dir . '/' . $folder . '/*/index.html' );
		sort( $files );
		foreach ( $files as $file ) {
			$relative = substr( $file, strlen( $static_dir ) + 1 );
			$doc      = extract_payload_load( $file );
			$xpath    = new DOMXPath( $doc );
			$members  = array();
			foreach ( $xpath->query( '//main//*[' . extract_payload_class( 'archive-list' ) . ']//a[@href]' ) as $link ) {
				$resolved = extract_payload_resolve( $relative, $link->getAttribute( 'href' ) );
				$member   = null !== $resolved && '' === $resolved['asset'] ? extract_payload_route_key( $resolved['url'] ) : null;
				if ( null !== $member && ! in_array( $member, $members, true ) ) {
					$members[] = $member;
				}
			}
			$terms[] = array(
				'taxonomy' => $taxonomy,
				'slug'     => basename( dirname( $file ) ),
				'name'     => extract_payload_text( $xpath->query( '//main//h1' )->item( 0 ) ),
				'members'  => $members,
			);
		}
	}
	return $terms;
}

/**
 * The whole payload.
 *
 * @param string $static_dir Static directory.
 * @return array{schema: int, source: string, items: array<int, array<string, mixed>>, terms: array<int, array<string, mixed>>}
 */
function extract_payload_build( string $static_dir ): array {
	$static_dir = rtrim( $static_dir, '/' );
	$files      = array();
	$walk       = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $static_dir, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $walk as $file ) {
		if ( 'html' === $file->getExtension() ) {
			$files[] = substr( $file->getPathname(), strlen( $static_dir ) + 1 );
		}
	}
	sort( $files );
	$items = array();
	foreach ( $files as $relative ) {
		$item = extract_payload_item( $static_dir, $relative );
		if ( null !== $item ) {
			$items[] = $item;
		}
	}
	return array(
		'schema' => 1,
		'source' => 'static/',
		'items'  => $items,
		'terms'  => extract_payload_terms( $static_dir ),
	);
}

/**
 * Encode the payload.
 *
 * @param array<string, mixed> $payload Payload.
 * @return string
 */
function extract_payload_encode( array $payload ): string {
	return json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR ) . "\n"; // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode -- CLI tool without WordPress.
}

if ( PHP_SAPI === 'cli' && isset( $_SERVER['SCRIPT_FILENAME'] ) && realpath( (string) $_SERVER['SCRIPT_FILENAME'] ) === __FILE__ ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- CLI entry point.
	$extract_payload_root   = dirname( __DIR__ );
	$extract_payload_static = $argv[1] ?? $extract_payload_root . '/static';
	$extract_payload_out    = $argv[2] ?? $extract_payload_root . '/migration/payload.json';
	$extract_payload        = extract_payload_build( $extract_payload_static );
	if ( false === file_put_contents( $extract_payload_out, extract_payload_encode( $extract_payload ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- CLI tool.
		fwrite( STDERR, 'Cannot write ' . $extract_payload_out . "\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- CLI tool.
		exit( 1 );
	}
	fwrite( STDOUT, sprintf( "%d items, %d terms -> %s\n", count( $extract_payload['items'] ), count( $extract_payload['terms'] ), $extract_payload_out ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- CLI tool.
}
